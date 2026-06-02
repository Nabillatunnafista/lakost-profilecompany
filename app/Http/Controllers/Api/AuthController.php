<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use App\Models\Kost;
use App\Models\KostFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // ── Helper: URL foto profil ────────────────────────────────────────────
    // Menangani dua format nilai di DB:
    //   1. Hanya filename        → ditambah prefix 'profil/'
    //   2. Full path (ada '/')   → langsung pakai, misal 'profiles/file.png'
    //   3. URL penuh (http://…)  → dikembalikan apa adanya
    private function buildFotoUrl(?string $foto): ?string
    {
        if (!$foto) return null;
        if (str_starts_with($foto, 'http')) return $foto;
        // Jika sudah ada folder di path (mengandung '/'), pakai langsung
        if (str_contains($foto, '/')) return asset('storage/' . $foto);
        // Hanya filename — tambahkan folder default 'profil/'
        return asset('storage/profil/' . $foto);
    }

    // ── REGISTER ───────────────────────────────────────────────────────────
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|string',
        ]);

        $user = User::create([
            'username' => strtolower(str_replace(' ', '', $request->name)),
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Buat profil kosong untuk penyewa
        if (class_exists(Profile::class)) {
            Profile::firstOrCreate(['user_id' => $user->id], ['nama' => $user->name]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Register berhasil',
            'user'    => $this->userArray($user),
        ]);
    }

    // ── LOGIN ──────────────────────────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::with('profile')->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'user'    => $this->userArray($user),
        ]);
    }

    // ── GET USER (by id) ───────────────────────────────────────────────────
    public function show($id)
    {
        $user = User::with('profile')->findOrFail($id);
        return response()->json([
            'success' => true,
            'user'    => $this->userArray($user),
        ]);
    }

    // ── GET PROFILE (by query ?user_id) ───────────────────────────────────
    public function getProfile(Request $request)
    {
        $userId = $request->query('user_id');
        $user   = User::with('profile')->find($userId);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->profileArray($user),
        ]);
    }

    // ── UPDATE PROFIL (POST /profile/update, multipart) ───────────────────
    public function updateProfile(Request $request)
    {
        $userId  = $request->input('user_id');
        $profile = Profile::firstOrNew(['user_id' => $userId]);

        $profile->nama            = $request->input('name')            ?? $profile->nama;
        $profile->no_hp           = $request->input('no_hp')           ?? $profile->no_hp;
        $profile->alamat          = $request->input('alamat')          ?? $profile->alamat;
        $profile->jenis_kelamin   = $request->input('jenis_kelamin')   ?? $profile->jenis_kelamin;
        $profile->pekerjaan       = $request->input('pekerjaan')       ?? $profile->pekerjaan;
        $profile->tanggal_lahir   = $request->input('tanggal_lahir')   ?? $profile->tanggal_lahir;
        $profile->kontak_darurat  = $request->input('kontak_darurat')  ?? $profile->kontak_darurat;

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            // Hapus foto lama dari storage jika ada
            // foto bisa berupa 'filename.png' atau 'profil/filename.png'
            if ($profile->foto) {
                $oldPath = str_contains($profile->foto, '/') ? $profile->foto : 'profil/' . $profile->foto;
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $file     = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('profil', $filename, 'public');
            // Simpan sebagai full relative path agar konsisten
            $profile->foto = 'profil/' . $filename;
        }

        $profile->save();

        // Sinkronisasi nama ke tabel users
        $user = User::find($userId);
        if ($user && $request->input('name')) {
            $user->update(['name' => $request->input('name')]);
        }

        return response()->json([
            'success'     => true,
            'message'     => 'Profil berhasil diperbarui',
            'name'        => $profile->nama,
            'foto_profil' => $this->buildFotoUrl($profile->foto),
        ]);
    }

    // ── UPDATE via PUT /user/{id} (owner profile) ─────────────────────────
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = [
            'name'           => $request->name           ?? $user->name,
            'jenis_kelamin'  => $request->jenis_kelamin  ?? $user->jenis_kelamin,
            'tanggal_lahir'  => $request->tanggal_lahir  ?? $user->tanggal_lahir,
            'kota_asal'      => $request->kota_asal      ?? $user->kota_asal,
            'kontak_darurat' => $request->kontak_darurat ?? $user->kontak_darurat,
        ];

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $path = $request->file('foto')->store('profil', 'public');
            $data['foto'] = $path;
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'user'    => $this->userArray($user->fresh()),
        ]);
    }

    // ── CHANGE PASSWORD ────────────────────────────────────────────────────
    public function changePassword(Request $request)
    {
        $request->validate([
            'user_id'       => 'required',
            'password_lama' => 'required',
            'password_baru' => 'required|min:6',
        ]);

        $user = User::find($request->user_id);
        if (!$user || !Hash::check($request->password_lama, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama tidak sesuai',
            ], 422);
        }

        $user->update(['password' => Hash::make($request->password_baru)]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah',
        ]);
    }

    // ── DELETE AKUN ────────────────────────────────────────────────────────
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'owner') {
            $kosts = Kost::where('owner_id', $id)->get();
            foreach ($kosts as $kost) {
                $fotos = KostFoto::where('kost_id', $kost->id)->get();
                foreach ($fotos as $foto) {
                    if ($foto->foto && Storage::disk('public')->exists($foto->foto)) {
                        Storage::disk('public')->delete($foto->foto);
                    }
                    $foto->delete();
                }
                $kost->delete();
            }
        }

        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        // Hapus profil penyewa jika ada
        if (class_exists(Profile::class)) {
            Profile::where('user_id', $id)->delete();
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dihapus',
        ]);
    }

    // ══════════════════════════════════════════════════════════════════════
    // HELPERS
    // ══════════════════════════════════════════════════════════════════════

    private function userArray(User $user): array
    {
        $profile = $user->profile ?? null;
        // Gunakan buildFotoUrl agar handle format path lama maupun baru
        $fotoUrl = $profile && $profile->foto
            ? $this->buildFotoUrl($profile->foto)
            : ($user->foto ? $this->buildFotoUrl($user->foto) : null);
        return [
            'id'             => $user->id,
            'name'           => $profile->nama ?? $user->name,
            'email'          => $user->email,
            'role'           => $user->role,
            'no_hp'          => $profile->no_hp ?? '',
            'alamat'         => $profile->alamat ?? '',
            'jenis_kelamin'  => $profile->jenis_kelamin ?? $user->jenis_kelamin ?? null,
            'tanggal_lahir'  => $profile->tanggal_lahir ?? $user->tanggal_lahir ?? null,
            'kota_asal'      => $user->kota_asal ?? null,
            'kontak_darurat' => $profile->kontak_darurat ?? $user->kontak_darurat ?? null,
            'foto'           => $fotoUrl,
            'foto_profil'    => $fotoUrl,
        ];
    }

    private function profileArray(User $user): array
    {
        $profile = $user->profile ?? null;
        $fotoUrl = $profile && $profile->foto
            ? $this->buildFotoUrl($profile->foto)
            : ($user->foto ? $this->buildFotoUrl($user->foto) : null);
        return [
            'id'             => $user->id,
            'name'           => $profile->nama ?? $user->name,
            'email'          => $user->email,
            'role'           => $user->role,
            'no_hp'          => $profile->no_hp ?? '',
            'alamat'         => $profile->alamat ?? '',
            'jenis_kelamin'  => $profile->jenis_kelamin ?? null,
            'pekerjaan'      => $profile->pekerjaan ?? null,
            'tanggal_lahir'  => $profile->tanggal_lahir ?? null,
            'kontak_darurat' => $profile->kontak_darurat ?? null,
            'foto_profil'    => $fotoUrl,
        ];
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class AuthController extends Controller
{
    // Fungsi pembantu untuk membuat URL foto yang bisa diakses HP
    private function getFotoUrl($filename) {
        if (!$filename) return null;
        // Memaksa URL menggunakan IP 192.168.1.8 agar tidak Forbidden/Localhost
        return 'http://192.168.1.8:8000/profiles/' . $filename;
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|string',
        ]);

        $user = User::create([
            'username' => strtolower(str_replace(' ', '', $request->name)) . rand(100, 999),
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, 
            'role'     => $request->role,
        ]);

        if (class_exists(Profile::class)) {
            Profile::firstOrCreate(['user_id' => $user->id], ['nama' => $user->name]);
        }

        return response()->json(['success' => true, 'message' => 'Register berhasil']);
    }

    public function login(Request $request)
    {
        $request->validate(['email' => 'required', 'password' => 'required']);
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Email atau password salah'], 401);
        }

        $profile = $user->profile;
        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'user' => [
                'id'       => $user->id,
                'name'     => $profile->nama ?? $user->name,
                'email'    => $user->email,
                'no_hp'    => $profile->no_hp ?? '',
                'alamat'   => $profile->alamat ?? '',
                'foto'     => $this->getFotoUrl($profile->foto ?? ''),
            ]
        ]);
    }

    public function getProfile(Request $request)
    {
        $userId = $request->query('user_id');
        $user = User::with('profile')->find($userId);

        if (!$user) return response()->json(['success' => false], 404);

        $profile = $user->profile;
        return response()->json([
            'success' => true,
            'data' => [
                'id'             => $user->id,
                'name'           => $profile->nama ?? $user->name,
                'email'          => $user->email,
                'no_hp'          => $profile->no_hp ?? '',
                'alamat'         => $profile->alamat ?? '',
                'jenis_kelamin'  => $profile->jenis_kelamin ?? null,
                'pekerjaan'      => $profile->pekerjaan ?? null,
                'tanggal_lahir'  => $profile->tanggal_lahir ?? null,
                'kontak_darurat' => $profile->kontak_darurat ?? null,
                'foto_profil'    => $this->getFotoUrl($profile->foto ?? ''),
            ]
        ]);
    }

    public function updateProfile(Request $request)
    {
        $userId = $request->input('user_id');
        $profile = Profile::firstOrNew(['user_id' => $userId]);

        $profile->nama = $request->input('name');
        $profile->no_hp = $request->input('no_hp');
        $profile->alamat = $request->input('alamat');
        $profile->jenis_kelamin = $request->input('jenis_kelamin');
        $profile->pekerjaan = $request->input('pekerjaan');
        $profile->tanggal_lahir = $request->input('tanggal_lahir');
        $profile->kontak_darurat = $request->input('kontak_darurat');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('profiles'), $filename);
            $profile->foto = $filename;
        }

        $profile->save();
        $user = User::find($userId);
        if ($user) $user->update(['name' => $request->input('name')]);

        return response()->json([
            'success' => true,
            'data' => [
                'name'        => $profile->nama,
                'foto_profil' => $this->getFotoUrl($profile->foto),
            ]
        ], 200);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Booking;
use App\Models\Notification as NotifikasiModel;
use Illuminate\Http\Request;

class PembayaranApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Pembayaran::with('booking')->get()
        );
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with('booking')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data'    => $pembayaran,
        ]);
    }

    public function store(Request $request)
    {
        $pembayaran = Pembayaran::create([
            'booking_id' => $request->booking_id,
            'bukti_pembayaran' => $request->bukti_pembayaran,
            'metode_pembayaran' => $request->metode_pembayaran ?? 'Virtual Account',
            'status' => 'menunggu'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diinisiasi',
            'data'    => $pembayaran,
        ]);
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|image|max:5120',
        ]);

        $pembayaran = Pembayaran::with('booking.user', 'booking.kost')->findOrFail($id);
        $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        $pembayaran->update([
            'bukti_pembayaran' => $path,
            'status'           => 'menunggu',
        ]);

        // Kirim notifikasi ke penyewa bahwa bukti sudah diupload dan menunggu verifikasi
        if ($pembayaran->booking && $pembayaran->booking->user_id) {
            NotifikasiModel::create([
                'user_id' => $pembayaran->booking->user_id,
                'judul'   => '📎 Bukti Pembayaran Dikirim',
                'pesan'   => 'Bukti pembayaran kamu untuk kos "' . ($pembayaran->booking->kost?->nama_kost ?? '-') . '" sedang menunggu verifikasi owner.',
                'tipe'    => 'info',
                'dibaca'  => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diunggah',
            'bukti_url' => asset('storage/' . $path),
        ]);
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $pembayaran = Pembayaran::with('booking.user', 'booking.kost')->findOrFail($id);
        
        $dbStatus = $request->status;
        if ($dbStatus === 'disetujui') {
            $dbStatus = 'valid';
        }
        $pembayaran->update(['status' => $dbStatus]);

        if ($dbStatus === 'valid') {
            if ($pembayaran->booking) {
                $pembayaran->booking->update(['status' => 'disetujui']);
                if ($pembayaran->booking->kost) {
                    $pembayaran->booking->kost->update(['status' => 'penuh']);
                }
            }
        }

        // Kirim notifikasi ke penyewa sesuai status verifikasi
        if ($pembayaran->booking && $pembayaran->booking->user_id) {
            $isApproved = $request->status === 'disetujui' || $request->status === 'valid';
            NotifikasiModel::create([
                'user_id' => $pembayaran->booking->user_id,
                'judul'   => $isApproved ? '✅ Pembayaran Dikonfirmasi!' : '❌ Pembayaran Ditolak',
                'pesan'   => $isApproved
                    ? 'Pembayaran kamu untuk kos "' . ($pembayaran->booking->kost?->nama_kost ?? '-') . '" telah dikonfirmasi. Selamat menikmati kos!'
                    : 'Pembayaran kamu untuk kos "' . ($pembayaran->booking->kost?->nama_kost ?? '-') . '" ditolak. Silakan unggah ulang bukti pembayaran.',
                'tipe'    => $isApproved ? 'success' : 'danger',
                'dibaca'  => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status pembayaran berhasil diperbarui',
        ]);
    }
}
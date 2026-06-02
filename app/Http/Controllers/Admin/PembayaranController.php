<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with('booking.kost', 'booking.user')->latest()->get();
        return view('admin.pembayaran', compact('pembayarans'));
    }

    public function updateStatus($id, $status)
    {
        $pembayaran = Pembayaran::with('booking.user', 'booking.kost')->findOrFail($id);
        $pembayaran->status = $status;
        $pembayaran->save();

        if ($status === 'valid') {
            if ($pembayaran->booking) {
                $pembayaran->booking->update(['status' => 'disetujui']);
                if ($pembayaran->booking->kost) {
                    $pembayaran->booking->kost->update(['status' => 'penuh']);
                }
            }
        }

        // Kirim notifikasi ke penyewa sesuai status verifikasi
        if ($pembayaran->booking && $pembayaran->booking->user_id) {
            $isApproved = $status === 'valid';
            \App\Models\Notification::create([
                'user_id' => $pembayaran->booking->user_id,
                'judul'   => $isApproved ? '✅ Pembayaran Dikonfirmasi!' : '❌ Pembayaran Ditolak',
                'pesan'   => $isApproved
                    ? 'Pembayaran kamu untuk kos "' . ($pembayaran->booking->kost?->nama_kost ?? '-') . '" telah dikonfirmasi. Selamat menikmati kos!'
                    : 'Pembayaran kamu untuk kos "' . ($pembayaran->booking->kost?->nama_kost ?? '-') . '" ditolak. Silakan unggah ulang bukti pembayaran.',
                'tipe'    => $isApproved ? 'success' : 'danger',
                'dibaca'  => false,
            ]);
        }

        return back()->with('success', 'Status pembayaran diupdate');
    }

    public function destroy($id)
    {
        Pembayaran::findOrFail($id)->delete();
        return back()->with('success', 'Pembayaran dihapus');
    }
}
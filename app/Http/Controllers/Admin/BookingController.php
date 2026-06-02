<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'kost'])->latest()->get();
        return view('admin.booking', compact('bookings'));
    }

    public function updateStatus($id, $status)
    {
        $booking = Booking::with(['kost', 'pembayaran'])->findOrFail($id);
        $booking->status = $status;
        $booking->save();

        if ($status === 'disetujui') {
            if ($booking->kost) {
                $booking->kost->update(['status' => 'penuh']);
            }
            if ($booking->pembayaran) {
                $booking->pembayaran->update(['status' => 'valid']);
            }
        } elseif ($status === 'ditolak') {
            if ($booking->pembayaran) {
                $booking->pembayaran->update(['status' => 'ditolak']);
            }
        }

        // Kirim notifikasi ke penyewa
        $isApproved = $status === 'disetujui';
        \App\Models\Notification::create([
            'user_id' => $booking->user_id,
            'judul'   => $isApproved ? '✅ Booking Disetujui!' : '❌ Booking Ditolak',
            'pesan'   => $isApproved
                ? 'Booking kamu untuk kos "' . ($booking->kost?->nama_kost ?? '-') . '" telah disetujui oleh owner. Silakan lakukan pembayaran.'
                : 'Maaf, booking kamu untuk kos "' . ($booking->kost?->nama_kost ?? '-') . '" ditolak oleh owner. Silakan cari kos lain.',
            'tipe'    => $isApproved ? 'success' : 'danger',
            'dibaca'  => false,
        ]);

        return redirect()->back()->with('success', 'Status booking berhasil diupdate.');
    }

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return back()->with('success', 'Booking berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notification as NotifikasiModel;
use Illuminate\Http\Request;

class OwnerBookingController extends Controller
{
    /**
     * Menangani GET /api/owner/booking?owner_id={id}
     */
    public function index(Request $request)
    {
        try {
            $ownerId = $request->query('owner_id');

            if (!$ownerId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter owner_id wajib diisi.'
                ], 400);
            }

            // Ambil transaksi booking yang terhubung dengan kos milik owner ini
            $bookings = Booking::whereHas('kost', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })->with(['kost.fotos', 'kost.kategori', 'user', 'pembayaran'])->get();

            // Format data output agar aman dikonsumsi oleh Flutter
            $formattedBookings = $bookings->map(function($b) {
                $kost = $b->kost;
                $foto = asset('images/kost.jpg');
                if ($kost && $kost->fotos && count($kost->fotos) > 0) {
                    $foto = asset('storage/' . $kost->fotos[0]->foto);
                }

                $buktiUrl = null;
                if ($b->pembayaran && $b->pembayaran->bukti_pembayaran) {
                    $buktiUrl = asset('storage/' . $b->pembayaran->bukti_pembayaran);
                }

                return [
                    'id'               => $b->id,
                    'status'           => $b->status === 'disetujui' ? 'aktif' : $b->status,
                    'tanggal_booking'  => $b->tanggal_booking,
                    'created_at'       => $b->tanggal_booking,
                    'tanggal_mulai'    => $b->tanggal_mulai,
                    'tanggal_akhir'    => $b->tanggal_akhir,
                    'total'            => (int) $b->total,
                    'durasi_bulan'     => (int) $b->durasi_bulan,
                    'bukti_pembayaran' => $buktiUrl,
                    'status_pembayaran'=> $b->pembayaran?->status,
                    'harga_bulanan'    => $kost ? (int) $kost->harga : 0,
                    'nomor_va'         => '89608' . str_pad($b->id, 7, '0', STR_PAD_LEFT),
                    'nama_kost'        => $kost ? $kost->nama_kost : '-',
                    'foto_kost'        => $foto,
                    'metode_pembayaran'=> $b->pembayaran ? ($b->pembayaran->metode_pembayaran ?? 'Virtual Account') : 'Cash',
                    'pembayaran'       => $b->pembayaran ? [
                        'id'     => $b->pembayaran->id,
                        'status' => $b->pembayaran->status,
                        'bukti_pembayaran' => $buktiUrl,
                    ] : null,
                    'user'             => $b->user,
                    'kost' => $kost ? [
                        'id'        => $kost->id,
                        'nama_kost' => $kost->nama_kost,
                        'kategori'  => $kost->tipe ?? ($kost->kategori?->nama_kategori ?? ''),
                        'alamat'    => $kost->alamat,
                        'foto'      => $foto,
                    ] : null,
                ];
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data booking owner',
                'bookings'=> $formattedBookings
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server booking: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approve($id)
    {
        try {
            $booking = Booking::with(['kost', 'user', 'pembayaran'])->findOrFail($id);
            $booking->update(['status' => 'disetujui']);
            
            // Otomatis ubah status kos menjadi penuh jika booking disetujui
            if ($booking->kost) {
                $booking->kost->update(['status' => 'penuh']);
            }

            // Otomatis ubah status pembayaran menjadi valid jika booking disetujui
            if ($booking->pembayaran) {
                $booking->pembayaran->update(['status' => 'valid']);
            }

            // Kirim notifikasi ke penyewa
            NotifikasiModel::create([
                'user_id' => $booking->user_id,
                'judul'   => '✅ Booking Disetujui!',
                'pesan'   => 'Booking kamu untuk kos "' . ($booking->kost?->nama_kost ?? '-') . '" telah disetujui oleh owner. Silakan lakukan pembayaran.',
                'tipe'    => 'success',
                'dibaca'  => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil disetujui'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function reject($id)
    {
        try {
            $booking = Booking::with(['kost', 'user', 'pembayaran'])->findOrFail($id);
            $booking->update(['status' => 'ditolak']);

            // Otomatis ubah status pembayaran menjadi ditolak jika booking ditolak
            if ($booking->pembayaran) {
                $booking->pembayaran->update(['status' => 'ditolak']);
            }

            // Kirim notifikasi ke penyewa
            NotifikasiModel::create([
                'user_id' => $booking->user_id,
                'judul'   => '❌ Booking Ditolak',
                'pesan'   => 'Maaf, booking kamu untuk kos "' . ($booking->kost?->nama_kost ?? '-') . '" ditolak oleh owner. Silakan cari kos lain.',
                'tipe'    => 'danger',
                'dibaca'  => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil ditolak'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kost;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BookingApiController extends Controller
{
    /**
     * GET SEMUA BOOKING (bisa filter by user_id)
     */
    public function index(Request $request)
    {
        // Debugging: Log user_id yang masuk ke server
        Log::info('Mencari booking untuk user_id: ' . $request->user_id);

        $query = Booking::with(['user', 'kost', 'kost.fotos', 'pembayaran'])->latest();

        if ($request->has('user_id') && !empty($request->user_id)) {
            $query->where('user_id', $request->user_id);
        }

        $bookings = $query->get();
        
        // Debugging: Log jumlah data yang ditemukan di database
        Log::info('Booking ditemukan: ' . $bookings->count());

        $result = $bookings->map(function ($b) {
            // Logika Foto (Gunakan fallback asset jika tidak ada)
            $fotoKost = asset('images/kost.jpg');
            if ($b->kost && $b->kost->fotos && $b->kost->fotos->count() > 0) {
                $fotoKost = asset('storage/' . $b->kost->fotos->first()->foto);
            }

            // Hitung Tanggal Jatuh Tempo (Tanggal Masuk + Durasi Bulan)
            $tanggalMasuk = $b->tanggal_masuk ? Carbon::parse($b->tanggal_masuk) : Carbon::now();
            $jatuhTempo = $tanggalMasuk->copy()->addMonths((int)$b->durasi);

            return [
                'id'                 => $b->id,
                'user_id'            => $b->user_id,
                'kost_id'            => $b->kost_id,
                'nama_kost'          => $b->kost->nama_kost ?? '-',
                'foto_kost'          => $fotoKost,
                'tanggal_masuk'      => $tanggalMasuk->format('d M Y'),
                'tanggal_jatuh_tempo'=> $jatuhTempo->format('Y-m-d'),
                'durasi'             => $b->durasi,
                'harga_bulanan'      => (int)$b->harga_bulanan,
                'total'              => (int)$b->total,
                // Pastikan status selalu lowercase agar Flutter tidak salah filter
                'status'             => strtolower(trim($b->status ?? 'pending')),
                'metode_pembayaran'  => $b->metode_pembayaran ?? 'Cash',
                'nomor_va'           => $b->nomor_va ?? '-',
                'pembayaran'         => $b->pembayaran ? [
                    'id'                => $b->pembayaran->id,
                    'status'            => $b->pembayaran->status,
                    'bukti_pembayaran'  => $b->pembayaran->bukti_pembayaran ? asset('storage/' . $b->pembayaran->bukti_pembayaran) : null,
                    'catatan_admin'     => $b->pembayaran->catatan_admin ?? '-',
                ] : null,
                'created_at'         => $b->created_at ? $b->created_at->format('d M Y') : '-',
            ];
        });

        return response()->json([
            'success' => true, 
            'count' => $bookings->count(),
            'data' => $result
        ]);
    }

    /**
     * CREATE BOOKING
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'kost_id'        => 'required|exists:kost,id',
            'tanggal_masuk'  => 'required|date',
            'durasi'         => 'required|integer|min:1',
        ]);

        $kost = Kost::findOrFail($request->kost_id);
        $total = (int) $kost->harga * (int) $request->durasi;
        $nomorVa = '8801' . now()->format('ymdHis') . rand(100, 999);

        $booking = Booking::create([
            'user_id'       => $request->user_id,
            'kost_id'       => $request->kost_id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'durasi'        => (int)$request->durasi,
            'harga_bulanan' => (int)$kost->harga,
            'total'         => $total,
            'nomor_va'      => $nomorVa,
            'status'        => 'pending',
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Booking berhasil dibuat', 
            'data' => $booking
        ], 201);
    }

    /**
     * DETAIL BOOKING
     */
    public function show($id)
    {
        $b = Booking::with(['user', 'kost', 'kost.fotos', 'pembayaran'])->findOrFail($id);
        
        $fotoKost = asset('images/kost.jpg');
        if ($b->kost && $b->kost->fotos && $b->kost->fotos->count() > 0) {
            $fotoKost = asset('storage/' . $b->kost->fotos->first()->foto);
        }

        $tanggalMasuk = Carbon::parse($b->tanggal_masuk);
        $jatuhTempo = $tanggalMasuk->copy()->addMonths((int)$b->durasi);

        return response()->json([
            'success' => true,
            'data'    => [
                'id'                => $b->id,
                'nama_kost'         => $b->kost->nama_kost ?? '-',
                'foto_kost'         => $fotoKost,
                'alamat_kost'       => $b->kost->alamat ?? '-',
                'tanggal_masuk'     => $tanggalMasuk->format('d M Y'),
                'tanggal_jatuh_tempo'=> $jatuhTempo->format('Y-m-d'),
                'durasi'            => $b->durasi,
                'total'             => (int)$b->total,
                'status'            => strtolower(trim($b->status ?? 'pending')),
                'pembayaran'        => $b->pembayaran ? [
                    'status'            => $b->pembayaran->status,
                    'bukti_pembayaran'  => $b->pembayaran->bukti_pembayaran ? asset('storage/' . $b->pembayaran->bukti_pembayaran) : null,
                ] : null,
            ],
        ]);
    }

    /**
     * UPDATE STATUS
     */
    /**
     * UPDATE STATUS DENGAN NOTIFIKASI OTOMATIS YANG LEBIH CERDAS
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $booking = Booking::with('kost')->findOrFail($id);
        
        $statusBaru = strtolower(trim($request->status));
        $booking->update(['status' => $statusBaru]);

        // Logika pembuatan pesan notifikasi berdasarkan status
        $namaKost = $booking->kost->nama_kost ?? 'Kost pilihanmu';
        
        $pesanNotif = 'Status booking kost "' . $namaKost . '" telah diperbarui menjadi ' . $statusBaru . '.';

        if ($statusBaru === 'aktif') {
            $pesanNotif = 'Booking kost "' . $namaKost . '" telah aktif! Selamat menempati kost baru kamu.';
        } elseif ($statusBaru === 'selesai') {
            $pesanNotif = 'Masa sewa kost "' . $namaKost . '" telah selesai. Terima kasih telah menggunakan laKost!';
        } elseif ($statusBaru === 'ditolak') {
            $pesanNotif = 'Mohon maaf, booking kost "' . $namaKost . '" tidak dapat diproses.';
        }

        // Simpan notifikasi ke database
        Notification::create([
            'user_id' => $booking->user_id,
            'judul'   => 'Update Status Booking',
            'pesan'   => $pesanNotif,
            'tipe'    => 'booking',
            'dibaca'  => false,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Status berhasil diperbarui dan notifikasi khusus terkirim'
        ]);
    }
}
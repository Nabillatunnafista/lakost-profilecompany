<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification as NotifikasiModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationApiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GET NOTIFIKASI USER
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $notifs = NotifikasiModel::where('user_id', $request->user_id)
                              ->latest()
                              ->get();

        return response()->json([
            'success' => true,
            'data'    => $notifs->map(function ($n) {
                // FIX: Menangani created_at yang null dengan Carbon::parse()
                $tanggal = $n->created_at ? Carbon::parse($n->created_at) : Carbon::now();
                
                return [
                    'id'         => $n->id,
                    'judul'      => $n->judul,
                    'pesan'      => $n->pesan,
                    'tipe'       => $n->tipe,
                    'dibaca'     => $n->dibaca,
                    'created_at' => $tanggal->diffForHumans(), // Sekarang tidak akan error
                ];
            }),
            'unread_count' => $notifs->where('dibaca', false)->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TANDAI SEMUA DIBACA
    |--------------------------------------------------------------------------
    */
    public function markAllRead(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        NotifikasiModel::where('user_id', $request->user_id)
                    ->where('dibaca', false)
                    ->update(['dibaca' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Semua notifikasi ditandai dibaca',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TANDAI SATU DIBACA
    |--------------------------------------------------------------------------
    */
    public function markRead($id)
    {
        $notif = NotifikasiModel::findOrFail($id);
        $notif->update(['dibaca' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi ditandai dibaca',
        ]);
    }
}
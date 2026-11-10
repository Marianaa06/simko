<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        $jumlahBelumDibaca = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('anggota.notifikasi.index', compact(
            'notifikasi',
            'jumlahBelumDibaca'
        ));
    }

    public function tandaiDibaca($id)
    {
        $notifikasi = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notifikasi->markAsRead();

        return back()->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
    }

    public function tandaiSemuaDibaca()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}

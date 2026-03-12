<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Klik 1 notif -> langsung dianggap dibaca dan hilang (delete),
     * lalu redirect ke URL tujuan notif.
     */
    public function open(string $id)
    {
        $user = auth()->user();

        // Ambil notif milik user (bisa unread atau read)
        $notification = $user->notifications()->where('id', $id)->first();

        if (!$notification) {
            return redirect()->back()->with('error', 'Notifikasi tidak ditemukan.');
        }

        $url = $notification->data['url'] ?? route('admin.dashboard');

        // Tandai dibaca kalau belum
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        // HAPUS supaya hilang dari dropdown
        $notification->delete();

        return redirect($url);
    }

    /**
     * Tombol "Tandai semua dibaca"
     * -> semua unread langsung hilang.
     */
    public function readAll(Request $request)
    {
        $user = auth()->user();

        $unreads = $user->unreadNotifications()->get();

        foreach ($unreads as $notif) {
            $notif->markAsRead();
            $notif->delete(); // hilangkan dari dropdown
        }

        return back()->with('success', 'Semua notifikasi sudah dibaca.');
    }
}

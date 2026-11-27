<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json([
                'ok' => true,
                'unreadCount' => 0,
                'items' => [],
            ]);
        }

        $items = Notifikasi::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('notifikasi_id')
            ->limit(30)
            ->get()
            ->map(fn (Notifikasi $n) => $n->toUiArray())
            ->values();

        $unreadCount = Notifikasi::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'ok' => true,
            'unreadCount' => $unreadCount,
            'items' => $items,
        ]);
    }

    public function markRead(Notifikasi $notifikasi): JsonResponse
    {
        $user = Auth::user();
        if (! $user || $notifikasi->user_id !== $user->id) {
            return response()->json(['ok' => false, 'message' => 'Akses ditolak.'], 403);
        }

        if (! $notifikasi->is_read) {
            $notifikasi->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        $unreadCount = Notifikasi::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'ok' => true,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markAllRead(): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['ok' => true, 'unreadCount' => 0]);
        }

        Notifikasi::where('user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'ok' => true,
            'unreadCount' => 0,
        ]);
    }

    public function destroy(Notifikasi $notifikasi): JsonResponse
    {
        $user = Auth::user();
        if (! $user || $notifikasi->user_id !== $user->id) {
            return response()->json(['ok' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $notifikasi->delete();

        $unreadCount = Notifikasi::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'ok' => true,
            'unreadCount' => $unreadCount,
        ]);
    }
}

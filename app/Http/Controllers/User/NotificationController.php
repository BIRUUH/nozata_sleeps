<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = AppNotification::query()
            ->where('user_id', request()->user()->id)
            ->latest('scheduled_at')
            ->latest('created_at')
            ->paginate(15);

        return view('user.notifications.index', [
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead(AppNotification $notification): RedirectResponse
    {
        abort_if($notification->user_id !== request()->user()->id, 403);
        $notification->update(['read_at' => now()]);

        return back()->with('status', 'Notifikasi ditandai telah dibaca.');
    }
}

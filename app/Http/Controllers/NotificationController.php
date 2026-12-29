<?php

namespace App\Http\Controllers;

use App\Models\SmsNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = SmsNotification::where('user_id', auth()->id())->latest('id')->paginate(20);
        return view('modules.notifications.index', compact('notifications'));
    }

    public function markRead(SmsNotification $notification)
    {
        if ($notification->user_id === auth()->id()) {
            $notification->update(['is_read' => true, 'read_at' => now()]);
        }
        return back();
    }

    public function markAllRead()
    {
        SmsNotification::where('user_id', auth()->id())->where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);
        return back()->with('success', 'All notifications marked as read.');
    }
}

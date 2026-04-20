<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        // Mark all as "sent" when user views the page (optional)
        Notification::where('user_id', Auth::id())
                    ->where('status', 'pending')
                    ->update(['status' => 'sent']);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Helper method to create notification (we will use this from other controllers)
     */
    public static function send($userId, $message, $type = 'general')
    {
        return Notification::create([
            'user_id' => $userId,
            'message' => $message,
            'type'    => $type,
            'status'  => 'pending',
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Show notifications for farmers (seller view).
     */
    public function farmerIndex(Request $request)
    {
        $user = Auth::user();

        // Only allow farmers or admins; fallback to current user's notifications
        if (! $user) {
            return redirect()->route('login');
        }

        $notifications = $user->notifications()->latest()->get();

        return view('notifications.farmer', compact('notifications'));
    }

    /**
     * Show notifications for buyers.
     */
    public function buyerIndex(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $notifications = $user->notifications()->latest()->get();

        return view('notifications.buyer', compact('notifications'));
    }
}

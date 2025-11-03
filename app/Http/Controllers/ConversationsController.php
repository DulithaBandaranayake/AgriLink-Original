<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class ConversationsController extends Controller
{
    /**
     * Show a list of conversations (orders with messages) relevant to the current user.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        // For sellers: orders where product.user_id = auth id and that have messages
        // For buyers: orders where buyer_id = auth id and that have messages
        $query = Order::query()->with(['product', 'buyer'])->whereHas('messages');

        if ($user->isFarmer()) {
            $query->whereHas('product', function($q) use ($user) { $q->where('user_id', $user->id); });
        } elseif ($user->isBuyer()) {
            $query->where('buyer_id', $user->id);
        } else {
            // admins — show all
        }

        $conversations = $query->latest()->paginate(20);

        return view('conversations.index', compact('conversations'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Original: inbox.php. The original hand-wrote one large correlated-
 * subquery SQL statement to build this list; reproduced here as a
 * collection pipeline over Eloquent-loaded messages, which is easier to
 * read/maintain for a table of this size (a student marketplace's inbox
 * is not "big data" — if message volume ever became a real concern this
 * would be the first place to reach for a materialized/query-built
 * version again).
 */
class InboxController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $messages = Message::with(['product', 'sender', 'receiver'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->get();

        $conversations = $messages
            ->groupBy(fn (Message $m) => $m->product_id.'-'.($m->sender_id === $userId ? $m->receiver_id : $m->sender_id))
            ->map(function ($group) use ($userId) {
                $latest = $group->sortByDesc('created_at')->first();
                $otherUser = $latest->sender_id === $userId ? $latest->receiver : $latest->sender;

                return (object) [
                    'product' => $latest->product,
                    'other_user' => $otherUser,
                    'last_message' => $latest->message,
                    'last_message_time' => $latest->created_at,
                    'unread_count' => $group->where('receiver_id', $userId)->where('is_read', false)->count(),
                    'is_seller' => $latest->product->user_id === $userId,
                ];
            })
            ->sortByDesc('last_message_time')
            ->values();

        $totalUnread = Message::where('receiver_id', $userId)->where('is_read', false)->count();

        return view('chat.inbox', compact('conversations', 'totalUnread'));
    }
}

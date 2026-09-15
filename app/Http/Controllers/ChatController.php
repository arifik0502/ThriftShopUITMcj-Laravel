<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Models\Message;
use App\Models\Product;
use App\Support\ImageUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Original: chat.php (page + send handler), get-conversations.php and
 * get-new-messages.php (JSON polling endpoints used by the page's JS to
 * fake real-time updates). Same query-param shape (product_id +
 * seller_id/buyer_id) is kept so the existing frontend polling script
 * only needed its base URL swapped to route() helpers.
 */
class ChatController extends Controller
{
    public function show(Request $request): View
    {
        $userId = Auth::id();
        $productId = $request->integer('product_id');
        $otherUserId = $request->integer('seller_id') ?: $request->integer('buyer_id');

        $product = $productId
            ? Product::with('seller')->findOrFail($productId)
            : null;

        if ($product && ! $otherUserId) {
            $otherUserId = $userId === $product->user_id ? 0 : $product->user_id;
        }

        if ($productId && $otherUserId) {
            Message::where('product_id', $productId)
                ->where('receiver_id', $userId)
                ->where('sender_id', $otherUserId)
                ->update(['is_read' => true]);
        }

        $messages = ($productId && $otherUserId)
            ? Message::with('sender')
                ->where('product_id', $productId)
                ->where(function ($query) use ($userId, $otherUserId) {
                    $query->where(fn ($q) => $q->where('sender_id', $userId)->where('receiver_id', $otherUserId))
                        ->orWhere(fn ($q) => $q->where('sender_id', $otherUserId)->where('receiver_id', $userId));
                })
                ->oldest('created_at')
                ->get()
            : collect();

        $otherUser = $otherUserId ? \App\Models\User::find($otherUserId) : null;

        return view('chat.show', compact('product', 'messages', 'otherUser', 'productId', 'otherUserId'));
    }

    public function store(SendMessageRequest $request): RedirectResponse
    {
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = ImageUploader::store($request->file('image'), 'messages', 'msg_'.Auth::id());
        }

        Message::create([
            'product_id' => $request->integer('product_id'),
            'sender_id' => Auth::id(),
            'receiver_id' => $request->integer('receiver_id'),
            'message' => $request->string('message'),
            'image' => $imageName,
        ]);

        $paramName = Auth::id() === $request->integer('receiver_id') ? 'buyer_id' : 'seller_id';

        return redirect()->route('chat.show', [
            'product_id' => $request->integer('product_id'),
            $paramName => $request->integer('receiver_id'),
        ]);
    }

    /**
     * JSON polling: was get-conversations.php.
     */
    public function conversations(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $currentProductId = $request->integer('product_id');
        $currentOtherUser = $request->integer('other_user_id');

        $messages = Message::with(['product', 'sender', 'receiver'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->get();

        $conversations = $messages
            ->groupBy(fn (Message $m) => $m->product_id.'-'.($m->sender_id === $userId ? $m->receiver_id : $m->sender_id))
            ->map(function ($group) use ($userId, $currentProductId, $currentOtherUser) {
                $latest = $group->sortByDesc('created_at')->first();
                $otherUserId = $latest->sender_id === $userId ? $latest->receiver_id : $latest->sender_id;
                $otherUser = $latest->sender_id === $userId ? $latest->receiver : $latest->sender;

                return [
                    'product_id' => $latest->product_id,
                    'product_title' => $latest->product->title,
                    'product_image' => $latest->product->imageUrl(),
                    'other_user_id' => $otherUserId,
                    'other_user_name' => $otherUser->username,
                    'other_user_avatar' => $otherUser->avatarUrl(),
                    'last_message_time' => $latest->created_at,
                    'unread_count' => $group->where('receiver_id', $userId)->where('is_read', false)->count(),
                    'is_seller' => $latest->product->user_id === $userId,
                    'is_active' => $latest->product_id === $currentProductId && $otherUserId === $currentOtherUser,
                ];
            })
            ->sortByDesc('last_message_time')
            ->values();

        return response()->json(['conversations' => $conversations]);
    }

    /**
     * JSON polling: was get-new-messages.php.
     */
    public function newMessages(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $productId = $request->integer('product_id');
        $otherUserId = $request->integer('other_user_id');
        $lastMessageId = $request->integer('last_message_id');

        if (! $productId || ! $otherUserId) {
            return response()->json(['messages' => []]);
        }

        $messages = Message::with('sender')
            ->where('product_id', $productId)
            ->where('id', '>', $lastMessageId)
            ->where(function ($query) use ($userId, $otherUserId) {
                $query->where(fn ($q) => $q->where('sender_id', $userId)->where('receiver_id', $otherUserId))
                    ->orWhere(fn ($q) => $q->where('sender_id', $otherUserId)->where('receiver_id', $userId));
            })
            ->oldest('created_at')
            ->get();

        if ($messages->isNotEmpty()) {
            Message::where('product_id', $productId)
                ->where('receiver_id', $userId)
                ->where('sender_id', $otherUserId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return response()->json([
            'messages' => $messages->map(fn (Message $m) => [
                'id' => $m->id,
                'sender_id' => $m->sender_id,
                'sender_name' => $m->sender->username,
                'message' => $m->message,
                'image' => $m->image,
                'created_at_formatted' => $m->created_at->format('M d, Y g:i A'),
            ]),
        ]);
    }
}

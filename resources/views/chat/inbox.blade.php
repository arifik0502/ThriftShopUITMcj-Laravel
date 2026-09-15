@extends('layouts.app')

@section('title', 'Inbox')

@section('content')
    <h1 style="margin-top:0;">Inbox @if($totalUnread) <span class="badge">{{ $totalUnread }}</span> @endif</h1>

    @if ($conversations->isEmpty())
        <div class="card" style="text-align:center; color: var(--muted);">No conversations yet.</div>
    @else
        <div class="card conversation-list" style="padding:8px;">
            @foreach ($conversations as $conversation)
                <a href="{{ route('chat.show', ['product_id' => $conversation->product->id, ($conversation->is_seller ? 'buyer_id' : 'seller_id') => $conversation->other_user->id]) }}" class="conversation">
                    <div class="avatar-circle" style="background: var(--dark); color:#fff;">{{ strtoupper(substr($conversation->other_user->username, 0, 1)) }}</div>
                    <div style="flex:1;">
                        <div style="display:flex; justify-content:space-between;">
                            <strong>{{ $conversation->other_user->username }}</strong>
                            <span style="font-size:12px; color: var(--muted);">{{ $conversation->last_message_time->diffForHumans() }}</span>
                        </div>
                        <div style="font-size:13px; color: var(--muted);">{{ $conversation->product->title }}</div>
                        <div style="font-size:13px;">{{ \Illuminate\Support\Str::limit($conversation->last_message, 60) }}</div>
                    </div>
                    @if ($conversation->unread_count)
                        <span class="badge">{{ $conversation->unread_count }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
@endsection

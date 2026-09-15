@extends('layouts.app')

@section('title', 'Chat')

@section('content')
    @if (! $product)
        <div class="card" style="text-align:center;">Select a conversation from your <a href="{{ route('inbox.index') }}">inbox</a>.</div>
    @else
        <div class="chat-layout">
            <div class="card">
                <h3 style="margin-top:0;">{{ $product->title }}</h3>
                <p style="color: var(--muted); font-size:13px;">Chatting with <strong>{{ $otherUser->username ?? 'Unknown' }}</strong></p>
                <a href="{{ route('inbox.index') }}" class="btn btn-outline btn-sm btn-block">&larr; All conversations</a>
            </div>

            <div class="card" style="display:flex; flex-direction:column;">
                <div id="chatThread" class="chat-thread"
                     data-product-id="{{ $productId }}"
                     data-other-user-id="{{ $otherUserId }}"
                     data-user-id="{{ auth()->id() }}"
                     data-last-message-id="{{ $messages->last()->id ?? 0 }}">
                    @foreach ($messages as $message)
                        <div class="chat-bubble {{ $message->sender_id === auth()->id() ? 'mine' : 'theirs' }}">
                            {{ $message->message }}
                            @if ($message->image)
                                <br><img src="{{ asset('storage/messages/'.$message->image) }}" style="max-width:180px; border-radius:8px; margin-top:6px;">
                            @endif
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('chat.store') }}" enctype="multipart/form-data" style="display:flex; gap:8px; margin-top:10px;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $productId }}">
                    <input type="hidden" name="receiver_id" value="{{ $otherUserId }}">
                    <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
                    <input type="file" name="image" accept="image/*" style="max-width:120px;">
                    <button type="submit" class="btn btn-gold"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    @endif
@endsection

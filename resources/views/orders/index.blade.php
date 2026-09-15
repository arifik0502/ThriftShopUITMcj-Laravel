@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
    <h1 style="margin-top:0;">My Orders</h1>

    @if ($orders->isEmpty())
        <div class="card" style="text-align:center; color: var(--muted);">You haven't placed any orders yet.</div>
    @else
        @foreach ($orders as $order)
            <div class="card" style="margin-bottom:16px;">
                <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                    <div>
                        <strong>Order #{{ $order->id }}</strong> &middot;
                        {{ $order->product->title ?? 'Product removed' }} &middot;
                        RM {{ number_format($order->total_amount, 2) }}
                        <span class="status-pill status-{{ $order->status }}">{{ $order->status }}</span>
                    </div>
                    <div style="color: var(--muted); font-size:13px;">Seller: {{ $order->seller->username ?? 'N/A' }}</div>
                </div>

                <ul class="timeline" style="margin-top:16px;">
                    @foreach ($order->timeline() as $step)
                        <li class="{{ $step['completed'] ? 'done' : '' }}">
                            <strong>{{ $step['title'] }}</strong>
                            @if ($step['date'])
                                <div style="font-size:12px;">{{ $step['date']->format('d-m-Y H:i') }}</div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endif
@endsection

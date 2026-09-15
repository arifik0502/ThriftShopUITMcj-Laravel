@extends('emails.layout')

@section('heading', '✅ Order Confirmed!')

@section('content')
    <h2>Thank you for your order, {{ $order->buyer->username }}!</h2>
    <div class="box" style="border-left:4px solid #d4af37;">
        <p><strong>Order ID:</strong> #{{ $order->id }}</p>
        <p><strong>Total Amount:</strong> RM {{ number_format((float) $order->total_amount, 2) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    </div>
    <p>You can track your order status in your account dashboard.</p>
@endsection

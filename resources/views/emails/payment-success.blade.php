@extends('emails.layout')

@php($headerBg = 'linear-gradient(135deg, #51cf66 0%, #37b24d 100%)')

@section('heading', '💰 Payment Successful!')

@section('content')
    <h2>Hello {{ $order->buyer->username }}!</h2>
    <p>We've received your payment via DuitNow. Your order is now being processed.</p>

    <div class="box" style="border:2px solid #51cf66;">
        <p><strong>Order ID:</strong> #{{ $order->id }}</p>
        <p><strong>Amount Paid:</strong> RM {{ number_format((float) $order->total_amount, 2) }}</p>
        <p><strong>Payment Reference:</strong> {{ $paymentReference }}</p>
        <p><strong>Payment Method:</strong> DuitNow</p>
    </div>
@endsection

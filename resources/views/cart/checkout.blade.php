@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1 style="margin-top:0;">Checkout</h1>

    <div class="card">
        <h3 style="margin-top:0;">Order Summary</h3>
        <table class="data-table">
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->product->title }} &times; {{ $item->quantity }}</td>
                        <td style="text-align:right;">RM {{ number_format($item->subtotal(), 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="font-weight:700;">Total</td>
                    <td style="text-align:right; font-weight:700;">RM {{ number_format($total, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <form method="POST" action="{{ route('checkout.store') }}" style="margin-top:20px;">
            @csrf
            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="shipping_address" class="form-control" required placeholder="Room / hostel / address">{{ old('shipping_address') }}</textarea>
            </div>
            <div class="alert" style="background:#e3f2fd;">
                <i class="fas fa-info-circle"></i> Payment will be processed via DuitNow.
            </div>
            <button type="submit" class="btn btn-gold btn-block">Pay RM {{ number_format($total, 2) }} with DuitNow</button>
        </form>
    </div>
@endsection

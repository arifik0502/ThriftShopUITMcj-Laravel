@extends('emails.layout')

@section('heading', '🎉 Welcome to Thrift Marketplace!')

@section('content')
    <h2>Hello {{ $user->username }}!</h2>
    <p>Your email has been verified successfully! You're now part of the UiTM student marketplace community.</p>

    <div class="box">
        <h3>What you can do now:</h3>
        <p>✅ Browse thousands of products from fellow students</p>
        <p>✅ List your own items for sale</p>
        <p>✅ Book transportation tickets</p>
        <p>✅ Connect with buyers and sellers</p>
    </div>

    <p style="text-align:center;">
        <a href="{{ route('products.index') }}" style="display:inline-block;padding:12px 30px;background:#d4af37;color:white;text-decoration:none;border-radius:5px;">Start Shopping Now</a>
    </p>
@endsection

@extends('emails.layout')

@section('heading', '🎓 Welcome to ThriftShop UiTM Cawangan Johor')

@section('content')
    <h2>Hello {{ $user->username }}!</h2>
    <p>Thank you for registering with your UiTM student email. Please verify your account using the code below:</p>

    <div class="box" style="text-align:center; border:2px dashed #d4af37;">
        <p style="margin:0;color:#666;font-size:14px;">Your Verification Code</p>
        <div style="font-size:32px;font-weight:bold;color:#d4af37;letter-spacing:5px;">{{ $code }}</div>
    </div>

    <p><strong>Important:</strong> This code will expire in {{ config('thriftshop.verification_code_ttl_minutes') }} minutes.</p>
    <p>If you didn't create this account, please ignore this email.</p>
@endsection

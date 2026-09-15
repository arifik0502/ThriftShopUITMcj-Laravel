@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
    <div class="card" style="max-width: 480px; margin: 0 auto; text-align:center;">
        <i class="fas fa-envelope-open" style="font-size:40px; color: var(--gold); margin-bottom:14px;"></i>
        <h2>Verify Your Email</h2>
        <p>We've sent a 6-digit code to <strong>{{ $pendingUser->email }}</strong></p>

        <form method="POST" action="{{ route('verification.verify') }}">
            @csrf
            <div class="form-group">
                <input type="text" name="code" maxlength="6" pattern="[0-9]{6}" required
                       placeholder="000000" autocomplete="off"
                       class="form-control" style="text-align:center; font-size:24px; letter-spacing:8px;">
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-check"></i> Verify Email</button>
        </form>

        <form method="POST" action="{{ route('verification.resend') }}" style="margin-top:16px;">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm"><i class="fas fa-redo"></i> Resend Code</button>
        </form>

        <p style="margin-top:20px;"><a href="{{ route('login') }}">Back to Login</a></p>
    </div>
@endsection

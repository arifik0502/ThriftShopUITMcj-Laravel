@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <div id="authContainer" style="display:flex; gap:24px; flex-wrap:wrap;">
            <div class="card" style="flex:1; min-width:min(100%, 320px);">
                <h2 style="margin-top:0;">Sign In</h2>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label>Username or Email</label>
                        <input type="text" name="username" class="form-control" required value="{{ old('username') }}">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                        <input type="checkbox" id="remember" name="remember" style="width:auto;">
                        <label for="remember" style="margin:0;">Remember me</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                </form>
            </div>

            <div class="card" style="flex:1; min-width:min(100%, 320px);">
                <h2 style="margin-top:0;">Create Account</h2>
                <div class="alert" style="background:#fff3cd; color:#856404;">
                    <i class="fas fa-info-circle"></i> Only {{ config('thriftshop.student_email_domain') }} emails are allowed.
                </div>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required value="{{ old('username') }}">
                    </div>
                    <div class="form-group">
                        <label>UiTM Student Email</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                        <small style="color: var(--muted);">Min 8 chars, 1 uppercase, 1 lowercase, 1 number.</small>
                    </div>
                    <button type="submit" class="btn btn-gold btn-block">Sign Up</button>
                </form>
            </div>
        </div>

        <p style="text-align:center; margin-top: 20px;">
            <a href="{{ route('admin.login') }}" style="color: var(--muted);"><i class="fas fa-shield-alt"></i> Admin login</a>
        </p>
    </div>
@endsection

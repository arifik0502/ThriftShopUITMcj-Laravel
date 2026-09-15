@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="grid grid-2">
        <div class="card">
            <h2 style="margin-top:0;">Avatar</h2>
            <div style="text-align:center;">
                <img src="{{ $user->avatarUrl() }}" style="width:120px; height:120px; border-radius:50%; object-fit:cover;">
            </div>
            <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" style="margin-top:16px;">
                @csrf
                <input type="file" name="avatar" accept="image/*" class="form-control" required>
                <button type="submit" class="btn btn-gold btn-block" style="margin-top:10px;">Update Avatar</button>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Profile Details</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="form-group">
                    <label style="display:flex; align-items:center; gap:8px; font-weight:400;">
                        <input type="checkbox" name="email_notifications" value="1" style="width:auto;" @checked($user->email_notifications)>
                        Email notifications
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; font-weight:400;">
                        <input type="checkbox" name="chat_notifications" value="1" style="width:auto;" @checked($user->chat_notifications)>
                        Chat notifications
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; font-weight:400;">
                        <input type="checkbox" name="push_notifications" value="1" style="width:auto;" @checked($user->push_notifications)>
                        Push notifications
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
            </form>
        </div>
    </div>

    <div class="grid grid-3" style="margin-top: 20px;">
        <a href="{{ route('my-products.index') }}" class="card" style="text-align:center;"><i class="fas fa-box" style="color:var(--gold);"></i> My Products</a>
        <a href="{{ route('orders.index') }}" class="card" style="text-align:center;"><i class="fas fa-truck" style="color:var(--gold);"></i> My Orders</a>
        <a href="{{ route('wishlist.index') }}" class="card" style="text-align:center;"><i class="fas fa-heart" style="color:var(--gold);"></i> Wishlist</a>
    </div>
@endsection

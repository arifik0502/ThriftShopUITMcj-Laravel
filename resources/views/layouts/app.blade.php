<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ThriftShop UiTMCJ')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    @php
        $cartCount = auth()->check() ? \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') : 0;
        $unreadMessages = auth()->check() ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() : 0;
    @endphp

    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">ThriftShop UiTMCJ</a>

        <nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Browse</a>
            <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">Tickets</a>
            @auth
                <a href="{{ route('my-products.index') }}">Sell</a>
                <a href="{{ route('cart.index') }}">Cart @if($cartCount) <span class="badge">{{ $cartCount }}</span> @endif</a>
                <a href="{{ route('inbox.index') }}">Inbox @if($unreadMessages) <span class="badge">{{ $unreadMessages }}</span> @endif</a>
            @endauth
        </nav>

        <div class="user-menu">
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline" style="color:#fff;">Admin</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="avatar-circle" title="{{ auth()->user()->username }}">
                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline" style="color:#fff;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-gold">Login / Sign Up</a>
            @endauth
        </div>
    </header>

    <main class="container" style="padding-top: 24px; padding-bottom: 60px;">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} ThriftShop UiTM Cawangan Johor. Built for students, by students.
    </footer>

    <div id="productModal" class="product-modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.6); align-items:center; justify-content:center; z-index:1000;">
        <div style="background:#fff; border-radius:12px; max-width:800px; width:92%; max-height:85vh; overflow-y:auto; position:relative;">
            <button onclick="closeProductPopup()" style="position:absolute; top:12px; right:16px; border:none; background:none; font-size:22px; cursor:pointer;">&times;</button>
            <div id="productModalBody" style="padding:24px;"></div>
        </div>
    </div>
    <style>.product-modal-overlay.open { display: flex !important; }</style>

    @stack('scripts')
</body>
</html>

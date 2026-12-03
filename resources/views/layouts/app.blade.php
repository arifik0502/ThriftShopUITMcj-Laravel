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
    <a class="skip-link" href="#main-content">Skip to content</a>
    @php
        $cartCount = auth()->check() ? \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') : 0;
        $unreadMessages = auth()->check() ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() : 0;
    @endphp

    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">ThriftShop<small>UiTM Cawangan Johor</small></a>

        <nav aria-label="Main navigation">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Browse</a>
            <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">Support</a>
            @auth
                <a href="{{ route('my-products.index') }}">Sell</a>
                <a href="{{ route('cart.index') }}">Cart @if($cartCount) <span class="badge">{{ $cartCount }}</span> @endif</a>
                <a href="{{ route('inbox.index') }}">Inbox @if($unreadMessages) <span class="badge">{{ $unreadMessages }}</span> @endif</a>
            @endauth
        </nav>

        <div class="user-menu">
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline">Admin</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="avatar-circle" title="{{ auth()->user()->username }}" aria-label="Your profile">
                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-gold">Sign in / Register</a>
            @endauth
        </div>
    </header>

    <main id="main-content" class="container site-main">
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
        &copy; {{ date('Y') }} ThriftShop UiTM Cawangan Johor. <a href="{{ route('tickets.index') }}">Support</a>
    </footer>

    <div id="productModal" class="product-modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.6); align-items:center; justify-content:center; z-index:1000;">
        <div class="product-modal-panel" role="dialog" aria-label="Product details" aria-modal="true">
            <button type="button" class="product-modal-close" aria-label="Close product details" onclick="closeProductPopup()">&times;</button>
            <div id="productModalBody" style="padding:24px;"></div>
        </div>
    </div>
    <style>.product-modal-overlay.open { display: flex !important; }</style>

    @stack('scripts')
</body>
</html>

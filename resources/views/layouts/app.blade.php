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

    <header class="site-header">
        <div class="navbar container">
            <a href="{{ route('home') }}" class="logo" aria-label="ThriftShop UiTMCJ home"><i class="fas fa-tag" aria-hidden="true"></i> ThriftShop <span>UiTMCJ</span></a>

            <button type="button" class="menu-toggle btn btn-outline btn-sm" aria-expanded="false" aria-controls="shop-nav">Menu</button>
            <nav id="shop-nav" aria-label="Marketplace">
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
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline">Admin</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="avatar-circle" title="{{ auth()->user()->username }}">
                        {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline">Sign in / Join</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container page-content @yield('main-class')">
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
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} ThriftShop UiTM Cawangan Johor</span>
            <span>Built for students, by students</span>
        </div>
    </footer>

    <dialog id="productModal" class="product-dialog" aria-label="Listing details">
        <button type="button" class="close-dialog btn btn-outline btn-sm" onclick="closeProductPopup()" aria-label="Close listing details">&times;</button>
        <div id="productModalBody" aria-live="polite"></div>
    </dialog>

    @stack('scripts')
</body>
</html>

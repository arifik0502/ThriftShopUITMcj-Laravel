@extends('layouts.app')

@section('title', 'ThriftShop UiTMCJ')

@section('content')
    <section class="exchange-hero" aria-labelledby="exchange-title">
        <div class="hero-copy">
            <h1 id="exchange-title">Secondhand,<br>on campus</h1>
            <p>Buy and sell books, clothes and everyday essentials with fellow UiTM Johor students.</p>
            <div class="hero-actions">
                <a href="{{ route('products.index') }}" class="btn btn-gold">Browse listings <span aria-hidden="true">→</span></a>
                <a href="{{ route('my-products.create') }}" class="text-link">Sell an item</a>
            </div>
        </div>
        <img class="hero-photo" src="{{ asset('images/campus-exchange.webp') }}" alt="A folded denim jacket beside well-used textbooks and a scientific calculator" width="1200" height="800" fetchpriority="high">
    </section>

    <section class="market-section" aria-labelledby="category-heading">
        <h2 id="category-heading" class="section-title">Shop by category</h2>
        <div class="category-directory">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-link">
                    <i class="fas {{ $category->icon ?? 'fa-tag' }}" aria-hidden="true"></i>
                    {{ $category->name }}
                    <span class="category-arrow fas fa-arrow-right" aria-hidden="true"></span>
                </a>
            @endforeach
        </div>
    </section>

    @foreach (['Featured' => $featuredProducts, 'Trending' => $trendingProducts] as $heading => $listings)
        @if ($listings->isNotEmpty())
            <section class="market-section" aria-label="{{ $heading }}">
                <h2 class="section-title">{{ $heading }}</h2>
                <div class="grid grid-4">
                    @foreach ($listings as $product)
                        @include('products.card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
@endsection

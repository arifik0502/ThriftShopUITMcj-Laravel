@extends('layouts.app')

@section('title', 'ThriftShop UiTMCJ')

@section('main-class', 'home-content')

@section('content')
    <section class="exchange-hero" aria-labelledby="exchange-title">
        <div class="hero-copy">
            <p class="campus-location"><i class="fas fa-location-dot" aria-hidden="true"></i> UiTM Cawangan Johor</p>
            <h1 id="exchange-title">Campus<br><span>exchange</span></h1>
            <p class="hero-description">Trade secondhand books, tech and everyday gear with fellow UiTM students.</p>
            <form class="hero-search" role="search" action="{{ route('products.index') }}">
                <label class="sr-only" for="campus-search">Search campus listings</label>
                <input id="campus-search" name="search" type="search" placeholder="Search campus listings" autocomplete="off">
                <button type="submit" aria-label="Search listings"><i class="fas fa-arrow-right" aria-hidden="true"></i></button>
            </form>
            <div class="hero-actions">
                <a href="{{ route('products.index') }}" class="text-link">Browse listings</a>
                <a href="{{ route('my-products.create') }}" class="text-link">Sell an item</a>
            </div>
        </div>
        @php
            $sceneObjects = ['Electronics' => 'audio', 'Fashion' => 'bag', 'Books & Media' => 'books'];
            $sceneCategories = $categories->whereIn('name', array_keys($sceneObjects));
        @endphp
        <figure class="scene">
            <div class="scene-image">
                <img class="hero-photo" src="{{ asset('images/exchange-scene.webp') }}" alt="Silver headphones, a blue shoulder bag and a pair of used textbooks" width="1500" height="1000" fetchpriority="high">
                @foreach ($sceneCategories as $category)
                    <a class="scene-marker marker-{{ $sceneObjects[$category->name] }}" href="{{ route('products.index', ['category' => $category->id]) }}" aria-label="Browse {{ $category->name }}">
                        <span class="marker-dot" aria-hidden="true">+</span>
                        <span class="marker-label">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
            @if ($sceneCategories->isNotEmpty())
                <figcaption class="scene-caption">
                    <span><i class="fas fa-crosshairs" aria-hidden="true"></i> Shop the scene</span>
                    <button type="button" class="scene-switch" aria-pressed="true" hidden>Labels <span aria-hidden="true"></span></button>
                </figcaption>
            @endif
        </figure>
    </section>

    <section class="market-section" aria-labelledby="category-heading">
        <h2 id="category-heading" class="section-title">Shop by category</h2>
        <div class="category-directory">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-link">
                    <i class="fas {{ $category->icon ?? 'fa-tag' }}" aria-hidden="true"></i>
                    <span>{{ $category->name }}</span>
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

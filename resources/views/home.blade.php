@extends('layouts.app')

@section('title', 'ThriftShop UiTMCJ')

@section('content')
    <section class="market-intro" aria-labelledby="market-title">
        <div>
            <p class="market-kicker">UiTM Cawangan Johor · Student marketplace</p>
            <h1 id="market-title">Good finds, closer to home.</h1>
            <p class="intro-copy">Buy second-hand essentials or sell items you no longer need to fellow UiTM students.</p>
        </div>
        <div class="market-search">
            <form method="GET" action="{{ route('products.index') }}">
                <label for="home-search">Find something on campus</label>
                <div class="market-search-row">
                    <input id="home-search" type="search" name="search" class="form-control" placeholder="Books, clothes, electronics...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
            <a class="market-sell-link" href="{{ auth()->check() ? route('my-products.create') : route('login') }}">Have something to sell? List an item &rarr;</a>
        </div>
    </section>

    <section class="category-section" aria-labelledby="category-title">
        <h2 id="category-title">Shop by category</h2>
        <ul class="category-links">
            <li><a href="{{ route('products.index') }}">All items</a></li>
            @foreach ($categories as $category)
                <li><a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a></li>
            @endforeach
        </ul>
    </section>

    @if ($featuredProducts->isNotEmpty())
        <section class="market-section" aria-labelledby="featured-title">
            <div class="market-section-heading">
                <h2 id="featured-title">Featured finds</h2>
                <a href="{{ route('products.index') }}">Browse all items</a>
            </div>
            <div class="grid grid-4">
                @foreach ($featuredProducts as $product)
                    @include('products.card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    @if ($trendingProducts->isNotEmpty())
        <section class="market-section" aria-labelledby="trending-title">
            <div class="market-section-heading"><h2 id="trending-title">Trending items</h2></div>
            <div class="grid grid-4">
                @foreach ($trendingProducts as $product)
                    @include('products.card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    @if ($featuredProducts->isEmpty() && $trendingProducts->isEmpty())
        <section class="market-section empty-state">
            <h2>Explore the marketplace</h2>
            <p>There are no featured or trending items at the moment. Browse all listings to see what's available.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Browse items</a>
        </section>
    @endif
@endsection

@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="card" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); color: #fff; text-align:center; padding: 50px 20px;">
        <h1 style="color: var(--gold); margin-bottom: 10px;">Welcome to ThriftShop UiTMCJ</h1>
        <p style="opacity:.85;">Buy and sell pre-loved items with fellow UiTM students &mdash; safely and easily.</p>
        <a href="{{ route('products.index') }}" class="btn btn-gold" style="margin-top:16px;">Browse Products</a>
    </div>

    <h2 class="section-title">Categories</h2>
    <div class="grid grid-4">
        @foreach ($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="card" style="text-align:center;">
                <i class="fas {{ $category->icon ?? 'fa-tag' }}" style="font-size: 28px; color: var(--gold);"></i>
                <p style="margin: 10px 0 0; font-weight:600;">{{ $category->name }}</p>
            </a>
        @endforeach
    </div>

    @if ($featuredProducts->isNotEmpty())
        <h2 class="section-title">Featured</h2>
        <div class="grid grid-4">
            @foreach ($featuredProducts as $product)
                @include('products.card', ['product' => $product])
            @endforeach
        </div>
    @endif

    @if ($trendingProducts->isNotEmpty())
        <h2 class="section-title">Trending</h2>
        <div class="grid grid-4">
            @foreach ($trendingProducts as $product)
                @include('products.card', ['product' => $product])
            @endforeach
        </div>
    @endif
@endsection

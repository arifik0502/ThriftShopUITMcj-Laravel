@extends('layouts.app')

@section('title', 'Browse listings · ThriftShop UiTMCJ')

@section('content')
    <h1 class="page-title">Browse listings</h1>

    <form method="GET" action="{{ route('products.index') }}" class="browse-filters">
        <div class="form-group">
            <label for="listing-search">Search listings</label>
            <input id="listing-search" type="search" name="search" value="{{ $search }}" placeholder="Search by item or description" class="form-control">
        </div>
        <div class="form-group">
            <label for="listing-category">Category</label>
            <select id="listing-category" name="category" class="form-control">
                <option value="0">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if ($products->isEmpty())
        <div class="empty-listings">
            @if ($search !== '' || $categoryId)
                <h2>No matching listings</h2>
                <a class="text-link" href="{{ route('products.index') }}">Clear filters</a>
            @else
                <h2>No listings yet</h2>
                <a class="text-link" href="{{ route('my-products.create') }}">List an item</a>
            @endif
        </div>
    @else
        <p class="result-count">{{ number_format($products->total()) }} {{ Str::plural('listing', $products->total()) }}</p>
        <div class="grid grid-4">
            @foreach ($products as $product)
                @include('products.card', ['product' => $product])
            @endforeach
        </div>
        {{ $products->links('pagination::default') }}
    @endif
@endsection

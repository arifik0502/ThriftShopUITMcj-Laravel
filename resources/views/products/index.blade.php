@extends('layouts.app')

@section('title', 'Browse Items')

@section('content')
    <h1 class="browse-heading">Browse items</h1>
    <form method="GET" action="{{ route('products.index') }}" class="browse-filter">
        <div>
            <label for="listing-search">Search</label>
            <input id="listing-search" type="search" name="search" value="{{ $search }}" placeholder="What are you looking for?" class="form-control">
        </div>
        <div>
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
        <div class="empty-state">
            <h2>No matching items</h2>
            <p>Try another search or browse a different category.</p>
            <a href="{{ route('products.index') }}" class="btn btn-outline">Clear filters</a>
        </div>
    @else
        <p class="results-summary">{{ $products->total() }} {{ Str::plural('item', $products->total()) }} found</p>
        <div class="grid grid-4">
            @foreach ($products as $product)
                @include('products.card', ['product' => $product])
            @endforeach
        </div>
        <div style="margin-top: 24px;">{{ $products->withQueryString()->links() }}</div>
    @endif
@endsection

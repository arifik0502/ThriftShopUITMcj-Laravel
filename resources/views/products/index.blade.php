@extends('layouts.app')

@section('title', 'Browse Products')

@section('content')
    <h1 class="section-title" style="margin-top:0;">Browse Products</h1>

    <form method="GET" action="{{ route('products.index') }}" class="card" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:24px;">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search products..." class="form-control" style="flex:2; min-width:200px;">
        <select name="category" class="form-control" style="flex:1; min-width:160px;">
            <option value="0">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if ($products->isEmpty())
        <div class="card" style="text-align:center; color: var(--muted);">No products found.</div>
    @else
        <div class="grid grid-4">
            @foreach ($products as $product)
                @include('products.card', ['product' => $product])
            @endforeach
        </div>
        <div style="margin-top: 24px;">{{ $products->links() }}</div>
    @endif
@endsection

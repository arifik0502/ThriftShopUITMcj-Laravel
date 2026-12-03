@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')
    <h1 style="margin-top:0;"><i class="fas fa-heart"></i> My Wishlist</h1>

    @if ($items->isEmpty())
        <div class="card" style="text-align:center; color: var(--muted);">
            Your wishlist is empty. <a href="{{ route('products.index') }}">Browse products</a>.
        </div>
    @else
        <div class="grid grid-4">
            @foreach ($items as $item)
                <div class="product-card">
                    <img src="{{ $item->product->imageUrl() }}" alt="{{ $item->product->title }}">
                    <div class="body">
                        <h3>{{ $item->product->title }}</h3>
                        <div class="meta">{{ $item->product->category->name ?? '' }}</div>
                        <div class="price-tag">{{ $item->product->formattedPrice() }}</div>
                        <div style="display:flex; gap:8px; margin-top:10px;">
                            <button type="button" class="btn btn-outline btn-sm" style="flex:1;" onclick="openProductPopup({{ $item->product->id }})">View</button>
                            <form method="POST" action="{{ route('wishlist.destroy', $item) }}" style="flex:1;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-block">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

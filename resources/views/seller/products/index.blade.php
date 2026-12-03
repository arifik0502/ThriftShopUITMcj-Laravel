@extends('layouts.app')

@section('title', 'My Products')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1 style="margin:0;">My Products</h1>
        <a href="{{ route('my-products.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Add Product</a>
    </div>

    @if ($products->isEmpty())
        <div class="card" style="text-align:center; margin-top:20px; color: var(--muted);">
            You haven't listed any products yet.
        </div>
    @else
        <div class="grid grid-3" style="margin-top:20px;">
            @foreach ($products as $product)
                <div class="product-card">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}">
                    <div class="body">
                        <h3>{{ $product->title }}</h3>
                        <div class="meta">{{ $product->category->name }} &middot; Stock: {{ $product->stock }}</div>
                        <div class="price-tag">{{ $product->formattedPrice() }}</div>
                        <div style="display:flex; gap:8px; margin-top:10px;">
                            <button type="button" class="btn btn-outline btn-sm" style="flex:1;" onclick="document.getElementById('edit-{{ $product->id }}').style.display='block'">Edit</button>
                            <form method="POST" action="{{ route('my-products.destroy', $product) }}" style="flex:1;" onsubmit="return confirm('Delete this product?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-block">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div id="edit-{{ $product->id }}" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.6); align-items:center; justify-content:center; z-index:1000;">
                    <div class="card" style="max-width:500px; width:92%; max-height:85vh; overflow-y:auto;">
                        <h3 style="margin-top:0;">Edit Product</h3>
                        <form method="POST" action="{{ route('my-products.update', $product) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" required value="{{ $product->title }}">
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" required>{{ $product->description }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Category</label>
                                <select name="category_id" class="form-control" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected($category->id === $product->category_id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div style="display:flex; gap:16px;">
                                <div class="form-group" style="flex:1;">
                                    <label>Price (RM)</label>
                                    <input type="number" step="0.01" min="0.01" name="price" class="form-control" required value="{{ $product->price }}">
                                </div>
                                <div class="form-group" style="flex:1;">
                                    <label>Stock</label>
                                    <input type="number" min="0" name="stock" class="form-control" required value="{{ $product->stock }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Replace Image (optional)</label>
                                <input type="file" name="image" accept="image/*" class="form-control">
                            </div>
                            <div style="display:flex; gap:10px;">
                                <button type="submit" class="btn btn-gold" style="flex:1;">Save Changes</button>
                                <button type="button" class="btn btn-outline" style="flex:1;" onclick="document.getElementById('edit-{{ $product->id }}').style.display='none'">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

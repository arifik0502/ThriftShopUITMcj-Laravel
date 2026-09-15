@extends('layouts.app')

@section('title', 'List a Product')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1 style="margin-top:0;">List a New Product</h1>

        <form method="POST" action="{{ route('my-products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" required>{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; gap:16px;">
                <div class="form-group" style="flex:1;">
                    <label>Price (RM)</label>
                    <input type="number" step="0.01" min="0.01" name="price" class="form-control" required value="{{ old('price') }}">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Stock</label>
                    <input type="number" min="0" name="stock" class="form-control" required value="{{ old('stock', 1) }}">
                </div>
            </div>
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" accept="image/*" class="form-control">
            </div>
            <button type="submit" class="btn btn-gold btn-block">Create Product</button>
        </form>
    </div>
@endsection

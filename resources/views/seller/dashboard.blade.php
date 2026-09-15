@extends('layouts.app')

@section('title', 'Seller Dashboard')

@section('content')
    <h1 style="margin-top:0;">Seller Dashboard</h1>

    <div class="grid grid-3">
        <div class="card"><div class="price" style="font-size:14px; color:var(--muted);">Total Products</div><div style="font-size:28px; font-weight:700;">{{ $totalProducts }}</div></div>
        <div class="card"><div class="price" style="font-size:14px; color:var(--muted);">Inventory Value</div><div style="font-size:28px; font-weight:700;">RM {{ number_format($inventoryValue, 2) }}</div></div>
        <div class="card"><div class="price" style="font-size:14px; color:var(--muted);">Total Stock</div><div style="font-size:28px; font-weight:700;">{{ $totalStock }}</div></div>
    </div>

    <h2 class="section-title">Products by Category</h2>
    <table class="data-table">
        <thead><tr><th>Category</th><th>Products</th><th>Stock</th></tr></thead>
        <tbody>
            @forelse ($categoryStats as $stat)
                <tr><td>{{ $stat->name }}</td><td>{{ $stat->product_count }}</td><td>{{ $stat->total_stock }}</td></tr>
            @empty
                <tr><td colspan="3" style="color:var(--muted);">No products yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2 class="section-title">Recent Products</h2>
    <table class="data-table">
        <thead><tr><th>Title</th><th>Category</th><th>Price</th><th>Stock</th><th>Listed</th></tr></thead>
        <tbody>
            @forelse ($recentProducts as $product)
                <tr>
                    <td>{{ $product->title }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->formattedPrice() }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="color:var(--muted);">No products yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <h1 style="margin-top:0;">Your Cart</h1>

    @if ($items->isEmpty())
        <div class="card" style="text-align:center; color: var(--muted);">
            Your cart is empty. <a href="{{ route('products.index') }}">Browse products</a>.
        </div>
    @else
        <div class="card">
            <table class="data-table">
                <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td style="display:flex; align-items:center; gap:10px;">
                                <img src="{{ $item->product->imageUrl() }}" style="width:44px; height:44px; object-fit:cover; border-radius:6px;">
                                {{ $item->product->title }}
                            </td>
                            <td>{{ $item->product->formattedPrice() }}</td>
                            <td style="width:140px;">
                                <form method="POST" action="{{ route('cart.update', $item) }}" style="display:flex; gap:6px;">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-control" style="width:70px;">
                                    <button type="submit" class="btn btn-outline btn-sm">Update</button>
                                </form>
                            </td>
                            <td>RM {{ number_format($item->subtotal(), 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}" onsubmit="return confirm('Remove this item?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="text-align:right; margin-top: 16px;">
                <div style="font-size:20px; font-weight:700;">Total: RM {{ number_format($total, 2) }}</div>
                <a href="{{ route('checkout.show') }}" class="btn btn-gold" style="margin-top:12px;">Proceed to Checkout</a>
            </div>
        </div>
    @endif
@endsection

<div class="product-card">
    <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" onclick="openProductPopup({{ $product->id }})" style="cursor:pointer;">
    <div class="body">
        <h3>{{ $product->title }}</h3>
        <div class="meta">{{ $product->category->name ?? '' }} &middot; by {{ $product->seller->username ?? 'Unknown' }}</div>
        <div class="price">{{ $product->formattedPrice() }}</div>
        <div style="display:flex; gap:8px; margin-top:10px;">
            <button type="button" class="btn btn-outline btn-sm" onclick="openProductPopup({{ $product->id }})" style="flex:1;">View</button>
            @auth
                <form method="POST" action="{{ route('cart.store') }}" style="flex:1;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-gold btn-sm btn-block"><i class="fas fa-cart-plus"></i></button>
                </form>
                <form method="POST" action="{{ route('wishlist.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-outline btn-sm" title="Add to wishlist"><i class="fas fa-heart"></i></button>
                </form>
            @endauth
        </div>
    </div>
</div>

<article class="product-card">
    <button type="button" class="product-photo" onclick="openProductPopup({{ $product->id }})" aria-label="View {{ $product->title }}">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy" decoding="async">
    </button>
    <div class="body">
        <h3>{{ $product->title }}</h3>
        <div class="meta">{{ $product->category->name ?? 'Uncategorized' }} &middot; {{ $product->seller->username ?? 'Unknown seller' }}</div>
        <div class="price">{{ $product->formattedPrice() }}</div>
        <div class="product-actions">
            <button type="button" class="btn btn-outline btn-sm view-product" onclick="openProductPopup({{ $product->id }})">View item</button>
            @auth
                <form method="POST" action="{{ route('cart.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-gold btn-sm" title="Add to cart" aria-label="Add {{ $product->title }} to cart"><i class="fas fa-cart-plus" aria-hidden="true"></i></button>
                </form>
                <form method="POST" action="{{ route('wishlist.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-outline btn-sm save-product" title="Save to wishlist" aria-label="Save {{ $product->title }} to wishlist"><i class="far fa-heart" aria-hidden="true"></i></button>
                </form>
            @endauth
        </div>
    </div>
</article>

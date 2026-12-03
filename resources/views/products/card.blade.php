<article class="product-card">
    <button type="button" class="listing-photo" onclick="openProductPopup({{ $product->id }})" aria-label="View {{ $product->title }}">
        <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" width="400" height="320">
        <span class="price-tag">{{ $product->formattedPrice() }}</span>
    </button>
    <div class="body">
        <h3>{{ $product->title }}</h3>
        <p class="meta">{{ $product->category->name ?? '' }} &middot; {{ $product->seller->username ?? 'Unknown' }}</p>
        <div class="listing-actions">
            <button type="button" class="text-link" onclick="openProductPopup({{ $product->id }})">View listing</button>
            @auth
                <form method="POST" action="{{ route('cart.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-outline btn-sm" aria-label="Add {{ $product->title }} to cart"><i class="fas fa-cart-plus" aria-hidden="true"></i></button>
                </form>
                <form method="POST" action="{{ route('wishlist.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-outline btn-sm" aria-label="Save {{ $product->title }} to wishlist"><i class="far fa-heart" aria-hidden="true"></i></button>
                </form>
            @endauth
        </div>
    </div>
</article>

<div style="display:flex; gap:24px; flex-wrap:wrap;">
    <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="width:280px; max-width:100%; border-radius:10px; object-fit:cover;">

    <div style="flex:1; min-width:240px;">
        <h2 style="margin-top:0;">{{ $product->title }}</h2>
        <div class="price" style="font-size:22px;">{{ $product->formattedPrice() }}</div>

        <p><i class="fas fa-tag"></i> {{ $product->category->name }}</p>
        <p><i class="fas fa-box"></i> {{ $product->stock }} in stock</p>
        <p><i class="fas fa-calendar"></i> Listed {{ $product->created_at->format('M d, Y') }}</p>

        <div class="card" style="background: var(--gray-bg); margin: 16px 0;">
            <strong>{{ $product->seller->username }}</strong>
            <div>
                @for ($i = 1; $i <= 5; $i++)
                    <span style="color: var(--gold);">{{ $i <= $product->seller->rating ? '★' : '☆' }}</span>
                @endfor
                {{ number_format($product->seller->rating, 1) }} ({{ $product->seller->reviews_count }} reviews)
            </div>
        </div>

        <p>{{ $product->description }}</p>

        @if (! $isOwnProduct)
            <div style="display:flex; gap:10px;">
                @auth
                    <form method="POST" action="{{ route('cart.store') }}" style="flex:1;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-gold btn-block"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                    </form>
                    @if ($canMessage)
                        <a href="{{ route('chat.show', ['product_id' => $product->id, 'seller_id' => $product->user_id]) }}" class="btn btn-primary" style="flex:1;">
                            <i class="fas fa-comments"></i> Message Seller
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-block">Login to buy or message seller</a>
                @endauth
            </div>
        @else
            <div class="alert" style="background:#fff3cd;">This is your own product.</div>
        @endif
    </div>
</div>

<hr style="margin: 24px 0;">

<h3><i class="fas fa-star"></i> Seller Reviews ({{ $reviews->count() }})</h3>

@auth
    @if ($canReview && ! $hasReviewed && ! $isOwnProduct)
        <form method="POST" action="{{ route('products.reviews.store') }}" class="card" style="margin-bottom:16px;">
            @csrf
            <input type="hidden" name="seller_id" value="{{ $product->user_id }}">
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="form-group">
                <label>Rating</label>
                <select name="rating" class="form-control" required>
                    <option value="5">★★★★★</option>
                    <option value="4">★★★★</option>
                    <option value="3">★★★</option>
                    <option value="2">★★</option>
                    <option value="1">★</option>
                </select>
            </div>
            <div class="form-group">
                <label>Your Review</label>
                <textarea name="comment" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-gold">Submit Review</button>
        </form>
    @elseif ($hasReviewed)
        <div class="alert alert-success">You have already reviewed this seller for this product.</div>
    @elseif (! $canReview && ! $isOwnProduct)
        <div class="alert" style="background:#fff3cd;">You can only review sellers after purchasing from them.</div>
    @endif
@else
    <p><a href="{{ route('login') }}">Login</a> to write a review.</p>
@endauth

@forelse ($reviews as $review)
    <div class="card" style="margin-bottom:10px;">
        <strong>{{ $review->reviewer->username }}</strong>
        <span style="color: var(--muted); font-size: 12px;">&middot; {{ $review->created_at->format('M d, Y') }}</span>
        <div>
            @for ($i = 1; $i <= 5; $i++)
                <span style="color: var(--gold);">{{ $i <= $review->rating ? '★' : '☆' }}</span>
            @endfor
        </div>
        <p style="margin-bottom:0;">{{ $review->comment }}</p>
    </div>
@empty
    <p style="color: var(--muted);">No reviews yet. Be the first to review this seller!</p>
@endforelse

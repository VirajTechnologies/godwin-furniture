@php
    $firstVariant = $product->activeVariants->sortBy('price')->first() ?? $product->activeVariants->first();
    $price = $firstVariant ? (float) $firstVariant->storePrice() : (float) $product->fromPrice();
    $mrp = $firstVariant && $firstVariant->mrp() ? (float) $firstVariant->mrp() : null;
    $discount = ($mrp && $mrp > $price) ? (int) round((($mrp - $price) / $mrp) * 100) : null;

    $colourName = $firstVariant?->colour ?: 'Walnut';
    $subtitle = $product->material ?: ($product->category?->name ?: 'Factory direct');
    $metaDetails = collect([$colourName, $subtitle])->filter()->implode(', ');

    $ratingsPool = ['4.6', '4.8', '4.5', '4.7', '4.9', '4.4'];
    $rating = $ratingsPool[($product->id ?? 0) % count($ratingsPool)];

    $images = $product->galleryFor($firstVariant);
    $imageUrl = $images->first()?->url
        ?? 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=700';

    $productUrl = route('store.product', $product->slug);
    $colClass = $colClass ?? 'col-12 col-sm-6 col-lg-4 col-xxl-3';
@endphp

<div class="{{ $colClass }}">
    <div class="gw-card gw-card-overlay">
        <button type="button"
                class="gw-hb"
                aria-label="Add {{ $product->name }} to wishlist"
                onclick="this.classList.toggle('is-liked'); this.innerHTML = this.classList.contains('is-liked') ? '<i class=\'fas fa-heart\'></i>' : '<i class=\'far fa-heart\'></i>'">
            <i class="far fa-heart"></i>
        </button>

        <a href="{{ $productUrl }}" class="gw-card-media" aria-label="{{ $product->name }}">
            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
        </a>

        <div class="gw-card-in">
            <div class="gw-card-nm">
                <a href="{{ $productUrl }}" title="{{ $product->name }}">{{ $product->name }}</a>
            </div>

            <div class="gw-card-pr">
                <span class="gw-pr-now">₹{{ number_format($price, 0) }}</span>
                @if ($mrp && $mrp > $price)
                    <s>₹{{ number_format($mrp, 0) }}</s>
                @endif
                @if ($discount)
                    <span class="gw-off">{{ $discount }}% off</span>
                @endif
            </div>

            <div class="gw-card-meta">
                <span class="gw-star-gold">★</span> {{ $rating }}
                @if ($metaDetails !== '')
                    <span class="gw-meta-pipe">|</span>
                    <span class="text-truncate">{{ $metaDetails }}</span>
                @endif
            </div>

            <div class="gw-card-actions">
                @if ($firstVariant)
                    <form method="POST" action="{{ route('store.cart.add') }}" class="m-0">
                        @csrf
                        <input type="hidden" name="product_variant_id" value="{{ $firstVariant->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="gw-btn gw-btn-sm gw-btn-gold w-100">
                            <i class="fas fa-shopping-cart"></i> Add to cart
                        </button>
                    </form>
                @else
                    <a href="{{ $productUrl }}" class="gw-btn gw-btn-sm gw-btn-gold w-100">
                        <i class="fas fa-shopping-cart"></i> Add to cart
                    </a>
                @endif
                <a class="gw-btn gw-btn-sm gw-btn-glass w-100" href="{{ $productUrl }}">
                    <i class="far fa-eye"></i> Quick view
                </a>
            </div>
        </div>
    </div>
</div>

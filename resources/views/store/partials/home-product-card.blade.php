@php
    /** @var array $item */
    $metaDetails = collect([$item['colour'] ?? null, $item['subtitle'] ?? null])->filter()->implode(', ');
@endphp
<div class="gw-card" @if (! empty($item['category_id'])) data-category-id="{{ $item['category_id'] }}" @endif data-product-id="{{ $item['id'] ?? '' }}">
    @if (! empty($item['badge']))
        <span class="gw-tag">{{ $item['badge'] }}</span>
    @endif
    <button type="button" class="gw-hb" aria-label="Wishlist" onclick="this.classList.toggle('is-liked'); this.innerHTML = this.classList.contains('is-liked') ? '<i class=\'fas fa-heart\'></i>' : '<i class=\'far fa-heart\'></i>'">
        <i class="far fa-heart"></i>
    </button>
    <a href="{{ $item['url'] }}" class="gw-card-media" aria-label="{{ $item['name'] }}">
        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy">
    </a>
    <div class="gw-card-in">
        <div class="gw-card-nm">
            <a href="{{ $item['url'] }}" title="{{ $item['name'] }}">{{ $item['name'] }}</a>
        </div>
        <div class="gw-card-pr">
            <span class="gw-pr-now">₹{{ number_format($item['price'], 0) }}</span>
            @if (! empty($item['mrp']) && $item['mrp'] > $item['price'])
                <s>₹{{ number_format($item['mrp'], 0) }}</s>
            @endif
            @if (! empty($item['discount']))
                <span class="gw-off">{{ $item['discount'] }}% off</span>
            @endif
        </div>
        <div class="gw-card-meta">
            <span class="gw-star-gold">★</span> {{ $item['rating'] }}
            @if ($metaDetails !== '')
                <span class="gw-meta-pipe">|</span>
                <span class="text-truncate">{{ $metaDetails }}</span>
            @endif
        </div>
        <div class="gw-card-actions">
            @if (! empty($item['variant_id']))
                <form method="POST" action="{{ route('store.cart.add') }}" class="m-0">
                    @csrf
                    <input type="hidden" name="product_variant_id" value="{{ $item['variant_id'] }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="gw-btn gw-btn-sm gw-btn-gold w-100">
                        <i class="fas fa-shopping-cart"></i> Add to cart
                    </button>
                </form>
            @else
                <a href="{{ $item['url'] }}" class="gw-btn gw-btn-sm gw-btn-gold w-100">
                    <i class="fas fa-shopping-cart"></i> Add to cart
                </a>
            @endif
            <a class="gw-btn gw-btn-sm gw-btn-glass w-100" href="{{ $item['url'] }}">
                <i class="far fa-eye"></i> Quick view
            </a>
        </div>
    </div>
</div>

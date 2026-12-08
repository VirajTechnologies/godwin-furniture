@php
    /** @var array $item */
@endphp
<div class="gw-card" @if (! empty($item['category_id'])) data-category-id="{{ $item['category_id'] }}" @endif data-product-id="{{ $item['id'] ?? '' }}">
    @if (! empty($item['is_new']))
        <span class="gw-tag">New</span>
    @elseif (! empty($item['badge']))
        <span class="gw-tag">{{ $item['badge'] }}</span>
    @endif
    <button type="button" class="gw-hb" aria-label="Wishlist" onclick="this.textContent = this.textContent.trim() === '♥' ? '♡' : '♥'">♡</button>
    <a href="{{ $item['url'] }}" class="gw-card-media">
        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy">
    </a>
    <div class="gw-card-in">
        <div class="gw-card-nm">
            <a href="{{ $item['url'] }}">{{ $item['name'] }}</a>
        </div>
        <div class="gw-card-pr">
            ₹{{ number_format($item['price'], 0) }}
            @if (! empty($item['mrp']) && $item['mrp'] > $item['price'])
                <s>₹{{ number_format($item['mrp'], 0) }}</s>
            @endif
            @if (! empty($item['discount']))
                <span class="gw-off">{{ $item['discount'] }}% off</span>
            @endif
        </div>
        <div class="gw-card-meta">
            ★ {{ $item['rating'] }} · <span class="gw-sw" style="background: {{ $item['colour_hex'] }};"></span>{{ $item['colour'] }} · {{ $item['subtitle'] }}
        </div>
        <div class="gw-card-actions">
            @if (! empty($item['variant_id']))
                <form method="POST" action="{{ route('store.cart.add') }}" class="d-inline m-0">
                    @csrf
                    <input type="hidden" name="product_variant_id" value="{{ $item['variant_id'] }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="gw-btn gw-btn-sm">Add to cart</button>
                </form>
            @else
                <a href="{{ $item['url'] }}" class="gw-btn gw-btn-sm">Add to cart</a>
            @endif
            <a class="gw-btn gw-btn-sm gw-btn-outline" href="{{ $item['url'] }}">Quick view</a>
        </div>
    </div>
</div>

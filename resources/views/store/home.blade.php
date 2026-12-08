@extends('layouts.store')

@section('title', 'GODWIN — Metal Furniture & Interiors')
@section('body_class', 'gw-home-theme')

@push('scripts')
    <script>
        function scrollCarouselTrack(trackId, direction) {
            var track = document.getElementById(trackId);
            if (!track) return;
            var card = track.querySelector('.gw-card, .gw-cat-card');
            var step = card ? (card.offsetWidth + 16) * 2 : 560;
            track.scrollBy({ left: direction === 'prev' ? -step : step, behavior: 'smooth' });
        }

        function godwinReadRecentlyViewed() {
            try {
                var raw = localStorage.getItem('godwin_recently_viewed');
                var list = raw ? JSON.parse(raw) : [];
                return Array.isArray(list) ? list : [];
            } catch (e) {
                return [];
            }
        }

        function godwinEscapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function godwinFormatInr(amount) {
            return '₹' + Number(amount || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 });
        }

        function godwinProductCardHtml(item) {
            var mrpHtml = (item.mrp && item.mrp > item.price)
                ? '<s>' + godwinEscapeHtml(godwinFormatInr(item.mrp)) + '</s>'
                : '';
            var discountHtml = item.discount
                ? '<span class="gw-off">' + godwinEscapeHtml(item.discount) + '% off</span>'
                : '';
            var metaParts = [item.colour || 'Grey', item.subtitle || 'GODWIN'].filter(Boolean).join(', ');
            var cartHtml = item.variant_id
                ? '<form method="POST" action="{{ route('store.cart.add') }}" class="m-0">'
                    + '<input type="hidden" name="_token" value="{{ csrf_token() }}">'
                    + '<input type="hidden" name="product_variant_id" value="' + godwinEscapeHtml(item.variant_id) + '">'
                    + '<input type="hidden" name="quantity" value="1">'
                    + '<button type="submit" class="gw-btn gw-btn-sm gw-btn-gold w-100"><i class="fas fa-shopping-cart"></i> Add to cart</button>'
                    + '</form>'
                : '<a href="' + godwinEscapeHtml(item.url) + '" class="gw-btn gw-btn-sm gw-btn-gold w-100"><i class="fas fa-shopping-cart"></i> Add to cart</a>';

            return '<div class="gw-card" data-product-id="' + godwinEscapeHtml(item.id || '') + '"'
                + (item.category_id ? ' data-category-id="' + godwinEscapeHtml(item.category_id) + '"' : '') + '>'
                + '<button type="button" class="gw-hb" aria-label="Wishlist" onclick="this.classList.toggle(\'is-liked\'); this.innerHTML = this.classList.contains(\'is-liked\') ? \'<i class=\\\'fas fa-heart\\\'></i>\' : \'<i class=\\\'far fa-heart\\\'></i>\'"><i class="far fa-heart"></i></button>'
                + '<a href="' + godwinEscapeHtml(item.url) + '" class="gw-card-media">'
                + '<img src="' + godwinEscapeHtml(item.image) + '" alt="' + godwinEscapeHtml(item.name) + '" loading="lazy">'
                + '</a>'
                + '<div class="gw-card-in">'
                + '<div class="gw-card-nm"><a href="' + godwinEscapeHtml(item.url) + '">' + godwinEscapeHtml(item.name) + '</a></div>'
                + '<div class="gw-card-pr"><span class="gw-pr-now">' + godwinEscapeHtml(godwinFormatInr(item.price)) + '</span>' + mrpHtml + discountHtml + '</div>'
                + '<div class="gw-card-meta"><span class="gw-star-gold">★</span> ' + godwinEscapeHtml(item.rating || '4.5')
                + ' <span class="gw-meta-pipe">|</span> <span class="text-truncate">' + godwinEscapeHtml(metaParts) + '</span></div>'
                + '<div class="gw-card-actions">' + cartHtml
                + '<a class="gw-btn gw-btn-sm gw-btn-glass w-100" href="' + godwinEscapeHtml(item.url) + '"><i class="far fa-eye"></i> Quick view</a>'
                + '</div></div></div>';
        }

        function godwinRenderRecentlyViewed() {
            var section = document.getElementById('recentlyViewedSection');
            var track = document.getElementById('recentlyViewedTrack');
            if (!section || !track) return;

            var items = godwinReadRecentlyViewed().slice(0, 8);
            if (!items.length) {
                section.classList.add('d-none');
                return;
            }

            track.innerHTML = items.map(godwinProductCardHtml).join('');
            section.classList.remove('d-none');
        }

        function godwinPrioritizeRecommended() {
            var track = document.getElementById('recommendedTrack');
            if (!track) return;

            var recent = godwinReadRecentlyViewed();
            var recentIds = {};
            var categoryScores = {};
            recent.forEach(function (item, index) {
                if (item.id != null) recentIds[String(item.id)] = true;
                if (item.category_id != null) {
                    categoryScores[String(item.category_id)] = (categoryScores[String(item.category_id)] || 0) + (recent.length - index);
                }
            });

            var cards = Array.prototype.slice.call(track.querySelectorAll('.gw-card'));
            cards.sort(function (a, b) {
                var aId = a.getAttribute('data-product-id') || '';
                var bId = b.getAttribute('data-product-id') || '';
                var aRecent = recentIds[aId] ? 1 : 0;
                var bRecent = recentIds[bId] ? 1 : 0;
                if (aRecent !== bRecent) return aRecent - bRecent;

                var aCat = categoryScores[a.getAttribute('data-category-id') || ''] || 0;
                var bCat = categoryScores[b.getAttribute('data-category-id') || ''] || 0;
                return bCat - aCat;
            });

            cards.forEach(function (card) { track.appendChild(card); });
        }

        document.addEventListener('DOMContentLoaded', function () {
            var messages = [
                'Discover the new era of metal furniture.',
                'Premium designs. Precision manufacturing.',
                'Explore our latest collections.'
            ];
            var idx = 0;
            var el = document.getElementById('gwAnnText');
            if (el) {
                setInterval(function () {
                    idx = (idx + 1) % messages.length;
                    el.textContent = messages[idx];
                }, 4000);
            }

            godwinRenderRecentlyViewed();
            godwinPrioritizeRecommended();
        });
    </script>
@endpush

@section('content')
    @include('store.partials.header')

    @php
        $roomModels = collect($storeMenu ?? [])->keyBy('name');
        $ratingsCycle = ['4.6', '4.4', '4.7', '4.5', '4.3', '4.2', '4.8', '4.6'];
        $fallbackImage = 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=700';

        $mapCarouselCards = function ($collection, bool $forceNew = false, ?string $badge = null) use ($ratingsCycle, $fallbackImage): array {
            $cards = [];
            foreach (collect($collection)->values() as $idx => $prod) {
                $firstVariant = $prod->activeVariants->sortBy('price')->first() ?? $prod->activeVariants->first();
                $price = $firstVariant ? (float) $firstVariant->storePrice() : (float) $prod->fromPrice();
                $mrp = $firstVariant && $firstVariant->mrp() ? (float) $firstVariant->mrp() : null;
                $discount = ($mrp && $mrp > $price) ? (int) round((($mrp - $price) / $mrp) * 100) : null;
                $colourName = $firstVariant?->colour ?: 'Grey';
                $colourHex = $firstVariant?->colour_hex ?: \App\Support\Catalog::colourHex($colourName);

                $cards[] = [
                    'id' => $prod->id,
                    'category_id' => $prod->category_id,
                    'name' => $prod->name,
                    'price' => $price,
                    'mrp' => $mrp,
                    'discount' => $discount,
                    'rating' => $ratingsCycle[$idx % count($ratingsCycle)],
                    'colour' => $colourName,
                    'colour_hex' => $colourHex,
                    'subtitle' => $prod->material ?: ($prod->product_category ?: 'GODWIN'),
                    'is_new' => $forceNew,
                    'badge' => $badge,
                    'image' => $prod->primaryImageUrl() ?: $fallbackImage,
                    'url' => route('store.product', $prod->slug),
                    'variant_id' => $firstVariant?->id,
                ];
            }

            return $cards;
        };

        $fallbackDeal = [
            ['id' => null, 'category_id' => null, 'name' => 'Nest Side Table', 'price' => 4900, 'mrp' => 6500, 'discount' => 25, 'rating' => '4.1', 'colour' => 'Black', 'colour_hex' => '#222224', 'subtitle' => 'Mild Steel', 'is_new' => false, 'badge' => 'Festive', 'image' => 'https://images.unsplash.com/photo-1532372576444-dda954194ad0?auto=format&fit=crop&q=80&w=700', 'url' => route('store.catalog', ['sort' => 'discount_desc']), 'variant_id' => null],
            ['id' => null, 'category_id' => null, 'name' => 'Rolo Dining Chair', 'price' => 5900, 'mrp' => 7500, 'discount' => 21, 'rating' => '4.2', 'colour' => 'Black', 'colour_hex' => '#222224', 'subtitle' => 'Mild Steel', 'is_new' => false, 'badge' => 'Festive', 'image' => 'https://images.unsplash.com/photo-1592078615290-033ee584e267?auto=format&fit=crop&q=80&w=700', 'url' => route('store.catalog', ['sort' => 'discount_desc']), 'variant_id' => null],
            ['id' => null, 'category_id' => null, 'name' => 'Axis Office Chair', 'price' => 11900, 'mrp' => 14900, 'discount' => 20, 'rating' => '4.5', 'colour' => 'Black', 'colour_hex' => '#222224', 'subtitle' => 'Metal + Upholstery', 'is_new' => false, 'badge' => 'Festive', 'image' => 'https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?auto=format&fit=crop&q=80&w=700', 'url' => route('store.catalog', ['sort' => 'discount_desc']), 'variant_id' => null],
            ['id' => null, 'category_id' => null, 'name' => 'Orla Coffee Table', 'price' => 12900, 'mrp' => 15900, 'discount' => 19, 'rating' => '4.5', 'colour' => 'Gold', 'colour_hex' => '#b8975a', 'subtitle' => 'Metal + Glass', 'is_new' => false, 'badge' => 'Festive', 'image' => 'https://images.unsplash.com/photo-1532372576444-dda954194ad0?auto=format&fit=crop&q=80&w=700', 'url' => route('store.catalog', ['sort' => 'discount_desc']), 'variant_id' => null],
            ['id' => null, 'category_id' => null, 'name' => 'Voss 2-Seater Sofa', 'price' => 36900, 'mrp' => 44900, 'discount' => 18, 'rating' => '4.7', 'colour' => 'Green', 'colour_hex' => '#4d6b57', 'subtitle' => 'Metal + Upholstery', 'is_new' => false, 'badge' => 'Festive', 'image' => $fallbackImage, 'url' => route('store.catalog', ['sort' => 'discount_desc']), 'variant_id' => null],
            ['id' => null, 'category_id' => null, 'name' => 'Hale Metal Bed (Queen)', 'price' => 28900, 'mrp' => 34900, 'discount' => 17, 'rating' => '4.7', 'colour' => 'Black', 'colour_hex' => '#222224', 'subtitle' => 'Mild Steel', 'is_new' => false, 'badge' => 'Festive', 'image' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&q=80&w=700', 'url' => route('store.catalog', ['sort' => 'discount_desc']), 'variant_id' => null],
        ];

        $bestSellerPool = collect($featuredProducts ?? [])->concat($newProducts ?? [])->unique('id')->take(8);
        $bestSellerCards = $mapCarouselCards($bestSellerPool, false);
        $newArrivalCards = $mapCarouselCards(collect($newProducts ?? [])->take(8), true);
        $festivalOfferCards = $mapCarouselCards(collect($dealProducts ?? [])->take(8), false, 'Festive');
        $bestDealCards = $mapCarouselCards(collect($dealProducts ?? [])->take(8), false);
        $recommendedCards = $mapCarouselCards(collect($recommendedProducts ?? [])->take(8), false);

        if ($bestSellerCards === []) {
            $bestSellerCards = array_map(fn ($card) => array_merge($card, ['badge' => null, 'is_new' => true]), $fallbackDeal);
        }
        if ($newArrivalCards === []) {
            $newArrivalCards = array_map(fn ($card) => array_merge($card, ['badge' => null, 'is_new' => true, 'url' => route('store.catalog', ['sort' => 'newest'])]), $fallbackDeal);
        }
        if ($festivalOfferCards === []) {
            $festivalOfferCards = $fallbackDeal;
        }
        if ($bestDealCards === []) {
            $bestDealCards = array_map(fn ($card) => array_merge($card, ['badge' => null]), $fallbackDeal);
        }
        if ($recommendedCards === []) {
            $recommendedCards = $bestSellerCards;
        }

        $shopTheLooks = [
            ['label' => 'Living Room Look', 'slug' => $roomModels->get('Living Room')?->slug, 'query' => 'Sofa', 'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=800'],
            ['label' => 'Bedroom Look', 'slug' => $roomModels->get('Bedroom')?->slug, 'query' => 'Bed', 'image' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&q=80&w=800'],
            ['label' => 'Dining Look', 'slug' => $roomModels->get('Dining Room')?->slug, 'query' => 'Dining', 'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=800'],
            ['label' => 'Office Look', 'slug' => $roomModels->get('Office')?->slug, 'query' => 'Office', 'image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&q=80&w=800'],
            ['label' => 'Outdoor Look', 'slug' => $roomModels->get('Outdoor')?->slug, 'query' => 'Outdoor', 'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=800'],
        ];

        $whyGodwin = [
            ['title' => 'Manufacturer direct', 'desc' => 'Crafted in our own facilities with zero middleman markup.'],
            ['title' => 'Precision metal engineering', 'desc' => 'Heavy-gauge CRCA steel and laser-accurate joinery.'],
            ['title' => 'Premium upholstery', 'desc' => 'Curated velvets, bouclé, linen blends and full-grain leathers.'],
            ['title' => 'Durable construction', 'desc' => '7-tank anti-rust treatment and oven-baked powder coating.'],
            ['title' => 'Modern designs', 'desc' => 'Slim architectural silhouettes balanced for contemporary homes.'],
            ['title' => 'Custom manufacturing', 'desc' => 'Tailored dimensions, finishes and fabrics built to order.'],
        ];
    @endphp

    <main>
        <!-- Hero Section -->
        <section class="gw-hero">
            <div class="gw-hero-media">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=1800" alt="Grow with Godwin">
                <div class="gw-hero-scrim"></div>
            </div>
            <div class="gw-hero-tx">
                <h1>Grow with Godwin</h1>
                <p>Make money with us. Partner as an agent or reseller and bring premium GODWIN metal furniture to your market with manufacturer-backed support.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="gw-btn" href="https://wa.me/917418759171?text=Hi%20GODWIN,%20I%20would%20like%20to%20partner%20and%20Grow%20with%20Godwin." target="_blank" rel="noopener">Become a partner</a>
                    <a class="gw-btn gw-btn-outline" href="{{ route('store.catalog') }}">Explore collections</a>
                </div>
            </div>
        </section>

        <!-- Best sellers -->
        <section class="gw-wrap">
            <div class="gw-bar">
                <h2 class="m-0">Best sellers</h2>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('store.catalog', ['sort' => 'popular']) }}" class="gw-view-link">View all</a>
                    <div class="d-none d-sm-flex align-items-center gap-1">
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestSellersTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestSellersTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="gw-row" id="bestSellersTrack">
                @foreach ($bestSellerCards as $item)
                    @include('store.partials.home-product-card', ['item' => $item])
                @endforeach
            </div>
        </section>

        <!-- New arrivals -->
        <section class="gw-wrap">
            <div class="gw-bar">
                <h2 class="m-0">New arrivals</h2>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('store.catalog', ['sort' => 'newest']) }}" class="gw-view-link">View all</a>
                    <div class="d-none d-sm-flex align-items-center gap-1">
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('newArrivalsTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('newArrivalsTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="gw-row" id="newArrivalsTrack">
                @foreach ($newArrivalCards as $item)
                    @include('store.partials.home-product-card', ['item' => $item])
                @endforeach
            </div>
        </section>

        <!-- Festival offers -->
        <section class="gw-wrap">
            <div class="gw-bar">
                <h2 class="m-0">Festival offers</h2>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-view-link">View all</a>
                    <div class="d-none d-sm-flex align-items-center gap-1">
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('festivalOffersTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('festivalOffersTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="gw-row" id="festivalOffersTrack">
                @foreach ($festivalOfferCards as $item)
                    @include('store.partials.home-product-card', ['item' => $item])
                @endforeach
            </div>
        </section>

        <!-- Best deals -->
        <section class="gw-wrap" id="deals">
            <div class="gw-bar">
                <h2 class="m-0">Best deals</h2>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-view-link">View all</a>
                    <div class="d-none d-sm-flex align-items-center gap-1">
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestDealsTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestDealsTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="gw-row" id="bestDealsTrack">
                @foreach ($bestDealCards as $item)
                    @include('store.partials.home-product-card', ['item' => $item])
                @endforeach
            </div>
        </section>

        <!-- Shop the look -->
        <section class="gw-wrap">
            <div class="gw-bar">
                <h2 class="m-0">Shop the look</h2>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('store.catalog') }}" class="gw-view-link">View all</a>
                    <div class="d-none d-sm-flex align-items-center gap-1">
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('shopTheLookTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('shopTheLookTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="gw-row" id="shopTheLookTrack">
                @foreach ($shopTheLooks as $look)
                    @php
                        $lookUrl = $look['slug']
                            ? route('store.catalog', ['category' => $look['slug']])
                            : route('store.catalog', ['q' => $look['query']]);
                    @endphp
                    <a class="gw-cat-card gw-look-card" href="{{ $lookUrl }}">
                        <div class="gw-cat-media gw-look-media">
                            <img src="{{ $look['image'] }}" alt="{{ $look['label'] }}" loading="lazy">
                        </div>
                        <b>{{ $look['label'] }}</b>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Recently viewed -->
        <section class="gw-wrap d-none" id="recentlyViewedSection">
            <div class="gw-bar">
                <h2 class="m-0">Recently viewed</h2>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('recentlyViewedTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('recentlyViewedTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="gw-row" id="recentlyViewedTrack"></div>
        </section>

        <!-- Recommended for you -->
        <section class="gw-wrap">
            <div class="gw-bar">
                <h2 class="m-0">Recommended for you</h2>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('store.catalog', ['sort' => 'popular']) }}" class="gw-view-link">View all</a>
                    <div class="d-none d-sm-flex align-items-center gap-1">
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('recommendedTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                        <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('recommendedTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="gw-row" id="recommendedTrack">
                @foreach ($recommendedCards as $item)
                    @include('store.partials.home-product-card', ['item' => $item])
                @endforeach
            </div>
        </section>

        <!-- Festival Collection Sale -->
        <section class="gw-banner gw-banner-stone" id="festival-collection-sale">
            <div class="gw-banner-tx">
                <h2>Festival Collection Sale</h2>
                <p>Limited-time festive savings across sofas, beds, dining and more. Shop the season’s best metal furniture deals.</p>
                <a class="gw-btn" href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}">Shop the sale</a>
            </div>
            <div class="gw-banner-media">
                <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1200" alt="Festival Collection Sale" loading="lazy">
            </div>
        </section>

        <!-- Room Spaces Showcase (Living Room, Bedroom, Dining Room, Office, Outdoor Living) -->
        @php
            $roomShowcases = [
                [
                    'name' => 'Living Room',
                    'desc' => 'Sofas, lounge chairs and tables built on slim, strong metal frames.',
                    'slug' => $roomModels->get('Living Room')?->slug,
                    'query' => 'Sofa',
                    'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1400',
                ],
                [
                    'name' => 'Bedroom',
                    'desc' => 'Metal bed frames and storage with a quiet, warm finish.',
                    'slug' => $roomModels->get('Bedroom')?->slug,
                    'query' => 'Bed',
                    'image' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&q=80&w=1400',
                ],
                [
                    'name' => 'Dining Room',
                    'desc' => 'Tables and chairs made for long dinners and daily use.',
                    'slug' => $roomModels->get('Dining Room')?->slug,
                    'query' => 'Dining',
                    'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=1400',
                ],
                [
                    'name' => 'Office',
                    'desc' => 'Desks, chairs and workstations for focused work.',
                    'slug' => $roomModels->get('Office')?->slug,
                    'query' => 'Office',
                    'image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&q=80&w=1400',
                ],
                [
                    'name' => 'Outdoor Living',
                    'desc' => 'Powder-coated frames that handle sun, rain and company.',
                    'slug' => $roomModels->get('Outdoor')?->slug,
                    'query' => 'Outdoor',
                    'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=1400',
                ],
            ];
        @endphp
        <section class="gw-spaces-showcase" id="spaces">
            @foreach ($roomShowcases as $space)
                @php
                    $exploreUrl = $space['slug']
                        ? route('store.catalog', ['category' => $space['slug']])
                        : route('store.catalog', ['q' => $space['query']]);
                    $shopUrl = $space['slug']
                        ? route('store.catalog', ['category' => $space['slug'], 'sort' => 'popular'])
                        : route('store.catalog', ['q' => $space['query'], 'sort' => 'popular']);
                @endphp
                <div class="gw-room">
                    <div class="gw-room-media">
                        <img src="{{ $space['image'] }}" alt="{{ $space['name'] }}" loading="lazy">
                    </div>
                    <div class="gw-room-tx">
                        <h2>{{ $space['name'] }}</h2>
                        <p>{{ $space['desc'] }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="gw-btn gw-btn-outline" href="{{ $exploreUrl }}">Explore room</a>
                            <a class="gw-btn" href="{{ $shopUrl }}">Shop this space</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        <!-- Why GODWIN? -->
        <section class="gw-wrap" id="why-godwin">
            <h2>Why GODWIN?</h2>
            <div class="gw-cols">
                @foreach ($whyGodwin as $pillar)
                    <div class="gw-pillar-item">
                        <h3>{{ $pillar['title'] }}</h3>
                        <p class="m-0">{{ $pillar['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 15. Give the Gift of Great Design (Gift Card Banner) -->
        <section class="gw-banner gw-banner-stone">
            <div class="gw-banner-media" style="min-height: 300px;">
                <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&q=80&w=1200" alt="GODWIN Gift Cards" loading="lazy">
            </div>
            <div class="gw-banner-tx">
                <h2>Give the gift of great design.</h2>
                <p>Make every space special with a GODWIN Gift Card.</p>
                <a class="gw-btn" href="{{ route('store.catalog') }}">Explore gift cards</a>
            </div>
        </section>

        <!-- 16. Customer Reviews -->
        <section class="gw-wrap">
            <h2>Customer reviews</h2>
            <p class="gw-reviews-note">Verified buyer reviews from homes, studios and commercial spaces furnished by GODWIN across India.</p>
        </section>
    </main>

    @include('store.partials.footer')

    <!-- Floating WhatsApp Action Button -->
    <div class="designer-floating-widget">
        <a href="https://wa.me/917418759171" target="_blank" class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-lg text-decoration-none" style="width: 52px; height: 52px; background-color: #25D366; font-size: 26px;" title="Chat with GODWIN on WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <!-- Mobile Bottom App Bar -->
    <nav class="mobile-bottom-nav d-lg-none">
        <a href="{{ route('store.home') }}" class="mobile-nav-item active">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('store.catalog') }}" class="mobile-nav-item">
            <i class="fas fa-compass"></i>
            <span>Explore</span>
        </a>
        <a href="{{ route('store.cart') }}" class="mobile-nav-item">
            <i class="fas fa-shopping-bag"></i>
            <span>Cart</span>
            @if (($cartCount ?? 0) > 0)
                <span class="mobile-nav-badge">{{ $cartCount }}</span>
            @endif
        </a>
        <a href="#" class="mobile-nav-item" data-bs-toggle="offcanvas" data-bs-target="#mobileNav">
            <i class="far fa-user"></i>
            <span>Menu</span>
        </a>
    </nav>

    <!-- Mobile Offcanvas Menu Drawer -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav" style="background: var(--bg);">
        <div class="offcanvas-header p-4" style="background: var(--ink); color: var(--bg);">
            <div class="d-flex align-items-center gap-3">
                <div>
                    <h5 class="m-0 text-white" style="font-family: 'Cormorant Garamond', serif; letter-spacing: .16em;">GODWIN</h5>
                    <span class="small" style="color: var(--stone);">Metal Furniture &amp; Interiors</span>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4">
            <h6 class="text-uppercase small mb-3" style="color: var(--mut); letter-spacing: .08em;">Browse Categories</h6>
            <ul class="nav flex-column gap-2">
                @forelse ($storeMenu ?? [] as $room)
                    <li class="nav-item">
                        <a class="nav-link px-0 py-1 fw-medium" style="color: var(--ink);" href="{{ route('store.catalog', ['category' => $room->slug]) }}">
                            {{ $room->name }}
                        </a>
                        @if ($room->children->isNotEmpty())
                            <ul class="list-unstyled ps-3 mb-2">
                                @foreach ($room->children->take(6) as $child)
                                    <li>
                                        <a class="nav-link px-0 py-1 small" style="color: var(--mut);" href="{{ route('store.catalog', ['category' => $child->slug]) }}">{{ $child->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @empty
                    <li class="nav-item"><a class="nav-link px-0" style="color: var(--ink);" href="{{ route('store.catalog') }}">Furniture Catalog</a></li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection

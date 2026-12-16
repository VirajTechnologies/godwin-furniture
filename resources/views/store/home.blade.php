@extends('layouts.store')

@section('title', 'GODWIN — Metal Furniture & Interiors')
@section('body_class', 'gw-home-theme')

@push('scripts')
    <script>
        function scrollCarouselTrack(trackId, direction) {
            var track = document.getElementById(trackId);
            if (!track) return;
            var card = track.querySelector('.gw-card, .gw-cat-card, .gw-reel-card');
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
            var heroEl = document.getElementById('gwHeroCarousel');
            if (heroEl && typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
                var heroCarousel = bootstrap.Carousel.getOrCreateInstance(heroEl, {
                    interval: 4500,
                    ride: 'carousel',
                    pause: false,
                    wrap: true
                });
                heroCarousel.cycle();
            }

            var messages = [
                'Discover the new era of metal furniture',
                'Premium designs. Precision manufacturing',
                'Explore our latest collections'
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
        <!-- Hero Section Slider -->
        <section id="gwHeroCarousel" class="carousel slide carousel-fade gw-hero-carousel" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="false">
            <div class="carousel-indicators gw-hero-indicators">
                <button type="button" data-bs-target="#gwHeroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#gwHeroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            </div>

            <div class="carousel-inner">
                <!-- Slide 1: Grow with Godwin -->
                <div class="carousel-item active">
                    <div class="gw-hero">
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
                    </div>
                </div>

                <!-- Slide 2: METYUGA -->
                <div class="carousel-item">
                    <div class="gw-hero">
                        <div class="gw-hero-media">
                            <img src="{{ asset('store/images/hero-metyuga.jpg') }}" alt="Godwin Presents METYUGA">
                            <div class="gw-hero-scrim gw-hero-scrim-soft"></div>
                        </div>
                        <div class="gw-hero-tx">
                            <p class="mb-2">Godwin Presents you the</p>
                            <h1 class="gw-hero-title-metyuga">
                                next generation<br>
                                of furniture<br>
                                &ldquo;METYUGA&rdquo;
                            </h1>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <a class="gw-btn" href="{{ route('store.catalog') }}">Explore METYUGA</a>
                                <a class="gw-btn gw-btn-outline" href="{{ route('store.catalog', ['sort' => 'newest']) }}">New arrivals</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="gw-hero-nav gw-hero-prev" type="button" data-bs-target="#gwHeroCarousel" data-bs-slide="prev" aria-label="Previous slide">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="gw-hero-nav gw-hero-next" type="button" data-bs-target="#gwHeroCarousel" data-bs-slide="next" aria-label="Next slide">
                <i class="fas fa-chevron-right"></i>
            </button>
        </section>

        <!-- Instagram Reels (@godwin_groups) -->
        @php
            $igHandle = $instagramUsername ?? 'godwin_groups';
            $igProfileUrl = 'https://www.instagram.com/'.$igHandle.'/';
            $igReelsList = $instagramReels ?? [];
        @endphp
        @if (! empty($igReelsList))
            <section class="gw-wrap" id="instagramReelsSection">
                <div class="gw-bar">
                    <h2 class="m-0 d-flex align-items-center gap-2">
                        <span>Reels from &#64;{{ $igHandle }}</span>
                    </h2>
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ $igProfileUrl }}" target="_blank" rel="noopener" class="gw-view-link">
                            <i class="fab fa-instagram me-1"></i> Follow &#64;{{ $igHandle }}
                        </a>
                        <div class="d-none d-sm-flex align-items-center gap-1">
                            <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('igReelsTrack', 'prev')" aria-label="Previous reels"><i class="fas fa-chevron-left"></i></button>
                            <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('igReelsTrack', 'next')" aria-label="Next reels"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
                <div class="gw-row" id="igReelsTrack">
                    @foreach ($igReelsList as $reel)
                        <button type="button"
                                class="gw-reel-card"
                                data-reel-video="{{ $reel['video_url'] ?? '' }}"
                                data-reel-embed="{{ $reel['embed_url'] ?? '' }}"
                                data-reel-permalink="{{ $reel['permalink'] }}"
                                data-reel-thumb="{{ $reel['thumbnail'] }}"
                                data-reel-caption="{{ $reel['caption'] }}"
                                onclick="gwOpenReelModal(this)"
                                aria-label="Play Instagram reel">
                            <img src="{{ $reel['thumbnail'] }}" alt="{{ \Illuminate\Support\Str::limit($reel['caption'], 60) }}" loading="lazy">
                            <span class="gw-reel-badge">
                                <i class="fab fa-instagram"></i> &#64;{{ $igHandle }}
                            </span>
                            <span class="gw-reel-play" aria-hidden="true">
                                <i class="fas fa-play"></i>
                            </span>
                            <div class="gw-reel-caption">
                                {{ \Illuminate\Support\Str::limit($reel['caption'], 78) }}
                            </div>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Best sellers (Cards Left · Text Right) -->
        <section class="gw-split-shelf">
            <div class="gw-split-cards">
                <div class="gw-row" id="bestSellersTrack">
                    @foreach ($bestSellerCards as $item)
                        @include('store.partials.home-product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
            <div class="gw-split-tx">
                <h2>Best sellers</h2>
                <p>Customer-favourite sofas, tables and chairs built on slim, strong CRCA metal frames.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.catalog', ['sort' => 'popular']) }}" class="gw-btn gw-btn-outline">View all</a>
                    <a href="{{ route('store.catalog', ['sort' => 'best_selling']) }}" class="gw-btn">Shop best sellers</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestSellersTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestSellersTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- New arrivals (Text Left · Cards Right) -->
        <section class="gw-split-shelf gw-split-reverse">
            <div class="gw-split-cards">
                <div class="gw-row" id="newArrivalsTrack">
                    @foreach ($newArrivalCards as $item)
                        @include('store.partials.home-product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
            <div class="gw-split-tx">
                <h2>New arrivals</h2>
                <p>Fresh architectural silhouettes and new upholstery finishes straight from the GODWIN factory.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.catalog', ['sort' => 'newest']) }}" class="gw-btn gw-btn-outline">View all</a>
                    <a href="{{ route('store.catalog', ['sort' => 'newest']) }}" class="gw-btn">Explore new</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('newArrivalsTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('newArrivalsTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Festival offers (Cards Left · Text Right) -->
        <section class="gw-split-shelf">
            <div class="gw-split-cards">
                <div class="gw-row" id="festivalOffersTrack">
                    @foreach ($festivalOfferCards as $item)
                        @include('store.partials.home-product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
            <div class="gw-split-tx">
                <h2>Festival offers</h2>
                <p>Limited-time festive savings across our most loved metal furniture and signature upholstered pieces.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-btn gw-btn-outline">View all</a>
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-btn">Shop offers</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('festivalOffersTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('festivalOffersTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Best deals (Text Left · Cards Right) -->
        <section class="gw-split-shelf gw-split-reverse" id="deals">
            <div class="gw-split-cards">
                <div class="gw-row" id="bestDealsTrack">
                    @foreach ($bestDealCards as $item)
                        @include('store.partials.home-product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
            <div class="gw-split-tx">
                <h2>Best deals</h2>
                <p>Factory-direct pricing with the highest savings on living, dining, bedroom and office essentials.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-btn gw-btn-outline">View all</a>
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-btn">Shop deals</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestDealsTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('bestDealsTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Discount Products (Cards Left · Text Right · Sorted High to Low) -->
        @php
            $discountProductCards = $bestDealCards;
            usort($discountProductCards, static fn (array $a, array $b): int => ((int) ($b['discount'] ?? 0)) <=> ((int) ($a['discount'] ?? 0)));
        @endphp
        <section class="gw-split-shelf" id="discount-products">
            <div class="gw-split-cards">
                <div class="gw-row" id="discountProductsTrack">
                    @foreach ($discountProductCards as $item)
                        @include('store.partials.home-product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
            <div class="gw-split-tx">
                <h2>Discount Products</h2>
                <p>Biggest markdowns first — explore our highest-discounted GODWIN metal furniture sorted from high to low.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-btn gw-btn-outline">View all</a>
                    <a href="{{ route('store.catalog', ['sort' => 'discount_desc']) }}" class="gw-btn">Shop discounts</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('discountProductsTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('discountProductsTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Room Spaces Showcase (Living Room, Bedroom, Dining Room, Outdoor Living · Subcategory Carousels) -->
        @php
            $roomShowcases = [
                [
                    'name' => 'Living Room',
                    'room_key' => 'Living Room',
                    'desc' => 'Sofas, lounge chairs and tables built on slim, strong metal frames.',
                    'query' => 'Sofa',
                    'images' => [
                        'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1532372576444-dda954194ad0?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&q=80&w=800',
                    ],
                    'fallback_subs' => [
                        ['label' => 'Sofas', 'query' => 'Sofa'],
                        ['label' => 'Lounge & Accent Chairs', 'query' => 'Chair'],
                        ['label' => 'Coffee & Center Tables', 'query' => 'Coffee Table'],
                        ['label' => 'Side Tables & Consoles', 'query' => 'Table'],
                    ],
                ],
                [
                    'name' => 'Bedroom',
                    'room_key' => 'Bedroom',
                    'desc' => 'Metal bed frames and storage with a quiet, warm finish.',
                    'query' => 'Bed',
                    'images' => [
                        'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&q=80&w=800',
                    ],
                    'fallback_subs' => [
                        ['label' => 'Metal Bed Frames', 'query' => 'Bed'],
                        ['label' => 'Nightstands & Side Tables', 'query' => 'Nightstand'],
                        ['label' => 'Wardrobes & Storage', 'query' => 'Wardrobe'],
                        ['label' => 'Dressing Tables', 'query' => 'Dressing'],
                    ],
                ],
                [
                    'name' => 'Dining Room',
                    'room_key' => 'Dining Room',
                    'desc' => 'Tables and chairs made for long dinners and daily use.',
                    'query' => 'Dining',
                    'images' => [
                        'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1592078615290-033ee584e267?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1577140917170-285929fb55b7?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1615066390971-03e4e1c36ddf?auto=format&fit=crop&q=80&w=800',
                    ],
                    'fallback_subs' => [
                        ['label' => 'Dining Tables', 'query' => 'Dining Table'],
                        ['label' => 'Dining Chairs', 'query' => 'Dining Chair'],
                        ['label' => 'Complete Dining Sets', 'query' => 'Dining'],
                        ['label' => 'Bar Stools & Benches', 'query' => 'Stool'],
                    ],
                ],
                [
                    'name' => 'Outdoor Living',
                    'room_key' => 'Outdoor',
                    'desc' => 'Powder-coated frames that handle sun, rain and company.',
                    'query' => 'Outdoor',
                    'images' => [
                        'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&q=80&w=800',
                        'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&q=80&w=800',
                    ],
                    'fallback_subs' => [
                        ['label' => 'Outdoor Chairs', 'query' => 'Outdoor Chair'],
                        ['label' => 'Patio & Balcony Sets', 'query' => 'Outdoor'],
                        ['label' => 'Garden Tables', 'query' => 'Garden'],
                        ['label' => 'Swing & Lounge Seating', 'query' => 'Lounge'],
                    ],
                ],
            ];
        @endphp

        <div id="spaces">
            @foreach ($roomShowcases as $idx => $space)
                @php
                    $roomModel = $roomModels->get($space['room_key']);
                    $roomSlug = $roomModel?->slug;
                    $exploreUrl = $roomSlug
                        ? route('store.catalog', ['category' => $roomSlug])
                        : route('store.catalog', ['q' => $space['query']]);
                    $shopUrl = $roomSlug
                        ? route('store.catalog', ['category' => $roomSlug, 'sort' => 'popular'])
                        : route('store.catalog', ['q' => $space['query'], 'sort' => 'popular']);

                    $subCards = [];
                    if ($roomModel && $roomModel->children->isNotEmpty()) {
                        foreach ($roomModel->children as $childIdx => $child) {
                            $subCards[] = [
                                'label' => $child->name,
                                'url' => route('store.catalog', ['category' => $child->slug]),
                                'image' => $space['images'][$childIdx % count($space['images'])],
                            ];
                        }
                    } else {
                        foreach ($space['fallback_subs'] as $fbIdx => $fb) {
                            $subCards[] = [
                                'label' => $fb['label'],
                                'url' => route('store.catalog', ['q' => $fb['query']]),
                                'image' => $space['images'][$fbIdx % count($space['images'])],
                            ];
                        }
                    }

                    $trackId = 'roomSubTrack_'.$idx;
                @endphp

                <section class="gw-wrap gw-room-shelf">
                    <div class="gw-bar align-items-end">
                        <div>
                            <h2 class="m-0">{{ $space['name'] }}</h2>
                            <p class="gw-reviews-note mt-1">{{ $space['desc'] }}</p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <a class="gw-btn gw-btn-sm gw-btn-outline" href="{{ $exploreUrl }}">Explore room</a>
                            <a class="gw-btn gw-btn-sm" href="{{ $shopUrl }}">Shop this space</a>
                            <div class="d-none d-sm-flex align-items-center gap-1 ms-1">
                                <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('{{ $trackId }}', 'prev')" aria-label="Previous {{ $space['name'] }} subcategories"><i class="fas fa-chevron-left"></i></button>
                                <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('{{ $trackId }}', 'next')" aria-label="Next {{ $space['name'] }} subcategories"><i class="fas fa-chevron-right"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="gw-row" id="{{ $trackId }}">
                        @foreach ($subCards as $sub)
                            <a class="gw-cat-card gw-look-card" href="{{ $sub['url'] }}">
                                <div class="gw-cat-media gw-look-media">
                                    <img src="{{ $sub['image'] }}" alt="{{ $sub['label'] }}" loading="lazy">
                                </div>
                                <span class="gw-bento-pill gw-bento-pill-top">{{ $space['name'] }}</span>
                                <b>{{ $sub['label'] }}</b>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <!-- Shop the look (Cards Left · Text Right) -->
        <section class="gw-split-shelf">
            <div class="gw-split-cards">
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
            </div>
            <div class="gw-split-tx">
                <h2>Shop the look</h2>
                <p>Curated room compositions pairing complementary finishes, metals and textures effortlessly.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.catalog') }}" class="gw-btn gw-btn-outline">Explore rooms</a>
                    <a href="{{ route('store.catalog', ['sort' => 'popular']) }}" class="gw-btn">Shop this space</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('shopTheLookTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('shopTheLookTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Gift Cards (Text Left · Cards Right) -->
        @php
            $giftCardOptions = [
                ['label' => '₹2,000 Starter Gift Card', 'badge' => 'Gift Card', 'image' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&q=80&w=800'],
                ['label' => '₹5,000 Housewarming Gift', 'badge' => 'Popular', 'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=800'],
                ['label' => '₹10,000 Wedding & Festive', 'badge' => 'Signature', 'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=800'],
                ['label' => '₹25,000 Luxury Studio Gift', 'badge' => 'Premium', 'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&q=80&w=800'],
            ];
        @endphp
        <section class="gw-split-shelf gw-split-reverse" id="gift-cards-shelf">
            <div class="gw-split-cards">
                <div class="gw-row" id="giftCardsTrack">
                    @foreach ($giftCardOptions as $gc)
                        <a class="gw-cat-card gw-look-card" href="{{ route('store.gift-cards') }}">
                            <div class="gw-cat-media gw-look-media">
                                <img src="{{ $gc['image'] }}" alt="{{ $gc['label'] }}" loading="lazy">
                            </div>
                            <span class="gw-bento-pill gw-bento-pill-top">{{ $gc['badge'] }}</span>
                            <b>{{ $gc['label'] }}</b>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="gw-split-tx">
                <h2>Gift Cards</h2>
                <p>Give the gift of great design — let loved ones choose timeless GODWIN metal furniture for their space.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.gift-cards') }}" class="gw-btn gw-btn-outline">Preview gift card</a>
                    <a href="{{ route('store.gift-cards') }}" class="gw-btn">Explore gift cards</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('giftCardsTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('giftCardsTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Business Furniture (Cards Left · Text Right) -->
        @php
            $businessFurnitureCards = [
                ['label' => 'Hotels & Hospitality', 'badge' => 'Commercial', 'url' => route('store.catalog', ['q' => 'Hospitality']), 'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&q=80&w=800'],
                ['label' => 'Restaurants & Cafés', 'badge' => 'Hospitality', 'url' => route('store.catalog', ['q' => 'Dining']), 'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=800'],
                ['label' => 'Corporate Offices', 'badge' => 'Workspace', 'url' => route('store.catalog', ['q' => 'Office']), 'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&q=80&w=800'],
                ['label' => 'Institutions & Lounges', 'badge' => 'Bulk Orders', 'url' => route('store.catalog', ['q' => 'Commercial']), 'image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&q=80&w=800'],
            ];
        @endphp
        <section class="gw-split-shelf" id="business-furniture-shelf">
            <div class="gw-split-cards">
                <div class="gw-row" id="businessFurnitureTrack">
                    @foreach ($businessFurnitureCards as $biz)
                        <a class="gw-cat-card gw-look-card" href="{{ $biz['url'] }}">
                            <div class="gw-cat-media gw-look-media">
                                <img src="{{ $biz['image'] }}" alt="{{ $biz['label'] }}" loading="lazy">
                            </div>
                            <span class="gw-bento-pill gw-bento-pill-top">{{ $biz['badge'] }}</span>
                            <b>{{ $biz['label'] }}</b>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="gw-split-tx">
                <h2>Business Furniture</h2>
                <p>Built for hotels, cafés, corporate offices and institutions — factory-direct bulk manufacturing with GST billing.</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('store.catalog', ['q' => 'Commercial']) }}" class="gw-btn gw-btn-outline">Explore commercial</a>
                    <a href="https://wa.me/917418759171?text=Hi%20GODWIN,%20I%20would%20like%20a%20quote%20for%20Business%20Furniture." target="_blank" rel="noopener" class="gw-btn">Request a quote</a>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-1">
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('businessFurnitureTrack', 'prev')" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="gw-arrow-btn" onclick="scrollCarouselTrack('businessFurnitureTrack', 'next')" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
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

        <!-- Customer Reviews (Tab Content with Image Left · Circular Photo Tabs Right) -->
        @php
            $customerReviews = [
                [
                    'name' => 'Ananya Reddy',
                    'role' => 'Homeowner · Vijayawada',
                    'product' => 'Arden 3-Seater Sofa',
                    'rating' => 5,
                    'quote' => 'The slim CRCA steel frame feels rock-solid yet looks effortlessly light in our living room. Delivery and installation were seamless from start to finish.',
                    'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=240',
                    'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=900',
                ],
                [
                    'name' => 'Rohan Deshmukh',
                    'role' => 'Architect · Nagpur',
                    'product' => 'METYUGA Lounge Recliner',
                    'rating' => 5,
                    'quote' => 'We specified GODWIN across a full residence project. The powder-coated finish and upholstery detailing rival imported studio brands at factory-direct pricing.',
                    'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=240',
                    'image' => asset('store/images/hero-metyuga.jpg'),
                ],
                [
                    'name' => 'Meera Krishnan',
                    'role' => 'Interior Stylist · Hyderabad',
                    'product' => '6-Seater Metal Dining Set',
                    'rating' => 5,
                    'quote' => 'Our clients loved how easy it was to customize the tabletop finish and velvet shade. Zero wobble, zero squeak, and a genuinely warm modern aesthetic.',
                    'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=240',
                    'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&q=80&w=900',
                ],
                [
                    'name' => 'Vikramaditya Rao',
                    'role' => 'Founder · Guntur',
                    'product' => 'Executive Office Suite',
                    'rating' => 5,
                    'quote' => 'Outfitted our entire 40-seat workspace with GODWIN desks and ergonomic chairs. Delivered on schedule with clean GST billing and prompt support.',
                    'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=240',
                    'image' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&q=80&w=900',
                ],
            ];
        @endphp
        <section class="gw-wrap gw-reviews-section" id="customer-reviews">
            <div class="gw-bar">
                <div>
                    <h2 class="m-0">Customer reviews</h2>
                    <p class="gw-reviews-note mt-1">Verified stories from homes, studios and commercial spaces furnished by GODWIN.</p>
                </div>
            </div>

            <div class="gw-rev-layout">
                <!-- Left: Active Review Content with Image -->
                <div class="gw-rev-stage">
                    @foreach ($customerReviews as $idx => $rev)
                        <div class="gw-rev-panel {{ $idx === 0 ? 'is-active' : '' }}" data-rev-panel="{{ $idx }}" role="tabpanel">
                            <div class="gw-rev-photo">
                                <img src="{{ $rev['image'] }}" alt="{{ $rev['product'] }} reviewed by {{ $rev['name'] }}" loading="lazy">
                            </div>
                            <div class="gw-rev-body">
                                <div class="gw-rev-stars" aria-label="{{ $rev['rating'] }} out of 5 stars">
                                    @for ($s = 0; $s < $rev['rating']; $s++)
                                        <span>★</span>
                                    @endfor
                                </div>
                                <blockquote class="gw-rev-quote">&ldquo;{{ $rev['quote'] }}&rdquo;</blockquote>
                                <div class="gw-rev-author">
                                    <strong>{{ $rev['name'] }}</strong>
                                    <span>{{ $rev['role'] }}</span>
                                </div>
                                <div class="gw-rev-product">
                                    <span class="gw-badge gw-badge-accent">{{ $rev['product'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Right: Circular Photo Tabs -->
                <div class="gw-rev-tabs" role="tablist" aria-label="Customer reviews">
                    @foreach ($customerReviews as $idx => $rev)
                        <button type="button"
                                class="gw-rev-tab {{ $idx === 0 ? 'is-active' : '' }}"
                                data-rev-tab="{{ $idx }}"
                                role="tab"
                                aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                onclick="gwSelectReviewTab({{ $idx }})">
                            <span class="gw-rev-avatar">
                                <img src="{{ $rev['avatar'] }}" alt="{{ $rev['name'] }}" loading="lazy">
                            </span>
                            <span class="gw-rev-tab-meta">
                                <strong>{{ $rev['name'] }}</strong>
                                <small>{{ $rev['role'] }}</small>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <script>
            function gwSelectReviewTab(index) {
                var section = document.getElementById('customer-reviews');
                if (!section) return;
                section.querySelectorAll('[data-rev-panel]').forEach(function (panel) {
                    panel.classList.toggle('is-active', Number(panel.getAttribute('data-rev-panel')) === index);
                });
                section.querySelectorAll('[data-rev-tab]').forEach(function (tab) {
                    var active = Number(tab.getAttribute('data-rev-tab')) === index;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                });
            }
        </script>

        <!-- Category Bento Grid (Admin Editable · 4-Column Asymmetric Showcase) -->
        @php
            $bento = $bentoTiles ?? \App\Models\HomepageBentoTile::ensureSlots();
            $b1 = $bento->get(1);
            $b2 = $bento->get(2);
            $b3 = $bento->get(3);
            $b4 = $bento->get(4);
            $b5 = $bento->get(5);
            $b6 = $bento->get(6);
            $b7 = $bento->get(7);
            $b8 = $bento->get(8);
            $bentoCircles = collect([$b1, $b3, $b6])->filter();
        @endphp
        <section class="gw-wrap gw-bento-section" id="category-bento">
            <div class="gw-bar">
                <div>
                    <h2 class="m-0">Explore by category</h2>
                    <p class="gw-reviews-note mt-1">Discover GODWIN furniture across every room and living space.</p>
                </div>
                <a href="{{ route('store.catalog') }}" class="gw-view-link">View all categories</a>
            </div>

            <div class="gw-bento-grid">
                <!-- Column 1: Landscape Tile + 3 Social Icon Tiles + Tall Tile -->
                <div class="gw-bento-col">
                    @if ($b1 && $b1->is_active)
                        <a href="{{ $b1->targetUrl() }}" class="gw-bento-tile gw-bento-sm">
                            <img src="{{ $b1->imageUrl() }}" alt="{{ $b1->title }}" loading="lazy">
                            <span class="gw-bento-corner-mark"><i class="fas fa-couch"></i></span>
                            <div class="gw-bento-ov">
                                @if ($b1->badge)
                                    <span class="gw-bento-pill">{{ $b1->badge }}</span>
                                @endif
                                <h3>{{ $b1->title }}</h3>
                            </div>
                        </a>
                    @endif

                    <div class="gw-bento-socials">
                        <a href="https://www.instagram.com/godwin_groups/" target="_blank" rel="noopener" class="gw-bento-soc" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.facebook.com/godwingroups/" target="_blank" rel="noopener" class="gw-bento-soc" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://in.linkedin.com/company/godwingroup" target="_blank" rel="noopener" class="gw-bento-soc" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>

                    @if ($b2 && $b2->is_active)
                        <a href="{{ $b2->targetUrl() }}" class="gw-bento-tile gw-bento-tall flex-grow-1">
                            <img src="{{ $b2->imageUrl() }}" alt="{{ $b2->title }}" loading="lazy">
                            @if ($b2->badge)
                                <span class="gw-bento-pill gw-bento-pill-top">{{ $b2->badge }}</span>
                            @endif
                            <div class="gw-bento-ov">
                                <h3>{{ $b2->title }}</h3>
                                @if ($b2->subtitle)
                                    <p>{{ $b2->subtitle }}</p>
                                @endif
                            </div>
                        </a>
                    @endif
                </div>

                <!-- Column 2: Tall Photo Tile + Dark Stat Category Card -->
                <div class="gw-bento-col">
                    @if ($b3 && $b3->is_active)
                        <a href="{{ $b3->targetUrl() }}" class="gw-bento-tile gw-bento-tall flex-grow-1">
                            <img src="{{ $b3->imageUrl() }}" alt="{{ $b3->title }}" loading="lazy">
                            @if ($b3->badge)
                                <span class="gw-bento-pill gw-bento-pill-top">{{ $b3->badge }}</span>
                            @endif
                            <div class="gw-bento-ov">
                                <h3>{{ $b3->title }}</h3>
                                @if ($b3->subtitle)
                                    <p>{{ $b3->subtitle }}</p>
                                @endif
                            </div>
                        </a>
                    @endif

                    @if ($b4 && $b4->is_active)
                        <a href="{{ $b4->targetUrl() }}" class="gw-bento-dark gw-bento-stat-card">
                            <div class="gw-bento-ring">{{ $b4->badge ?: '10 Yr' }}</div>
                            <div>
                                <h3>{{ $b4->title }}</h3>
                                @if ($b4->subtitle)
                                    <p>{{ $b4->subtitle }}</p>
                                @endif
                            </div>
                        </a>
                    @endif
                </div>

                <!-- Column 3: Landscape Photo Tile + Tall Photo Tile -->
                <div class="gw-bento-col">
                    @if ($b5 && $b5->is_active)
                        <a href="{{ $b5->targetUrl() }}" class="gw-bento-tile gw-bento-sm">
                            <img src="{{ $b5->imageUrl() }}" alt="{{ $b5->title }}" loading="lazy">
                            <span class="gw-bento-play-dot" aria-hidden="true"><i class="fas fa-arrow-up-right-from-square"></i></span>
                            <div class="gw-bento-ov">
                                @if ($b5->badge)
                                    <span class="gw-bento-pill">{{ $b5->badge }}</span>
                                @endif
                                <h3>{{ $b5->title }}</h3>
                            </div>
                        </a>
                    @endif

                    @if ($b6 && $b6->is_active)
                        <a href="{{ $b6->targetUrl() }}" class="gw-bento-tile gw-bento-tall flex-grow-1">
                            <img src="{{ $b6->imageUrl() }}" alt="{{ $b6->title }}" loading="lazy">
                            @if ($b6->badge)
                                <span class="gw-bento-pill gw-bento-pill-top">{{ $b6->badge }}</span>
                            @endif
                            <div class="gw-bento-ov">
                                <h3>{{ $b6->title }}</h3>
                                @if ($b6->subtitle)
                                    <p>{{ $b6->subtitle }}</p>
                                @endif
                            </div>
                        </a>
                    @endif
                </div>

                <!-- Column 4: Dark Feature Card with 3 Circular Category Previews + Landscape Photo Tile -->
                <div class="gw-bento-col">
                    @if ($b7 && $b7->is_active)
                        <a href="{{ $b7->targetUrl() }}" class="gw-bento-dark gw-bento-feature-card flex-grow-1">
                            <h3>{{ $b7->title }}</h3>
                            <div class="gw-bento-circles">
                                @foreach ($bentoCircles as $circleTile)
                                    <span class="gw-bento-circle">
                                        <img src="{{ $circleTile->imageUrl() }}" alt="{{ $circleTile->title }}" loading="lazy">
                                    </span>
                                @endforeach
                            </div>
                            <span class="gw-bento-link">{{ $b7->cta_label ?: 'Explore All Categories' }}</span>
                        </a>
                    @endif

                    @if ($b8 && $b8->is_active)
                        <a href="{{ $b8->targetUrl() }}" class="gw-bento-tile gw-bento-sm">
                            <img src="{{ $b8->imageUrl() }}" alt="{{ $b8->title }}" loading="lazy">
                            <div class="gw-bento-ov">
                                @if ($b8->badge)
                                    <span class="gw-bento-pill">{{ $b8->badge }}</span>
                                @endif
                                <h3>{{ $b8->title }}</h3>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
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
                <a class="gw-btn" href="{{ route('store.gift-cards') }}">Explore gift cards</a>
            </div>
        </section>
    </main>

    @include('store.partials.footer')

    <!-- Instagram Reel Player Popup -->
    <div class="gw-reel-modal" id="gwReelModal" role="dialog" aria-modal="true" aria-label="Instagram Reel Player" aria-hidden="true">
        <div class="gw-reel-modal-box">
            <button type="button" class="gw-reel-modal-close" id="gwReelModalClose" aria-label="Close reel">&times;</button>
            <div class="gw-reel-stage" id="gwReelStage"></div>
            <div class="gw-reel-modal-foot">
                <span class="gw-reel-modal-cap" id="gwReelModalCap"></span>
                <a href="https://www.instagram.com/{{ $igHandle ?? 'godwin_groups' }}/reels/" id="gwReelModalLink" target="_blank" rel="noopener" class="gw-btn gw-btn-sm gw-btn-gold">
                    <i class="fab fa-instagram"></i> Open on Instagram
                </a>
            </div>
        </div>
    </div>

    <script>
        function gwOpenReelModal(btn) {
            var modal = document.getElementById('gwReelModal');
            var stage = document.getElementById('gwReelStage');
            var capEl = document.getElementById('gwReelModalCap');
            var linkEl = document.getElementById('gwReelModalLink');
            if (!modal || !stage || !btn) return;

            var videoUrl = btn.getAttribute('data-reel-video') || '';
            var embedUrl = btn.getAttribute('data-reel-embed') || '';
            var permalink = btn.getAttribute('data-reel-permalink') || 'https://www.instagram.com/godwin_groups/reels/';
            var thumb = btn.getAttribute('data-reel-thumb') || '';
            var caption = btn.getAttribute('data-reel-caption') || '';

            stage.innerHTML = '';

            if (videoUrl) {
                var video = document.createElement('video');
                video.src = videoUrl;
                video.poster = thumb;
                video.controls = true;
                video.autoplay = true;
                video.playsInline = true;
                video.loop = true;
                video.className = 'gw-reel-video';
                stage.appendChild(video);
            } else if (embedUrl) {
                var iframe = document.createElement('iframe');
                iframe.src = embedUrl;
                iframe.className = 'gw-reel-iframe';
                iframe.setAttribute('frameborder', '0');
                iframe.setAttribute('scrolling', 'no');
                iframe.setAttribute('allowtransparency', 'true');
                iframe.setAttribute('allowfullscreen', 'true');
                iframe.setAttribute('allow', 'autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share');
                stage.appendChild(iframe);
            } else {
                var fallback = document.createElement('div');
                fallback.className = 'gw-reel-fallback';
                fallback.style.backgroundImage = 'url("' + thumb.replace(/"/g, '\\"') + '")';
                fallback.innerHTML = '<div class="gw-reel-fallback-in">'
                    + '<i class="fab fa-instagram fa-2x mb-2"></i>'
                    + '<p class="mb-3">' + godwinEscapeHtml(caption) + '</p>'
                    + '<a href="' + godwinEscapeHtml(permalink) + '" target="_blank" rel="noopener" class="gw-btn gw-btn-gold">Watch Reel on Instagram</a>'
                    + '</div>';
                stage.appendChild(fallback);
            }

            if (capEl) capEl.textContent = caption;
            if (linkEl) linkEl.href = permalink;

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function gwCloseReelModal() {
            var modal = document.getElementById('gwReelModal');
            var stage = document.getElementById('gwReelStage');
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            if (stage) stage.innerHTML = '';
            document.body.style.overflow = '';
        }

        (function () {
            var modal = document.getElementById('gwReelModal');
            var closeBtn = document.getElementById('gwReelModalClose');
            if (closeBtn) closeBtn.addEventListener('click', gwCloseReelModal);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) gwCloseReelModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                    gwCloseReelModal();
                }
            });
        })();
    </script>

    <!-- Page-Load Editorial Popup -->
    <div class="gw-pop-backdrop" id="gwHomePopup" role="dialog" aria-modal="true" aria-labelledby="gwHomePopupTitle" aria-hidden="true">
        <div class="gw-pop-box">
            <button type="button" class="gw-pop-close" id="gwHomePopupClose" aria-label="Close popup">&times;</button>
            <div class="gw-pop-media">
                <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&q=80&w=1000" alt="Give the gift of great design">
            </div>
            <div class="gw-pop-body">
                <h2 id="gwHomePopupTitle">Give the gift of great design.</h2>
                <p>Make every space special with a GODWIN Gift Card.</p>
                <div class="gw-pop-actions">
                    <a class="gw-btn" href="{{ route('store.gift-cards') }}">Explore gift cards</a>
                    <a class="gw-btn gw-btn-outline" href="{{ route('store.gift-cards') }}">Buy gift card</a>
                    <a class="gw-btn gw-btn-outline" href="{{ route('store.catalog', ['sort' => 'popular']) }}">Shop collections</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var popup = document.getElementById('gwHomePopup');
            var closeBtn = document.getElementById('gwHomePopupClose');
            if (!popup) return;

            function openPopup() {
                popup.classList.add('is-open');
                popup.setAttribute('aria-hidden', 'false');
            }

            function closePopup() {
                popup.classList.remove('is-open');
                popup.setAttribute('aria-hidden', 'true');
            }

            window.addEventListener('load', function () {
                setTimeout(openPopup, 350);
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', closePopup);
            }

            popup.addEventListener('click', function (e) {
                if (e.target === popup) {
                    closePopup();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && popup.classList.contains('is-open')) {
                    closePopup();
                }
            });
        })();
    </script>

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

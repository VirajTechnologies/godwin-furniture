{{-- Unified GODWIN Announcement Bar + 2-Row Sticky Header --}}
<div class="gw-ann" id="gwAnnBar">Explore our latest collections</div>

<nav class="gw-nav gw-nav-two-row" id="gwNav">
    {{-- Upper Row: Logo Left · Rounded Search + Icon Utilities Right --}}
    <div class="gw-nav-top">
        <div class="gw-nav-top-left">
            <button class="gw-fb"
                    id="gwMenuToggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="gwMenuBar"
                    aria-label="Toggle navigation menu">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>

            <a class="gw-logo d-inline-flex align-items-center" href="{{ route('store.home') }}">
                <img src="{{ asset('store/images/logo.png') }}" alt="GODWIN" class="gw-logo-img">
            </a>
        </div>

        <div class="gw-nav-top-right">
            <form action="{{ route('store.catalog') }}" method="GET" class="gw-search-form gw-search-pill m-0">
                <i class="fas fa-search gw-search-ico" aria-hidden="true"></i>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Search products, collections, SKU..."
                       aria-label="Search">
            </form>

            <div class="gw-tools gw-tools-iconic">
                @auth
                    <a href="{{ route('store.account') }}" class="gw-tool-item">
                        <i class="far fa-user"></i>
                        <span>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 12) }}</span>
                    </a>
                    <form method="POST" action="{{ route('store.logout') }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="gw-tool-btn">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('store.login') }}" class="gw-tool-item">
                        <i class="far fa-user"></i>
                        <span>Account</span>
                    </a>
                @endauth

                <a href="{{ route('store.catalog') }}" class="gw-tool-item" title="Favorites">
                    <i class="far fa-heart"></i>
                    <span>Favorites</span>
                </a>

                <a href="{{ route('store.cart') }}" class="gw-tool-item gw-tool-cart" title="Cart">
                    <span class="gw-cart-ico">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="gw-cart-badge">{{ $cartCount ?? 0 }}</span>
                    </span>
                    <span>Cart</span>
                </a>

                <button type="button"
                        id="gwThemeToggle"
                        class="gw-theme-toggle"
                        title="Switch to Dark Mode"
                        aria-label="Toggle dark mode">
                    <i class="far fa-moon" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Lower Row: Full-Width Category & Page Navigation --}}
    <div class="gw-nav-bottom">
        <div class="gw-menu" id="gwMenuBar">
            <div class="gw-menu-item">
                <a href="{{ route('store.home') }}" class="{{ request()->routeIs('store.home') ? 'is-active' : '' }}">HOME</a>
            </div>

            @forelse ($storeMenu ?? [] as $room)
                @php
                    $groups = $room->children->groupBy(fn ($child) => $child->menu_group ?: 'Shop');
                    $groupCount = max(1, $groups->count());
                    $hasCustomGroups = $groupCount > 1 || ($groups->keys()->first() && $groups->keys()->first() !== 'Shop');
                    $roomActive = request('category') === $room->slug
                        || $room->children->contains(fn ($child) => $child->slug === request('category'));
                    $menuId = 'store-mega-'.$room->id;
                @endphp
                <div class="gw-menu-item">
                    <div class="gw-menu-trigger">
                        <a href="{{ route('store.catalog', ['category' => $room->slug]) }}" class="{{ $roomActive ? 'is-active' : '' }}">
                            {{ strcasecmp($room->name, 'Dining Room') === 0 ? 'Dining' : $room->name }}
                        </a>
                        <button type="button"
                                class="gw-caret-btn"
                                id="{{ $menuId }}-toggle"
                                aria-expanded="false"
                                aria-controls="{{ $menuId }}"
                                aria-label="Open {{ $room->name }} menu"
                                onclick="var item=this.closest('.gw-menu-item');var open=item.classList.toggle('dd-open');this.setAttribute('aria-expanded',open?'true':'false')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>

                    @if ($room->children->isNotEmpty())
                        <div class="gw-dd" id="{{ $menuId }}" aria-labelledby="{{ $menuId }}-toggle">
                            @foreach ($groups as $groupName => $children)
                                @if ($hasCustomGroups)
                                    <div class="gw-dd-group">{{ $groupName }}</div>
                                @endif
                                @foreach ($children as $child)
                                    <a href="{{ route('store.catalog', ['category' => $child->slug]) }}"
                                       class="{{ request('category') === $child->slug ? 'is-active' : '' }}">
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                @php
                    $defaultMenus = [
                        ['LIVING ROOM', route('store.catalog', ['q' => 'Sofa']), [
                            ['Sofas', route('store.catalog', ['q' => 'Sofa'])],
                            ['Lounge & Accent Chairs', route('store.catalog', ['q' => 'Chair'])],
                            ['Coffee & Center Tables', route('store.catalog', ['q' => 'Table'])],
                        ]],
                        ['BEDROOM', route('store.catalog', ['q' => 'Bed']), [
                            ['Beds', route('store.catalog', ['q' => 'Bed'])],
                            ['Metal Bed Frames', route('store.catalog', ['q' => 'Bed'])],
                        ]],
                        ['DINING', route('store.catalog', ['q' => 'Dining']), [
                            ['Dining Tables', route('store.catalog', ['q' => 'Dining Table'])],
                            ['Dining Chairs', route('store.catalog', ['q' => 'Dining Chair'])],
                            ['Dining Sets', route('store.catalog', ['q' => 'Dining'])],
                        ]],
                        ['OFFICE', route('store.catalog', ['q' => 'Office']), [
                            ['Office Chairs', route('store.catalog', ['q' => 'Office Chair'])],
                            ['Workstations', route('store.catalog', ['q' => 'Workstation'])],
                            ['Conference Tables', route('store.catalog', ['q' => 'Conference Table'])],
                        ]],
                        ['OUTDOOR', route('store.catalog', ['q' => 'Outdoor']), [
                            ['Outdoor Chairs', route('store.catalog', ['q' => 'Outdoor Chair'])],
                            ['Garden Furniture', route('store.catalog', ['q' => 'Outdoor'])],
                        ]],
                    ];
                @endphp
                @foreach ($defaultMenus as [$label, $href, $subs])
                    <div class="gw-menu-item">
                        <div class="gw-menu-trigger">
                            <a href="{{ $href }}">{{ $label }}</a>
                            <button type="button"
                                    class="gw-caret-btn"
                                    aria-expanded="false"
                                    aria-label="Open {{ $label }} menu"
                                    onclick="var item=this.closest('.gw-menu-item');var open=item.classList.toggle('dd-open');this.setAttribute('aria-expanded',open?'true':'false')">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                        <div class="gw-dd">
                            @foreach ($subs as [$subLabel, $subHref])
                                <a href="{{ $subHref }}">{{ $subLabel }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endforelse

            <div class="gw-menu-item">
                <div class="gw-menu-trigger">
                    <a href="{{ route('store.catalog', ['q' => 'Commercial']) }}">COMMERCIAL SPACES</a>
                    <button type="button"
                            class="gw-caret-btn"
                            aria-expanded="false"
                            aria-label="Open Commercial Spaces menu"
                            onclick="var item=this.closest('.gw-menu-item');var open=item.classList.toggle('dd-open');this.setAttribute('aria-expanded',open?'true':'false')">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="gw-dd">
                    <a href="{{ route('store.catalog', ['q' => 'Hospitality']) }}">Hospitality</a>
                    <a href="{{ route('store.catalog', ['q' => 'Dining']) }}">Restaurants &amp; Cafés</a>
                    <a href="{{ route('store.catalog', ['q' => 'Office']) }}">Offices</a>
                    <a href="https://wa.me/917418759171?text=GODWIN%20Bulk%20Order%20Enquiry" target="_blank" rel="noopener">Bulk Orders</a>
                </div>
            </div>

            <div class="gw-menu-item">
                <a href="{{ route('store.furniture-on-rent') }}" class="{{ request()->routeIs('store.furniture-on-rent') ? 'is-active' : '' }}">FURNITURE ON RENT</a>
            </div>

            <div class="gw-menu-item">
                <a href="{{ route('store.sell-back') }}" class="{{ request()->routeIs('store.sell-back') ? 'is-active' : '' }} gw-menu-accent">SELL BACK</a>
            </div>

            <div class="gw-menu-item">
                <a href="{{ route('store.faq') }}" class="{{ request()->routeIs('store.faq') ? 'is-active' : '' }}">FAQ</a>
            </div>
        </div>
    </div>
</nav>

<script>
    (function () {
        if (!window.__gwAnnInit) {
            window.__gwAnnInit = true;
            var annList = [
                'Discover the new era of metal furniture',
                'Premium designs. Precision manufacturing',
                'Explore our latest collections'
            ];
            var ai = 2;
            setInterval(function () {
                var el = document.getElementById('gwAnnBar');
                if (!el) return;
                ai = (ai + 1) % annList.length;
                el.textContent = annList[ai];
            }, 4000);
        }

        if (!window.__gwMobileNavInit) {
            window.__gwMobileNavInit = true;
            var toggle = document.getElementById('gwMenuToggle');
            var menu = document.getElementById('gwMenuBar');
            var nav = document.getElementById('gwNav');
            if (toggle && menu) {
                var setMenuOpen = function (isOpen) {
                    menu.classList.toggle('open', isOpen);
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    var icon = toggle.querySelector('i');
                    if (icon) {
                        icon.className = isOpen ? 'fas fa-times' : 'fas fa-bars';
                    }
                };

                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    setMenuOpen(!menu.classList.contains('open'));
                });

                document.addEventListener('click', function (e) {
                    if (menu.classList.contains('open') && nav && !nav.contains(e.target)) {
                        setMenuOpen(false);
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && menu.classList.contains('open')) {
                        setMenuOpen(false);
                    }
                });
            }
        }

        if (!window.__gwThemeToggleInit) {
            window.__gwThemeToggleInit = true;
            var themeBtn = document.getElementById('gwThemeToggle');
            var syncThemeBtn = function (mode) {
                if (!themeBtn) return;
                var isDark = mode === 'dark';
                themeBtn.title = isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode';
                themeBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                var ic = themeBtn.querySelector('i');
                if (ic) {
                    ic.className = isDark ? 'fas fa-sun' : 'far fa-moon';
                }
            };

            var initialMode = document.documentElement.getAttribute('data-gw-theme') === 'dark' ? 'dark' : 'light';
            syncThemeBtn(initialMode);

            if (themeBtn) {
                themeBtn.addEventListener('click', function () {
                    var current = document.documentElement.getAttribute('data-gw-theme') === 'dark' ? 'dark' : 'light';
                    var next = current === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-gw-theme', next);
                    try { localStorage.setItem('gw_store_theme', next); } catch (e) {}
                    syncThemeBtn(next);
                });
            }
        }
    })();
</script>

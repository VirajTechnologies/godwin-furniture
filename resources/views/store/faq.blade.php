@extends('layouts.store')

@section('title', 'Frequently Asked Questions')
@section('body_class', 'gw-theme-body')

@section('content')
    @include('store.partials.header')

    @php
        $faqs = [
            [
                'q' => 'What materials does GODWIN use in its furniture?',
                'a' => 'GODWIN furniture is engineered using heavy-gauge CRCA steel frames with 7-tank anti-rust phosphating and oven-baked powder coating, paired with curated velvet, bouclé, linen-blend upholstery, solid wood, and tempered glass.',
            ],
            [
                'q' => 'Do you offer custom sizes, colours, or upholstery?',
                'a' => 'Yes. Because we manufacture in-house, we offer custom dimensions, metal finishes, and fabric or leatherette upholstery for both residential and commercial projects. Use "Request customization" on any product page or message us on WhatsApp.',
            ],
            [
                'q' => 'How long does delivery and installation take?',
                'a' => 'In-stock items are typically dispatched within 5–7 business days. Made-to-order and custom pieces take 12–18 business days. Our trained team handles delivery and in-room installation.',
            ],
            [
                'q' => 'What warranty is included with GODWIN metal furniture?',
                'a' => 'Our metal structural frames carry a 10-year structural warranty against manufacturing defects. Upholstery, hardware, and finishes are covered as per product-specific warranty terms shared on your invoice.',
            ],
            [
                'q' => 'How does the GODWIN Sell Back & Upgrade program work?',
                'a' => 'Submit your existing GODWIN furniture details, bill copy, branch, and date of purchase on our Sell Back page. Our showroom team will evaluate the piece and provide a buyback credit towards your new GODWIN furniture.',
            ],
            [
                'q' => 'Can I rent furniture for my home, office, or event?',
                'a' => 'Yes. Visit the Furniture on Rent page to explore flexible daily, weekly, and monthly rental plans for residential, corporate, event, and commercial spaces.',
            ],
            [
                'q' => 'Do you accept bulk or commercial hospitality orders?',
                'a' => 'Yes. We supply hotels, cafés, restaurants, corporate offices, and institutions directly from our factory with GST business billing and dedicated project execution.',
            ],
            [
                'q' => 'What payment methods are accepted?',
                'a' => 'You can place orders online with Cash on Delivery, or complete payment via UPI, bank transfer, or card at any GODWIN showroom.',
            ],
        ];
    @endphp

    <section class="gw-wrap gw-catalog-wrap" style="max-width: 980px;">
        <nav aria-label="breadcrumb" class="gw-cat-crumbs">
            <a href="{{ route('store.home') }}">Home</a>
            <span>/</span>
            <span>FAQ</span>
        </nav>

        <h1 class="gw-cat-heading mb-2">Frequently Asked Questions</h1>
        <p class="gw-cat-count mb-4" style="max-width: 64ch;">
            Answers about GODWIN metal furniture, customization, delivery, warranty, rentals, and Sell Back.
        </p>

        <div class="gw-panel">
            @foreach ($faqs as $faq)
                <details class="gw-filter-group" @if ($loop->first) open @endif>
                    <summary style="font-size: 1.02rem; padding: 0.35rem 0;">{{ $faq['q'] }}</summary>
                    <p class="mb-0 mt-2" style="color: var(--mut); font-weight: 300; line-height: 1.65;">
                        {{ $faq['a'] }}
                    </p>
                </details>
            @endforeach
        </div>

        <div class="mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <p class="m-0 small" style="color: var(--mut);">Still have a question? Our showroom team is happy to help.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="https://wa.me/917418759171?text=Hi%20GODWIN,%20I%20have%20a%20question%20about%20your%20furniture." target="_blank" rel="noopener" class="gw-btn">Chat on WhatsApp</a>
                <a href="{{ route('store.catalog') }}" class="gw-btn gw-btn-outline">Browse Catalog</a>
            </div>
        </div>
    </section>

    @include('store.partials.footer')
    @include('store.partials.whatsapp')
@endsection

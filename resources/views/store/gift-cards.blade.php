@extends('layouts.store')

@section('title', 'Gift Cards')
@section('body_class', 'gw-theme-body')

@section('content')
    @include('store.partials.header')

    <section class="gw-wrap gw-catalog-wrap" style="max-width: 1080px;">
        <nav aria-label="breadcrumb" class="gw-cat-crumbs">
            <a href="{{ route('store.home') }}">Home</a>
            <span>/</span>
            <span>Gift Cards</span>
        </nav>

        <h1 class="gw-cat-heading mb-2">Give the gift of great design.</h1>
        <p class="gw-cat-count mb-4" style="color: var(--ink);">Make every space special with a GODWIN Gift Card.</p>

        <form id="gwGiftCardForm" class="mb-4" style="max-width: 820px;">
            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <label for="gcAmount" class="gw-label" style="text-transform: none; letter-spacing: 0; font-size: 0.94rem; font-weight: 400;">Amount</label>
                    <select id="gcAmount" name="amount" class="gw-select">
                        <option value="2000">₹2,000</option>
                        <option value="5000">₹5,000</option>
                        <option value="10000">₹10,000</option>
                        <option value="25000">₹25,000</option>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="gcRecipientName" class="gw-label" style="text-transform: none; letter-spacing: 0; font-size: 0.94rem; font-weight: 400;">Recipient name</label>
                    <input type="text" id="gcRecipientName" name="recipient_name" class="gw-input" required placeholder="Enter recipient name">
                </div>

                <div class="col-12 col-md-6">
                    <label for="gcRecipientEmail" class="gw-label" style="text-transform: none; letter-spacing: 0; font-size: 0.94rem; font-weight: 400;">Recipient email</label>
                    <input type="email" id="gcRecipientEmail" name="recipient_email" class="gw-input" required placeholder="recipient@example.com">
                </div>

                <div class="col-12 col-md-6">
                    <label for="gcMessage" class="gw-label" style="text-transform: none; letter-spacing: 0; font-size: 0.94rem; font-weight: 400;">Message</label>
                    <input type="text" id="gcMessage" name="message" class="gw-input" placeholder="Add a personal note (optional)">
                </div>

                <div class="col-12 pt-1">
                    <button type="submit" class="gw-btn">Preview gift card</button>
                </div>
            </div>
        </form>

        <p class="small mb-4" style="color: var(--mut);">
            Voucher codes and redemption rules need a backend. None are issued in this preview.
        </p>

        {{-- Live Editorial Gift Card Preview --}}
        <div id="gwGiftPreviewWrap" class="d-none mt-4" style="max-width: 560px;">
            <div style="background: var(--ink); color: var(--bg); padding: 2rem 2.25rem; border: 1px solid var(--acc); position: relative;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <span style="font-family: 'Cormorant Garamond', Georgia, serif; letter-spacing: 0.2em; font-size: 1.35rem; font-weight: 600;">GODWIN</span>
                    <span style="font-size: 0.78rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--acc);">Gift Card</span>
                </div>
                <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.4rem; font-weight: 500; line-height: 1.1; margin-bottom: 1rem;" id="gcPreviewAmount">₹2,000</div>
                <div class="small mb-1" style="opacity: 0.85;">For: <strong id="gcPreviewName" style="color: #ffffff;"></strong></div>
                <div class="small mb-3" style="opacity: 0.7;" id="gcPreviewEmail"></div>
                <div class="small fst-italic pt-3" style="border-top: 1px solid rgba(255,255,255,0.16); opacity: 0.9;" id="gcPreviewMessage"></div>
            </div>
        </div>
    </section>

    @include('store.partials.footer')
    @include('store.partials.whatsapp')
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('gwGiftCardForm');
        var wrap = document.getElementById('gwGiftPreviewWrap');
        if (!form || !wrap) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var amount = Number(document.getElementById('gcAmount').value || 2000);
            var name = document.getElementById('gcRecipientName').value.trim();
            var email = document.getElementById('gcRecipientEmail').value.trim();
            var msg = document.getElementById('gcMessage').value.trim();

            document.getElementById('gcPreviewAmount').textContent = '₹' + amount.toLocaleString('en-IN');
            document.getElementById('gcPreviewName').textContent = name || 'Valued Guest';
            document.getElementById('gcPreviewEmail').textContent = email;
            var msgEl = document.getElementById('gcPreviewMessage');
            msgEl.textContent = msg !== '' ? '“' + msg + '”' : 'Wishing you timeless design for your space.';

            wrap.classList.remove('d-none');
            wrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    })();
</script>
@endpush

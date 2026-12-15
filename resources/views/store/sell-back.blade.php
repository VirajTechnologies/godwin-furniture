@extends('layouts.store')

@section('title', 'Sell Back & Exchange')
@section('body_class', 'gw-theme-body')

@section('content')
    @include('store.partials.header')

    @php
        $authUser = auth()->user();
    @endphp

    <section class="gw-wrap gw-catalog-wrap" style="max-width: 1080px;">
        <nav aria-label="breadcrumb" class="gw-cat-crumbs">
            <a href="{{ route('store.home') }}">Home</a>
            <span>/</span>
            <span>Sell Back</span>
        </nav>

        <h1 class="gw-cat-heading mb-2">Sell Back &amp; Upgrade</h1>
        <p class="gw-cat-count mb-4" style="max-width: 66ch;">
            Trade in your existing GODWIN furniture and upgrade to a new collection. Share your purchase details below and our showroom team will arrange an inspection and buyback quote.
        </p>

        @if (session('success'))
            <div class="gw-alert gw-alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="gw-alert gw-alert-danger mb-4">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="gw-panel">
            <h2 class="gw-panel-title">
                <span><i class="fas fa-exchange-alt me-2"></i>Sell Back Request Form</span>
            </h2>

            <form method="POST" action="{{ route('store.sell-back.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <label for="sb_name" class="gw-label required">Name</label>
                        <input type="text"
                               id="sb_name"
                               name="name"
                               value="{{ old('name', $authUser?->name) }}"
                               class="gw-input @error('name') is-invalid @enderror"
                               maxlength="150"
                               required
                               placeholder="Your full name">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="sb_phone" class="gw-label required">Phone Number</label>
                        <input type="tel"
                               id="sb_phone"
                               name="phone"
                               value="{{ old('phone', $authUser?->customer?->phone ?? '') }}"
                               class="gw-input @error('phone') is-invalid @enderror"
                               maxlength="30"
                               required
                               placeholder="+91 98765 43210">
                    </div>

                    <div class="col-12">
                        <label for="sb_address" class="gw-label required">Address</label>
                        <textarea id="sb_address"
                                  name="address"
                                  rows="2"
                                  class="gw-textarea @error('address') is-invalid @enderror"
                                  maxlength="2000"
                                  required
                                  placeholder="House / Flat no., Street, City, Pincode">{{ old('address') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label for="sb_product_info" class="gw-label required">Product Info</label>
                        <textarea id="sb_product_info"
                                  name="product_info"
                                  rows="3"
                                  class="gw-textarea @error('product_info') is-invalid @enderror"
                                  maxlength="2000"
                                  required
                                  placeholder="Product name, model / SKU, colour, condition, and any details">{{ old('product_info') }}</textarea>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="sb_bill_number" class="gw-label">Bill / Invoice Number</label>
                        <input type="text"
                               id="sb_bill_number"
                               name="bill_number"
                               value="{{ old('bill_number') }}"
                               class="gw-input @error('bill_number') is-invalid @enderror"
                               maxlength="100"
                               placeholder="e.g. INV-2024-0142">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="sb_bill_file" class="gw-label">Upload Bill Copy <span class="text-lowercase fw-normal" style="color: var(--mut);">(JPG, PNG, PDF · max 5 MB)</span></label>
                        <input type="file"
                               id="sb_bill_file"
                               name="bill_file"
                               accept=".jpg,.jpeg,.png,.webp,.pdf"
                               class="gw-input @error('bill_file') is-invalid @enderror">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="sb_branch" class="gw-label required">Branch</label>
                        <select id="sb_branch" name="branch" class="gw-select @error('branch') is-invalid @enderror" required>
                            <option value="">Select purchase branch</option>
                            @foreach ($branches as $branchName)
                                <option value="{{ $branchName }}" @selected(old('branch') === $branchName)>{{ $branchName }}</option>
                            @endforeach
                            <option value="Online Store" @selected(old('branch') === 'Online Store')>Online Store</option>
                            <option value="Other" @selected(old('branch') === 'Other')>Other</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="sb_purchase_date" class="gw-label required">Date of Purchase</label>
                        <input type="date"
                               id="sb_purchase_date"
                               name="purchase_date"
                               value="{{ old('purchase_date') }}"
                               max="{{ now()->toDateString() }}"
                               class="gw-input @error('purchase_date') is-invalid @enderror"
                               required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="sb_new_product" class="gw-label">Choice of New Product</label>
                        <input type="text"
                               id="sb_new_product"
                               name="new_product_choice"
                               list="sbProductSuggestions"
                               value="{{ old('new_product_choice') }}"
                               class="gw-input @error('new_product_choice') is-invalid @enderror"
                               maxlength="255"
                               placeholder="Select or type the new furniture you want">
                        <datalist id="sbProductSuggestions">
                            @foreach ($products as $productName)
                                <option value="{{ $productName }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="sb_notes" class="gw-label">Additional Notes <span class="text-lowercase fw-normal" style="color: var(--mut);">(optional)</span></label>
                        <input type="text"
                               id="sb_notes"
                               name="notes"
                               value="{{ old('notes') }}"
                               class="gw-input @error('notes') is-invalid @enderror"
                               maxlength="2000"
                               placeholder="Preferred pickup date, timing, or exchange questions">
                    </div>

                    <div class="col-12 pt-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="gw-btn">Submit Sell Back Request</button>
                        <a href="{{ route('store.catalog') }}" class="gw-btn gw-btn-outline">Browse New Products</a>
                    </div>
                </div>
            </form>
        </div>
    </section>

    @include('store.partials.footer')
    @include('store.partials.whatsapp')
@endsection

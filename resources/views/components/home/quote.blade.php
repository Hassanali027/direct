{{--
    Home page quote form (new design).
    Posts to the same /submit-quote route with the same field names as
    components/customquote, so the backend, emails and the footer's AJAX
    handler work unchanged.

    Used by the home, category and Request a Quote pages. Optional values:
      $quoteSource   page name shown in the admin email
      $quoteProduct  product already chosen in the picker
      $quoteSearched search text that had no match; shows a note above the form
--}}
<section class="hv-quote" id="get-quote">
    <div class="hv-wrap hv-quote__grid">
        <div class="hv-quote__info">
            <p class="hv-eyebrow">Get Started Today</p>
            <h2 class="hv-h2">Let's Make Your Next Packaging Project Happen</h2>
            <p class="hv-quote__text">Have your box dimensions ready, or still deciding which material to use? Share your requirements with our packaging experts. We will help you compare suitable options and prepare a quotation based on your product, quantity and budget.</p>

            <p class="hv-quote__text"><strong>Delivery estimates</strong><br>{{ \App\Support\DeliveryTimes::SUMMARY }}</p>

            <div class="hv-quote__middle">
                <ul class="hv-quote__perks">
                    <li>
                        <span class="hv-quote__icon"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M3 7.5 12 3l9 4.5v1.2H3zM3 10h8v11H5a2 2 0 0 1-2-2zm10 0h8v9a2 2 0 0 1-2 2h-6z"/></svg></span>
                        Free Graphic Design Support
                    </li>
                    <li>
                        <span class="hv-quote__icon"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M2 6a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v2h3.4a1 1 0 0 1 .8.4l2.6 3.4a1 1 0 0 1 .2.6V17a1 1 0 0 1-1 1h-1.2a2.8 2.8 0 0 1-5.6 0H9.8a2.8 2.8 0 0 1-5.6 0H3a1 1 0 0 1-1-1zm4.2 12a.8.8 0 1 0 1.6 0 .8.8 0 0 0-1.6 0zm10 0a.8.8 0 1 0 1.6 0 .8.8 0 0 0-1.6 0zM15 10v2.5h4.6L17.7 10z"/></svg></span>
                        Free Delivery
                    </li>
                    <li>
                        <span class="hv-quote__icon"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5zm0 2.2V19.8c-3.4-1.2-6-4.9-6-8.8V6.4z"/></svg></span>
                        No Extra Die-Cutting Charges
                    </li>
                </ul>

                <div class="hv-quote__visual">
                    <img src="{{ \App\Helpers\ImageAssets::url('uploads/quote-boxes.webp') }}" alt="Custom printed gift boxes with ribbon" width="470" height="361" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/quote-boxes.webp'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
                </div>
            </div>

            <div class="hv-quote__trust">
                <span class="hv-quote__check"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="m8 12.5 2.6 2.5L16 9.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <div>
                    <p class="hv-quote__trust-title">10 Years of Manufacturing Experience</p>
                    <p class="hv-quote__trust-text">Our packaging experts are available 24/7 to help with dimensions, materials, printing and artwork.</p>
                </div>
            </div>
        </div>

        <div class="hv-quote__card">
            @if (!empty($quoteSearched))
                <p class="hv-quote__note">We don't currently list <strong>"{{ $quoteSearched }}"</strong> on our website, but we can manufacture it to your requirements. Submit your specifications below to request a custom quote.</p>
            @endif
            <form action="{{ url('/submit-quote') }}" method="POST" enctype="multipart/form-data" class="hv-quote__form">
                @csrf
                <input type="hidden" name="source" value="{{ $quoteSource ?? (request()->path() === '/' ? 'Homepage' : 'Category Page') }}">

                <div class="hv-form-row hv-form-row--2">
                    <label class="hv-field">
                        <span>Full Name *</span>
                        <input type="text" name="name" placeholder="John Doe" autocomplete="name" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/^\s+/, '').replace(/\s{2,}/g, ' ')" required>
                    </label>
                    <label class="hv-field">
                        <span>Email Address *</span>
                        <input type="email" name="email" placeholder="john@example.com" autocomplete="email" oninput="this.value = this.value.replace(/\s/g, '')" required>
                    </label>
                </div>

                <div class="hv-form-row hv-form-row--3">
                    <label class="hv-field">
                        <span>Phone Number *</span>
                        <input type="tel" name="phone" placeholder="+1 555 000 0000" autocomplete="tel" oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '').replace(/^\s+/, '')" required>
                    </label>
                    <div class="hv-field">
                        <span>Product *</span>
                        @include('components.searchable-product-select', ['name' => 'box_style', 'id' => 'home-quote-product', 'placeholder' => 'Select Product', 'selected' => $quoteProduct ?? ''])
                    </div>
                    <label class="hv-field">
                        <span>Quantity *</span>
                        <input type="number" name="quantity" placeholder="500" min="1" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                    </label>
                </div>

                <div class="hv-form-row hv-form-row--4">
                    <label class="hv-field">
                        <span>Length *</span>
                        <input type="number" name="length" placeholder="0" step="any" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                    </label>
                    <label class="hv-field">
                        <span>Width *</span>
                        <input type="number" name="width" placeholder="0" step="any" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                    </label>
                    <label class="hv-field">
                        <span>Height *</span>
                        <input type="number" name="depth" placeholder="0" step="any" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                    </label>
                    <label class="hv-field">
                        <span>Unit</span>
                        <select name="units" required>
                            <option value="mm">mm</option>
                            <option value="cm">cm</option>
                            <option value="in">in</option>
                        </select>
                    </label>
                </div>

                <label class="hv-field">
                    <span>Project Details</span>
                    <textarea name="message" rows="4" placeholder="Tell us about your packaging needs"></textarea>
                </label>

                @include('components.human-check')

                <div class="hv-quote__submit">
                    <button type="submit" class="hv-btn hv-btn--orange hv-btn--block">Get Your Free Custom Packaging Quote</button>
                </div>
            </form>
        </div>
    </div>
</section>

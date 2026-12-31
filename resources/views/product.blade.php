{{--
    Product page (new design, from the Figma "Product Page").
    Only the design changed: the route still passes $product, $faqs and
    $relatedProducts, the quote form posts to /submit-quote with the same
    field names, and all product text, images, specs and FAQs still come
    from the admin panel.
--}}
@php
    // Breadcrumb: the product's category, linked when that category has a page.
    $productCatId = DB::table('admin_category_product')->where('product_id', $product['id'] ?? 0)->value('category_id');
    $productCategory = $productCatId ? DB::table('admin_categories')->where('id', $productCatId)->where('status', 'published')->first() : null;
    $catHasPage = $productCategory && !in_array($productCategory->slug, \App\Models\AdminCategory::GROUP_SLUGS, true);
@endphp
@include('components.htmlboilerplate', [
    'title' => $product['meta_title'] ?? $product['title'] ?? 'Custom Packaging',
    'metaDescription' => $product['meta_description'] ?? '',
    'metaKeywords' => $product['meta_keywords'] ?? '',
    'robots' => $product['robots'] ?? 'index,follow',
    'homeDesign' => true,
])
    <link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/product-v2.css') }}?v={{ @filemtime(public_path('css/product-v2.css')) ?: 1 }}">
    <link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/footer.css') }}?v={{ @filemtime(public_path('css/footer.css')) ?: 1 }}">

    @include('components.header')

    @php
        $pTitle = $product['title'] ?? 'Custom Packaging Box';

        // Gallery, in the order chosen in admin, with each image's alt text and caption.
        $pGallery = \App\Support\ProductImages::forProduct($product);
        if (empty($pGallery)) {
            $pGallery = [['path' => 'uploads/Gift-Boxes.webp', 'alt' => '', 'caption' => '']];
        }
        $pDefaultAlt = !empty($product['alt_text']) ? $product['alt_text'] : $pTitle;
        foreach ($pGallery as $gi => $gImg) {
            $pGallery[$gi]['alt'] = $gImg['alt'] !== '' ? $gImg['alt'] : $pDefaultAlt;
        }
        $pMain = $pGallery[0];
        $pMainImg = $pMain['path'];
        $imgUrl = fn($img) => \App\Helpers\ImageAssets::url($img) . '?v=' . (@filemtime(public_path($img)) ?: 1);

        // Smaller copies of an image, or '' when it has none.
        $imgSrcset = function ($img) {
            $srcset = \App\Helpers\ImageAssets::srcset($img);
            return preg_match('/ \d+w/', $srcset) ? $srcset : '';
        };

        // Short description under the title.
        $descText = html_entity_decode(html_entity_decode(strip_tags($product['description'] ?? 'Custom printed boxes crafted to protect your products while showcasing your brand with premium-quality printing and luxury finishes.')));
        $descLimit = 260;
        $descIsLong = strlen($descText) > $descLimit;

        $pFaqs = array_values(array_filter($faqs ?? [], fn($f) => !empty($f['question'])));
    @endphp

    <main class="home-page pd-page">

        {{-- ═════════ HERO: title, quote form, gallery ═════════ --}}
        <section class="pd-hero">
            <div class="hv-wrap">
                <nav class="pd-crumbs" aria-label="Breadcrumb">
                    <ol>
                        <li>
                            <a href="/">
                                <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-4.5v-6h-5v6H5a1 1 0 0 1-1-1z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                Home
                            </a>
                        </li>
                        @if ($productCategory)
                            <li>
                                @if ($catHasPage)
                                    <a href="{{ url('/' . $productCategory->slug) }}/">{{ $productCategory->title }}</a>
                                @else
                                    <span>{{ $productCategory->title }}</span>
                                @endif
                            </li>
                        @endif
                        <li aria-current="page">{{ $pTitle }}</li>
                    </ol>
                </nav>

                <div class="pd-hero__grid">
                    <div class="pd-hero__main">
                        <h1 class="pd-title">{{ $pTitle }}</h1>
                        <p class="pd-desc">
                            @if ($descIsLong)
                                <span id="shortDescText">{{ \Illuminate\Support\Str::limit($descText, $descLimit, '') }}... </span>
                                <span id="fullDescText" hidden>{{ $descText }} </span>
                                <button type="button" class="pd-more" id="readMoreBtn" aria-expanded="false">Read More</button>
                            @else
                                {{ $descText }}
                            @endif
                        </p>

                        <div class="pd-form-card">
                            <form action="{{ url('/submit-quote') }}" method="POST" enctype="multipart/form-data" class="pd-form">
                                @csrf
                                <input type="hidden" name="product_name" value="{{ $product['title'] ?? $product['name'] ?? '' }}">
                                <input type="hidden" name="source" value="Product Page">

                                <div class="pd-row pd-row--3">
                                    <label class="hv-field">
                                        <span>Full Name *</span>
                                        <input type="text" name="name" placeholder="John Doe" autocomplete="name" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/^\s+/, '').replace(/\s{2,}/g, ' ')" required>
                                    </label>
                                    <label class="hv-field">
                                        <span>Email *</span>
                                        <input type="email" name="email" placeholder="john@example.com" autocomplete="email" oninput="this.value = this.value.replace(/\s/g, '')" required>
                                    </label>
                                    <label class="hv-field">
                                        <span>Phone Number *</span>
                                        <input type="tel" name="phone" placeholder="+1 555 000 0000" autocomplete="tel" oninput="this.value = this.value.replace(/[^0-9+\-\(\)\s]/g, '').replace(/^\s+/, '')" required>
                                    </label>
                                </div>

                                <div class="pd-row pd-row--4">
                                    <label class="hv-field">
                                        <span>Length</span>
                                        <input type="number" name="length" placeholder="0" step="any" required>
                                    </label>
                                    <label class="hv-field">
                                        <span>Width</span>
                                        <input type="number" name="width" placeholder="0" step="any" required>
                                    </label>
                                    <label class="hv-field">
                                        <span>Height</span>
                                        <input type="number" name="depth" placeholder="0" step="any" required>
                                    </label>
                                    <label class="hv-field">
                                        <span>Unit</span>
                                        <select name="units" required>
                                            <option>mm</option>
                                            <option>cm</option>
                                            <option>inch</option>
                                        </select>
                                    </label>
                                </div>

                                <div class="pd-row pd-row--3">
                                    <label class="hv-field">
                                        <span>Select Color</span>
                                        <select name="color">
                                            <option value="" disabled selected hidden>Select Color</option>
                                            <option value="Not Sure">Not Sure</option>
                                            <option>1 color</option>
                                            <option>2 color</option>
                                            <option>3 color</option>
                                            <option>4 color</option>
                                            <option>4/1 color</option>
                                            <option>4/2 color</option>
                                            <option>4/3 color</option>
                                            <option>4/4 color</option>
                                        </select>
                                    </label>
                                    <label class="hv-field">
                                        <span>Quantity</span>
                                        <input type="number" name="quantity" placeholder="500" min="1" required>
                                    </label>
                                    <div class="hv-field">
                                        <span>Upload File</span>
                                        <label class="pd-upload">
                                            <input type="file" name="quote_file" id="quote_file_input" onchange="document.getElementById('quote_file_text').textContent = this.files.length ? this.files[0].name : ''">
                                            <svg class="pd-upload__icon" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 2h8l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" fill="#0F4C5C"/><path d="M14 2v5h5" fill="#5D8994"/><path d="M12 18v-6m-2.6 2.6L12 12l2.6 2.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span class="pd-upload__name" id="quote_file_text"></span>
                                            <span class="pd-upload__btn">Upload</span>
                                        </label>
                                    </div>
                                </div>

                                <label class="hv-field pd-row">
                                    <span>Project Details</span>
                                    <textarea name="message" rows="3" placeholder="Tell us about your packaging needs"></textarea>
                                </label>

                                @include('components.human-check')

                                <div class="pd-submit">
                                    <button type="submit" class="hv-btn hv-btn--orange">Get Free Quote</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="pd-hero__media">
                        <div class="pd-gallery">
                            <span class="pd-stock"><span class="pd-stock__dot"></span>In Stock</span>
                            <img id="product-main-image" src="{{ $imgUrl($pMainImg) }}" alt="{{ $pMain['alt'] }}" fetchpriority="high"
                                onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='https://placehold.co/600x560/eeeeee/555555?text={{ urlencode($pTitle) }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes($imgUrl($pMainImg), '(max-width: 768px) 100vw, 549px', false, false, false) !!}>
                        </div>
                        <p class="pd-caption" id="product-main-caption" aria-live="polite" @if ($pMain['caption'] === '') hidden @endif>{{ $pMain['caption'] }}</p>

                        @if (count($pGallery) > 1)
                            <div class="pd-thumbs">
                                @foreach ($pGallery as $gi => $gImg)
                                    <button type="button" class="pd-thumb{{ $gi === 0 ? ' is-active' : '' }}" data-src="{{ $imgUrl($gImg['path']) }}" data-srcset="{{ $imgSrcset($gImg['path']) }}" data-alt="{{ $gImg['alt'] }}" data-caption="{{ $gImg['caption'] }}" aria-label="Show image {{ $gi + 1 }}: {{ $gImg['alt'] }}">
                                        <img src="{{ $imgUrl($gImg['path']) }}" alt="{{ $gImg['alt'] }}" width="110" height="110" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes($imgUrl($gImg['path']), '110px', true, true, false) !!}>
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <ul class="pd-steps">
                            <li>
                                <img src="{{ \App\Helpers\ImageAssets::url('images/customize-your-packaging.svg') }}" alt="" width="40" height="40" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('images/customize-your-packaging.svg'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
                                Customize your packaging
                            </li>
                            <li>
                                <img src="{{ \App\Helpers\ImageAssets::url('images/quote.svg') }}" alt="" width="40" height="40" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('images/quote.svg'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
                                Request a quote
                            </li>
                            <li>
                                <img src="{{ \App\Helpers\ImageAssets::url('images/review.svg') }}" alt="" width="40" height="40" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('images/review.svg'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
                                Review and approve
                            </li>
                            <li>
                                <img src="{{ \App\Helpers\ImageAssets::url('images/shipping.svg') }}" alt="" width="40" height="40" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('images/shipping.svg'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
                                Production and shipping
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        @include('components.logo')

        {{-- ═════════ TABS: description, specifications, FAQs ═════════ --}}
        <section class="pd-info">
            <div class="hv-wrap">
                <div class="pd-tabs" role="tablist">
                    <button type="button" class="pd-tab is-active" role="tab" aria-selected="true" aria-controls="content-description" id="tab-btn-description">Description</button>
                    <button type="button" class="pd-tab" role="tab" aria-selected="false" aria-controls="content-specs" id="tab-btn-specs">Product Specifications</button>
                    @if (count($pFaqs) > 0)
                        <button type="button" class="pd-tab" role="tab" aria-selected="false" aria-controls="content-faqs" id="tab-btn-faqs">FAQs</button>
                    @endif
                </div>

                <div class="pd-panel" id="content-description" role="tabpanel">
                    <div id="desc-wrapper" class="pd-content">
                        {!! !empty($product['long_description']) ? $product['long_description'] : '<p>' . ($product['description'] ?? '') . '</p>' !!}
                    </div>
                    <button type="button" class="pd-more pd-more--block" id="descMoreBtn" hidden>Read More</button>
                </div>

                @php
                    $specificationLabels = [
                        'box_style' => 'Box Style',
                        'dimensions' => 'Dimensions',
                        'moq' => 'MOQ',
                        'material' => 'Material Stock',
                        'printing' => 'Printing',
                        'finishing' => 'Finishing',
                        'turnaround' => 'Turnaround',
                    ];
                    $savedSpecifications = array_filter(
                        $specificationLabels,
                        fn ($field) => filled($product[$field] ?? null),
                        ARRAY_FILTER_USE_KEY
                    );
                @endphp
                <div class="pd-panel" id="content-specs" role="tabpanel" hidden>
                    @if ($savedSpecifications)
                        <table class="pd-specs">
                            @foreach ($savedSpecifications as $field => $label)
                                <tr><th scope="row">{{ $label }}</th><td>{{ $product[$field] }}</td></tr>
                            @endforeach
                        </table>
                    @endif
                </div>

                @if (count($pFaqs) > 0)
                    <div class="pd-panel" id="content-faqs" role="tabpanel" hidden>
                        @foreach ($pFaqs as $i => $faq)
                            <div class="hv-faq__item{{ $i === 0 ? ' is-open' : '' }}">
                                <button type="button" class="hv-faq__q" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="hv-faq__sign" aria-hidden="true"></span>
                                </button>
                                <div class="hv-faq__a">
                                    <p>{{ $faq['answer'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- ═════════ CUSTOMIZE EVERY DETAIL (materials, printing, inks…) ═════════ --}}
        @php
            $pdOptions = [
                'Materials' => [
                    ['Duplex Chipboard', 'images/packaging-options/duplex-chipboard'],
                    ['Greyboard', 'images/packaging-options/greyboard'],
                    ['Corrugated Board', 'images/packaging-options/corrugated-board'],
                    ['Black Kraft', 'images/packaging-options/finish-material-black-kraft'],
                    ['Holographic', 'images/packaging-options/finish-material-holographic'],
                    ['Metallic Paper', 'images/packaging-options/metallic-paper'],
                    ['Natural Brown Kraft', 'images/packaging-options/natural-brown-kraft'],
                    ['SBS C2S', 'images/packaging-options/finish-material-sbs-c2s'],
                    ['Textured Paper', 'images/packaging-options/finish-material-textured'],
                ],
                'Printing Methods' => [
                    ['Digital Printing', 'images/packaging-options/digital-printing'],
                    ['Flexographic Printing', 'images/packaging-options/finish-print-flexographic'],
                    ['Gravure Printing', 'images/packaging-options/finish-print-gravure'],
                    ['Offset Printing', 'images/packaging-options/offset-printing'],
                    ['Rotogravure Printing', 'images/packaging-options/finish-print-rotogravure'],
                    ['Scodix Digital', 'images/packaging-options/finish-print-scodix-digital'],
                    ['Screen Printing', 'images/packaging-options/finish-print-screen'],
                    ['UV Printing', 'images/packaging-options/finish-print-uv'],
                ],
                'Inks' => [
                    ['Oil Based Inks', 'images/packaging-options/oil-based-inks'],
                    ['Pantone Spot Colors', 'images/packaging-options/pantone-spot-colors'],
                    ['CMYK Process Inks', 'images/packaging-options/cmyk-process-inks'],
                    ['Pantone Metallic', 'images/packaging-options/pantone-metallic'],
                    ['Soy Vegetable Based Inks', 'images/packaging-options/soy-vegetable-based-inks'],
                    ['Water Based Inks', 'images/packaging-options/water-based-inks'],
                    ['Fluorescent Color Inks', 'images/packaging-options/fluorescent-color-inks'],
                ],
                'Finishing' => [
                    ['Anti-scratch Lamination', 'images/packaging-options/anti-scratch-lamination'],
                    ['Aqueous Coating', 'images/packaging-options/aqueous-coating'],
                    ['Matte Lamination', 'images/packaging-options/matte-lamination'],
                    ['Gloss Lamination', 'images/packaging-options/gloss-lamination'],
                    ['Soft-Touch Coating', 'images/packaging-options/soft-touch-coating'],
                    ['Soft-Touch Lamination', 'images/packaging-options/soft-touch-lamination'],
                    ['Spot Gloss UV', 'images/packaging-options/spot-gloss-uv'],
                    ['Spot Gloss UV (Raised)', 'images/packaging-options/spot-gloss-uv-raised'],
                    ['UV Coating', 'images/packaging-options/uv-coating'],
                ],
                'Add-Ons' => [
                    ['Corrugated Box Divider Inserts', 'images/packaging-options/corrugated-box-divider-inserts'],
                    ['Folding Carton Divider Inserts', 'images/packaging-options/folding-carton-box-divider-inserts'],
                    ['Fitted Foam Insert', 'images/packaging-options/foam-insert'],
                    ['HIPS Blister Insert', 'images/packaging-options/hips-blister-insert'],
                    ['Natural Kraft Corrugated Insert', 'images/packaging-options/natural-kraft-corrugated-insert'],
                    ['Natural Kraft Paperboard Insert', 'images/packaging-options/natural-kraft-paperboard-insert'],
                    ['PETG Blister Insert', 'images/packaging-options/petg-blister-insert'],
                    ['PVC Blister Insert', 'images/packaging-options/pvc-blister-insert'],
                    ['White Corrugated Insert', 'images/packaging-options/standard-white-corrugated-insert'],
                ],
                'Additional Options' => [
                    ['Hot Foil Stamping', 'images/packaging-options/hot-foil-stamping'],
                    ['Cold Foil Printing', 'images/packaging-options/cold-foil'],
                    ['Blind Embossing', 'images/packaging-options/blind-embossing'],
                    ['Blind Debossing', 'images/packaging-options/blind-debossing'],
                    ['Registered Embossing', 'images/packaging-options/registered-emboss'],
                    ['Combination Embossing', 'images/packaging-options/combo-emboss'],
                    ['Window Patching', 'images/packaging-options/window-patch'],
                    ['Ribbon Pull', 'images/packaging-options/ribbon-pull'],
                    ['Magnetic Closure', 'images/packaging-options/magnetic-closure'],
                ],
            ];
        @endphp
        <section class="pd-custom">
            <div class="hv-wrap">
                <div class="pd-custom__head">
                    <h2 class="hv-h2">Customize Every Detail Of Your Packaging</h2>
                    <p>Explore materials, printing, inks, finishes and inserts for your packaging. We can help you choose options that suit your box style and artwork.</p>
                </div>

                <div class="pd-custom__grid">
                    <div class="pd-custom__tabs" role="tablist" aria-label="Packaging options">
                        @foreach (array_keys($pdOptions) as $oi => $group)
                            <button type="button" class="pd-custom__tab{{ $oi === 0 ? ' is-active' : '' }}" role="tab"
                                aria-selected="{{ $oi === 0 ? 'true' : 'false' }}" aria-controls="pd-opt-{{ $oi }}">{{ $group }}</button>
                        @endforeach
                    </div>

                    @foreach (array_values($pdOptions) as $oi => $items)
                        <div class="pd-custom__cards" id="pd-opt-{{ $oi }}" role="tabpanel" @if ($oi > 0) hidden @endif>
                            @foreach ($items as [$name, $file])
                                <figure class="pd-opt">
                                    <img src="{{ asset($file . '.webp') }}?v={{ filemtime(public_path($file . '.webp')) }}" alt="" width="200" height="200" loading="lazy" decoding="async">
                                    <figcaption>{{ $name }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @include('components.home.testimonials')

        {{-- ═════════ RELATED PRODUCTS (admin: related products) ═════════ --}}
        @if (!empty($relatedProducts) && count($relatedProducts) > 0)
            <section class="hv-products pd-related">
                <div class="hv-wrap">
                    <div class="hv-products__head">
                        <h2 class="hv-h2">Related Products</h2>
                        <div class="hv-arrows">
                            <button type="button" class="hv-arrow" data-hv-prev aria-label="Previous products">
                                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" class="hv-arrow hv-arrow--solid" data-hv-next aria-label="Next products">
                                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="hv-products__track" data-hv-track>
                        @foreach ($relatedProducts as $rp)
                            @php
                                $rpImg = $rp['image'] ?? '';
                                if (empty($rpImg)) {
                                    $rpGallery = !empty($rp['images']) ? (is_string($rp['images']) ? (json_decode($rp['images'], true) ?: []) : (array) $rp['images']) : [];
                                    $rpImg = $rpGallery[0] ?? 'uploads/Gift-Boxes.webp';
                                }
                                $rpImg = \App\Support\ProductImages::normalize($rpImg);
                                $rpSlug = $rp['slug'] ?? \Illuminate\Support\Str::slug($rp['title']);
                            @endphp
                            <a href="{{ url('/' . $rpSlug) }}/" class="hv-product">
                                <span class="hv-product__img">
                                    <img src="{{ \App\Helpers\ImageAssets::url($rpImg) }}" alt="{{ !empty($rp['alt_text']) ? $rp['alt_text'] : $rp['title'] }}" width="232" height="232" loading="lazy"
                                        onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='https://placehold.co/232x232/eeeeee/555555?text={{ urlencode($rp['title']) }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($rpImg), '(max-width: 768px) 45vw, 232px', true, true, false) !!}>
                                </span>
                                <span class="hv-product__title">{{ $rp['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    @include('components.footer')

    <script>
        (function () {
            /* Gallery thumbnails */
            var main = document.getElementById('product-main-image');
            var caption = document.getElementById('product-main-caption');
            document.querySelectorAll('.pd-thumb').forEach(function (thumb) {
                thumb.addEventListener('click', function () {
                    if (main) {
                        if (thumb.dataset.srcset) {
                            main.sizes = '(max-width: 768px) 100vw, 549px';
                            main.srcset = thumb.dataset.srcset;
                        } else {
                            main.removeAttribute('srcset');
                            main.removeAttribute('sizes');
                        }
                        main.src = thumb.dataset.src;
                        main.alt = thumb.dataset.alt;
                    }
                    if (caption) {
                        caption.textContent = thumb.dataset.caption;
                        caption.hidden = !thumb.dataset.caption;
                    }
                    document.querySelectorAll('.pd-thumb').forEach(function (t) { t.classList.toggle('is-active', t === thumb); });
                });
            });

            /* Short description: Read More / Read Less */
            var topBtn = document.getElementById('readMoreBtn');
            if (topBtn) {
                topBtn.addEventListener('click', function () {
                    var open = topBtn.getAttribute('aria-expanded') === 'true';
                    document.getElementById('shortDescText').hidden = !open;
                    document.getElementById('fullDescText').hidden = open;
                    topBtn.setAttribute('aria-expanded', String(!open));
                    topBtn.textContent = open ? 'Read More' : 'Read Less';
                });
            }

            /* Description / Specifications / FAQs tabs */
            var tabs = document.querySelectorAll('.pd-tab');
            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    tabs.forEach(function (t) {
                        var on = t === tab;
                        t.classList.toggle('is-active', on);
                        t.setAttribute('aria-selected', String(on));
                        document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
                    });
                    tab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                });
            });

            /* Long description: admin tables scroll sideways on phones; long text gets Read More */
            var desc = document.getElementById('desc-wrapper');
            var descBtn = document.getElementById('descMoreBtn');
            if (desc) {
                desc.querySelectorAll('table').forEach(function (table) {
                    var wrap = document.createElement('div');
                    wrap.className = 'pd-table-scroll';
                    table.parentNode.insertBefore(wrap, table);
                    wrap.appendChild(table);
                });
                setTimeout(function () {
                    if (desc.scrollHeight > desc.clientHeight + 10) descBtn.hidden = false;
                }, 50);
                descBtn.addEventListener('click', function () {
                    var open = desc.classList.toggle('is-expanded');
                    descBtn.textContent = open ? 'Read Less' : 'Read More';
                    if (!open) window.scrollTo({ top: desc.getBoundingClientRect().top + window.scrollY - 150, behavior: 'smooth' });
                });
            }

            /* FAQs accordion */
            document.querySelectorAll('.pd-info .hv-faq__q').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var item = btn.closest('.hv-faq__item');
                    var open = item.classList.contains('is-open');
                    document.querySelectorAll('.pd-info .hv-faq__item.is-open').forEach(function (other) {
                        other.classList.remove('is-open');
                        other.querySelector('.hv-faq__q').setAttribute('aria-expanded', 'false');
                    });
                    if (!open) {
                        item.classList.add('is-open');
                        btn.setAttribute('aria-expanded', 'true');
                    }
                });
            });

            /* Customize section: option groups */
            var optTabs = document.querySelectorAll('.pd-custom__tab');
            optTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    optTabs.forEach(function (t) {
                        var on = t === tab;
                        t.classList.toggle('is-active', on);
                        t.setAttribute('aria-selected', String(on));
                        document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
                    });
                });
            });

            /* Related products: arrows scroll one card; at either end they wrap around */
            var track = document.querySelector('[data-hv-track]');
            if (track) {
                var step = function () {
                    var card = track.querySelector('.hv-product');
                    return card ? card.getBoundingClientRect().width + 20 : 250;
                };
                var move = function (dir) {
                    var max = track.scrollWidth - track.clientWidth;
                    if (max <= 2) return;
                    var target = track.scrollLeft + dir * step();
                    if (dir > 0 && track.scrollLeft >= max - 2) target = 0;
                    if (dir < 0 && track.scrollLeft <= 2) target = max;
                    track.scrollTo({ left: target, behavior: 'smooth' });
                };
                document.querySelector('[data-hv-prev]').addEventListener('click', function () { move(-1); });
                document.querySelector('[data-hv-next]').addEventListener('click', function () { move(1); });
            }

            /* Scroll to the first field the browser marks as invalid */
            var scrolling = false;
            document.addEventListener('invalid', function (e) {
                if (scrolling) return;
                scrolling = true;
                setTimeout(function () {
                    e.target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    e.target.focus();
                    setTimeout(function () { scrolling = false; }, 1000);
                }, 10);
            }, true);
        })();
    </script>
</body>

</html>

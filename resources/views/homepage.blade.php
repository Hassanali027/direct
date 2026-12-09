<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="{{ asset('uploads/favicon-rigid-boxes.png') }}" type="image/png">
    @include('components.canonical')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ !empty($settings['meta_title']) ? $settings['meta_title'] : 'Custom Printed Boxes' }}
    </title>
    <meta name="description"
        content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : 'Custom printed rigid packaging boxes at wholesale rates. Premium luxury boxes for retail, cosmetic, and gift packaging.' }}">
    @if(!empty($settings['meta_keywords']))
        <meta name="keywords" content="{{ $settings['meta_keywords'] }}">
    @endif
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Open+Sans:wght@300;400;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Open+Sans:wght@300;400;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Open+Sans:wght@300;400;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap">
    </noscript>
    @php
        $preloadHeroImg = !empty($settings['hero_image']) ? $settings['hero_image'] : 'uploads/Home-Banner.webp';
        $preloadHeroPath = \Illuminate\Support\Str::startsWith($preloadHeroImg, ['storage/', 'uploads/', 'images/']) ? $preloadHeroImg : 'storage/' . $preloadHeroImg;
    @endphp
    <link rel="preload" as="image" href="{{ asset($preloadHeroPath) }}?v={{ @filemtime(public_path($preloadHeroPath)) ?: 1 }}" fetchpriority="high">
    <style>*{margin:0;padding:0;box-sizing:border-box}body,html{overflow-x:clip;width:100%}body{font-family:'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;background-color:#FFFDF7;color:#000}.home-page,.home-page>section{width:100%;max-width:100%;overflow-x:clip}</style>
    <link rel="stylesheet" href="{{ asset('css/home-v2.css') }}?v={{ @filemtime(public_path('css/home-v2.css')) ?: 1 }}">
</head>

<body class="home-v2">
    @php
        $settings = $settings ?? [];
        $categories = $categories ?? [];
        $products = $products ?? [];

        // Builds the public path of an image saved by the admin panel.
        $hvImg = function ($path, $fallback) {
            if (empty($path)) {
                return $fallback;
            }
            return \Illuminate\Support\Str::startsWith($path, ['storage/', 'uploads/', 'images/']) ? $path : 'storage/' . $path;
        };
    @endphp

    @include('components.header')

    <main class="home-page">
        {{-- Hero (admin: hero_title, hero_description, hero_image) --}}
        @include('components.home.hero')

        {{-- ═════════ STATS ═════════ --}}
        <section class="hv-stats" aria-label="Our numbers">
            <div class="hv-wrap">
                <div class="hv-stats__bar">
                    <div class="hv-stat">
                        <p class="hv-stat__num">15<span>+</span> <small>Years</small></p>
                        <p class="hv-stat__label">Packaging Manufacturing Experience</p>
                    </div>
                    <div class="hv-stat">
                        <p class="hv-stat__num">1,000<span>+</span> <small>Brands</small></p>
                        <p class="hv-stat__label">Brands Served Across Industries</p>
                    </div>
                    <div class="hv-stat">
                        <p class="hv-stat__num">30<span>+</span> <small>Countries</small></p>
                        <p class="hv-stat__label">International B2B Experience</p>
                    </div>
                    <div class="hv-stat">
                        <p class="hv-stat__num">4.7<small>/5</small></p>
                        <p class="hv-stat__label">Rated on
                            <span class="hv-trustpilot">
                                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="#00B67A" d="M12 1.5l2.6 7.6H22l-6.2 4.6 2.4 7.8L12 16.7l-6.2 4.8 2.4-7.8L2 9.1h7.4z"/></svg>
                                Trustpilot
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        @include('components.logo')

        {{-- ═════════ CATEGORIES (admin: featured categories) ═════════ --}}
        <section class="hv-cats">
            <div class="hv-wrap">
                <h2 class="hv-h2 hv-center">Find the Right Packaging for What You Sell</h2>
                <p class="hv-lead hv-center">From everyday retail products to exclusive luxury collections, we manufacture packaging that suits your products and the way you sell them. Explore our custom packaging boxes by industry, material and application to find the right starting point for your next order.</p>

                @php
                    $featuredCatIds = (array) ($settings['featured_categories'] ?? []);
                    $settingCategories = collect($categories)->whereIn('id', $featuredCatIds);
                    $homeCategories = collect($categories)->where('show_home', 1);
                    $featuredCategories = $homeCategories->merge($settingCategories)->unique('id')->take(8)->all();
                    if (empty($featuredCategories)) {
                        $featuredCategories = array_slice($categories, 0, 8);
                    }
                @endphp

                <div class="hv-cats__grid">
                    @foreach ($featuredCategories as $cat)
                        @php
                            $catSlug = $cat['slug'] ?? Str::slug($cat['title']);
                            $catUrl = url('/' . $catSlug) . '/';
                            $cImg = $hvImg($cat['image'] ?? '', 'uploads/Gift-Boxes.webp');
                        @endphp
                        <a href="{{ $catUrl }}" class="hv-cat-card">
                            <span class="hv-cat-card__img">
                                <img src="{{ asset($cImg) }}" alt="{{ $cat['title'] }}" width="300" height="326" loading="lazy"
                                    onerror="this.src='https://placehold.co/300x326/eeeeee/555555?text={{ urlencode($cat['title']) }}'">
                            </span>
                            <span class="hv-cat-card__body">
                                <span class="hv-cat-card__title">
                                    {{ $cat['title'] }}
                                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                <span class="hv-cat-card__text">{{ Str::limit(html_entity_decode(html_entity_decode(strip_tags($cat['feature_description'] ?? $cat['description'] ?? 'Premium packaging with a luxury feel and durable structure.'))), 95) }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ═════════ WHY CHOOSE US ═════════ --}}
        <section class="hv-why">
            <div class="hv-wrap">
                <h2 class="hv-h2 hv-center">Why Choose Us</h2>
                <p class="hv-lead hv-center">From premium materials to expert support, we provide everything you need for exceptional custom packaging.</p>

                <div class="hv-why__grid">
                    <div class="hv-why-card hv-why-card--pink">
                        <h3 class="hv-why-card__title">Free Design Support</h3>
                        <p class="hv-why-card__text">Get expert assistance with artwork, layouts, and packaging design at no extra cost.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-design-support.png') }}" alt="Packaging designer creating a custom box dieline" width="800" height="600" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--rose">
                        <h3 class="hv-why-card__title">Premium Quality Materials</h3>
                        <p class="hv-why-card__text">Built with high-strength materials that ensure durability, protection, and a premium feel.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-premium-materials.png') }}" alt="Sample materials showing paper and cardstock swatches" width="800" height="600" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--blue hv-why-card--wide">
                        <div class="hv-why-card__copy">
                            <h3 class="hv-why-card__title">Low MOQ</h3>
                            <p class="hv-why-card__text">Flexible minimum order quantities to help startups and growing brands order with confidence.</p>
                        </div>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-low-moq.png') }}" alt="Custom box sample representing low MOQ orders" width="666" height="375" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--green">
                        <h3 class="hv-why-card__title">Custom Sizes &amp; Designs</h3>
                        <p class="hv-why-card__text">Tailored packaging solutions crafted to match your product dimensions and brand identity.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/custom-sizes-and-designs-transparent.png') }}" alt="Custom Sizes and Designs" width="800" height="600" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--skin">
                        <h3 class="hv-why-card__title">Fast Production Time</h3>
                        <p class="hv-why-card__text">Efficient manufacturing processes to deliver your packaging on time, every time.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/fast-production-management.png') }}" alt="Fast Production Management" width="258" height="208" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--yellow hv-why-card--wide">
                        <div class="hv-why-card__copy">
                            <h3 class="hv-why-card__title">Dedicated Customer Service</h3>
                            <p class="hv-why-card__text">Our packaging specialists are here to guide you through every step of the process.</p>
                        </div>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-customer-service.png') }}" alt="Customer service specialist with headset smiling" width="800" height="450" loading="lazy"></span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═════════ POPULAR PRODUCTS (admin: best seller products) ═════════ --}}
        <section class="hv-products">
            <div class="hv-wrap">
                <div class="hv-products__head">
                    <h2 class="hv-h2">Explore Popular Products</h2>
                    <div class="hv-arrows">
                        <button type="button" class="hv-arrow" data-hv-prev aria-label="Previous products">
                            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" class="hv-arrow hv-arrow--solid" data-hv-next aria-label="Next products">
                            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </div>

                @php
                    $bestsellerProdIds = (array) ($settings['bestseller_products'] ?? []);
                    // Products picked in the admin panel come first. The row then fills up
                    // with other published products so the slider always has a full row.
                    $bestsellerProducts = collect($products)->whereIn('id', $bestsellerProdIds)
                        ->merge(collect($products)->whereNotIn('id', $bestsellerProdIds))
                        ->take(max(10, count($bestsellerProdIds)))
                        ->all();
                @endphp

                <div class="hv-products__track" data-hv-track>
                    @foreach ($bestsellerProducts as $prod)
                        @php
                            $prodSlug = $prod['slug'] ?? Str::slug($prod['title']);
                            $prodUrl = url('/' . $prodSlug) . '/';
                            $pImg = $hvImg($prod['image'] ?? '', 'uploads/best-seller-p1.png');
                        @endphp
                        <a href="{{ $prodUrl }}" class="hv-product">
                            <span class="hv-product__img">
                                <img src="{{ asset($pImg) }}" alt="{{ !empty($prod['alt_text']) ? $prod['alt_text'] : $prod['title'] }}" width="232" height="232" loading="lazy"
                                    onerror="this.src='https://placehold.co/232x232/eeeeee/555555?text={{ urlencode($prod['title']) }}'">
                            </span>
                            <span class="hv-product__title">{{ $prod['title'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ═════════ PROCESS ═════════ --}}
        <section class="hv-process">
            <div class="hv-wrap">
                <h2 class="hv-h2 hv-center">One connected process, start to finish.</h2>

                <div class="hv-process__grid">
                    <div class="hv-cycle">
                        <svg class="hv-cycle__lines" viewBox="0 0 548 498" preserveAspectRatio="none" aria-hidden="true">
                            <polygon points="280,75 463,241 393,423 167,423 97,241" fill="none" stroke="#FB8500" stroke-width="3"/>
                        </svg>
                        <div class="hv-step hv-step--1"><span class="hv-step__num">01</span><h3>Structural Design</h3><p>Dieline drafted to your exact fit and freight tolerances.</p></div>
                        <div class="hv-step hv-step--2"><span class="hv-step__num">02</span><h3>Proof &amp; Sample</h3><p>Sign off on a digital proof, or request a physical sample.</p></div>
                        <div class="hv-step hv-step--3"><span class="hv-step__num">03</span><h3>Tooling</h3><p>Dies and plates are cut for your job and archived on file.</p></div>
                        <div class="hv-step hv-step--4"><span class="hv-step__num">04</span><h3>Production</h3><p>Print, die-cut, and assembly run under in-line quality checks.</p></div>
                        <div class="hv-step hv-step--5"><span class="hv-step__num">05</span><h3>Ship &amp; Reorder</h3><p>Freight goes out, and the cycle resets for your next run.</p></div>
                    </div>

                    <div class="hv-process__copy">
                        <h3 class="hv-h3">Steady process. Powerful results.</h3>
                        <p class="hv-process__intro">Like everything we build, our process is engineered to hold up — no shortcuts, no surprises. Five dependable stages that run the same way every single time, so reorders are just as fast as the first order.</p>
                        <div class="hv-process__point">
                            <h4>One dedicated team</h4>
                            <p>From first sketch to final freight, the same people carry your order start to finish.</p>
                        </div>
                        <div class="hv-process__point">
                            <h4>Dies archived on file</h4>
                            <p>Reorders skip tooling and re-setup entirely — we already have your exact spec.</p>
                        </div>
                        <div class="hv-process__point">
                            <h4>Checked against your sign-off</h4>
                            <p>Every run is inspected against the digital proof or physical sample you approved.</p>
                        </div>
                        <div class="hv-process__cta">
                            <a href="/request-quote/" class="hv-btn hv-btn--orange hv-btn--serif">Start Your Project
                                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═════════ FINISHING OPTIONS ═════════ --}}
        <section class="hv-finish">
            <div class="hv-wrap hv-finish__grid">
                <div class="hv-finish__card">
                    <p class="hv-eyebrow">Finishing Options</p>
                    <h2 class="hv-finish__title">The Finishing Details That Make Packaging Distinctive</h2>
                    <p class="hv-finish__text">From everyday retail products to exclusive luxury collections, we manufacture packaging that suits your products and the way you sell them. Explore our custom packaging boxes by industry, material and application to find the right starting point for your next order.</p>
                    <a href="/request-quote/" class="hv-btn hv-btn--orange hv-btn--serif">Start Your Project
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
                <div class="hv-finish__mosaic">
                    <div class="hv-finish__col">
                        <figure><img src="{{ asset('uploads/addon-gold-foil.webp') }}" alt="Gold foil finishing" loading="lazy"><figcaption>Gold Foil</figcaption></figure>
                        <figure><img src="{{ asset('uploads/embossing.webp') }}" alt="Embossing finishing" loading="lazy"><figcaption>Embossing</figcaption></figure>
                        <figure><img src="{{ asset('uploads/gloss-lamination.webp') }}" alt="Gloss lamination finishing" loading="lazy"><figcaption>Gloss Lamination</figcaption></figure>
                    </div>
                    <div class="hv-finish__col hv-finish__col--tall">
                        <figure><img src="{{ asset('uploads/addon-Holographic.webp') }}" alt="Holographic foil finishing" loading="lazy"><figcaption>Holographic Foil</figcaption></figure>
                        <figure><img src="{{ asset('uploads/magnetic-closure.webp') }}" alt="Magnetic closure" loading="lazy"><figcaption>Magnetic Closure</figcaption></figure>
                    </div>
                    <div class="hv-finish__col">
                        <figure><img src="{{ asset('uploads/silver-Foiling.webp') }}" alt="Silver foil finishing" loading="lazy"><figcaption>Silver Foil</figcaption></figure>
                        <figure><img src="{{ asset('uploads/debossing.webp') }}" alt="Debossing finishing" loading="lazy"><figcaption>Debossing</figcaption></figure>
                        <figure><img src="{{ asset('uploads/soft-touch-lamination.webp') }}" alt="Soft-touch lamination finishing" loading="lazy"><figcaption>Soft-Touch Lamination</figcaption></figure>
                    </div>
                </div>
            </div>
        </section>

        @include('components.home.testimonials')
        @include('components.home.quote')
        @include('components.content')
        @include('components.home.faq')
        @include('components.blogs')

        {{-- ═════════ CTA ═════════ --}}
        <section class="hv-cta">
            <div class="hv-wrap">
                <div class="hv-cta__box">
                    <div class="hv-cta__copy">
                        <h2 class="hv-cta__title">Get Your Custom Packaging Today</h2>
                        <p class="hv-cta__text">Deliver elegance, protection, and a memorable unboxing experience with fully customized rigid box solutions.</p>
                        <div class="hv-cta__btns">
                            <a href="/request-quote/" class="hv-btn hv-btn--orange">Request a Custom Quote</a>
                            <a href="{{ url('/box-by-style') }}/" class="hv-btn hv-btn--white">Choose Your Styles</a>
                        </div>
                    </div>
                    <div class="hv-cta__img">
                        <img src="{{ asset('uploads/luxury-rigid-box-detail.webp') }}" alt="Hand holding a luxury rigid box" width="493" height="330" loading="lazy">
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('components.footer')

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileSidebar').classList.toggle('active');
            document.getElementById('mobileOverlay').classList.toggle('active');
            document.body.style.overflow = document.getElementById('mobileSidebar').classList.contains('active') ?
                'hidden' : '';
        }

        /* Popular products: arrows scroll one card; at either end they wrap around */
        (function () {
            var track = document.querySelector('[data-hv-track]');
            if (!track) return;
            function step() {
                var card = track.querySelector('.hv-product');
                return card ? card.getBoundingClientRect().width + 20 : 250;
            }
            function move(dir) {
                var max = track.scrollWidth - track.clientWidth;
                if (max <= 2) return;
                var target = track.scrollLeft + dir * step();
                if (dir > 0 && track.scrollLeft >= max - 2) target = 0;
                if (dir < 0 && track.scrollLeft <= 2) target = max;
                track.scrollTo({ left: target, behavior: 'smooth' });
            }
            document.querySelector('[data-hv-prev]').addEventListener('click', function () { move(-1); });
            document.querySelector('[data-hv-next]').addEventListener('click', function () { move(1); });
        })();
    </script>
</body>

</html>

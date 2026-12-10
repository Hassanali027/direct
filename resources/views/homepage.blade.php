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
                        <p class="hv-stat__num">10<span>+</span> <small>Years</small></p>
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
                    // Menu groups (Box by Industry / Material / Style) have no page, so no card.
                    $pageCategories = collect($categories)->whereNotIn('slug', \App\Models\AdminCategory::GROUP_SLUGS);
                    $settingCategories = $pageCategories->whereIn('id', $featuredCatIds);
                    $homeCategories = $pageCategories->where('show_home', 1);
                    // Admin picks come first; other published categories fill the two rows.
                    $featuredCategories = $homeCategories->merge($settingCategories)->merge($pageCategories)
                        ->unique('id')->take(8)->all();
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
                <h2 class="hv-h2 hv-center">Good Packaging Starts With the Right Manufacturing Partner</h2>
                <p class="hv-lead hv-center">We approach every packaging project with the same priorities: suitable materials, accurate construction, thoughtful design and sensible production costs. With a decade of manufacturing experience, we understand what goes into making a box that works as well as it looks.</p>

                <div class="hv-why__grid">
                    <div class="hv-why-card hv-why-card--pink">
                        <h3 class="hv-why-card__title">Professional Graphic Design Support</h3>
                        <p class="hv-why-card__text">Our graphic designers assist with branding, artwork placement, packaging layouts and print preparation. Whether you have an existing design or an initial concept, you receive graphic support at no additional cost.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-design-support.png') }}" alt="Packaging designer preparing box artwork" width="800" height="600" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--rose">
                        <h3 class="hv-why-card__title">High-Quality Materials</h3>
                        <p class="hv-why-card__text">We select packaging materials according to their intended use, considering strength, print quality, weight and appearance. From lightweight paperboard to solid rigid board, the material must suit the product it holds.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-premium-materials.png') }}" alt="Paperboard and rigid board material samples" width="800" height="600" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--blue hv-why-card--wide">
                        <div class="hv-why-card__copy">
                            <h3 class="hv-why-card__title">No Minimum Order Rule</h3>
                            <p class="hv-why-card__text">Order what your business needs rather than purchasing extra boxes to meet a minimum quantity. From small product launches to ongoing wholesale production, we manufacture packaging according to your required order size.</p>
                        </div>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-low-moq.png') }}" alt="Small order of custom boxes" width="666" height="375" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--green">
                        <h3 class="hv-why-card__title">Customization Without Standard-Size Restrictions</h3>
                        <p class="hv-why-card__text">Choose your own dimensions, shape, opening style, artwork and finishes. We manufacture packaging around your requirements, giving you control over the structure as well as its appearance.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/custom-sizes-and-designs-transparent.png') }}" alt="Custom box sizes and designs" width="800" height="600" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--skin">
                        <h3 class="hv-why-card__title">Cost-Efficient Packaging</h3>
                        <p class="hv-why-card__text">As a direct manufacturer, we help you control costs through suitable material selection, practical structural designs and appropriate printing methods. Your packaging should meet your requirements without unnecessary production expenses.</p>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/fast-production-management.png') }}" alt="Efficient packaging production" width="258" height="208" loading="lazy"></span>
                    </div>
                    <div class="hv-why-card hv-why-card--yellow hv-why-card--wide">
                        <div class="hv-why-card__copy">
                            <h3 class="hv-why-card__title">Packaging Experts Who Understand Your Product</h3>
                            <p class="hv-why-card__text">Our experienced team helps you make informed decisions about box construction, material thickness, printing and product fit. We consider how your packaging will be assembled, displayed and handled before recommending a structure.</p>
                        </div>
                        <span class="hv-why-card__img"><img src="{{ asset('uploads/why-customer-service.png') }}" alt="Packaging specialist ready to help" width="800" height="450" loading="lazy"></span>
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
                <h2 class="hv-h2 hv-center">From Your First Idea to the Finished Box</h2>

                <div class="hv-process__grid">
                    <div class="hv-cycle hv-cycle--4">
                        <svg class="hv-cycle__lines" viewBox="0 0 548 498" preserveAspectRatio="none" aria-hidden="true">
                            <polygon points="274,62 463,249 274,436 85,249" fill="none" stroke="#FB8500" stroke-width="3"/>
                        </svg>
                        <div class="hv-step hv-step--1"><span class="hv-step__num">01</span><h3>Tell Us What You Need</h3></div>
                        <div class="hv-step hv-step--2"><span class="hv-step__num">02</span><h3>Receive Your Personalized Quote</h3></div>
                        <div class="hv-step hv-step--3"><span class="hv-step__num">03</span><h3>Approve Your Packaging Design</h3></div>
                        <div class="hv-step hv-step--4"><span class="hv-step__num">04</span><h3>We Manufacture and Deliver</h3></div>
                    </div>

                    <div class="hv-process__copy">
                        <p class="hv-process__intro">Ordering custom packaging shouldn't require technical knowledge or complicated design software. Our team handles the manufacturing details while keeping you involved in the decisions that matter.</p>
                        <div class="hv-process__point">
                            <h4>01. Tell Us What You Need</h4>
                            <p>Share your product dimensions, preferred box style, design ideas and required quantity. Our packaging specialists will help you work through the available options.</p>
                        </div>
                        <div class="hv-process__point">
                            <h4>02. Receive Your Personalized Quote</h4>
                            <p>Get a quotation based on your chosen material, printing, structure and finishing requirements, without additional die-cutting or graphic design support charges.</p>
                        </div>
                        <div class="hv-process__point">
                            <h4>03. Approve Your Packaging Design</h4>
                            <p>Work with our graphic team to finalize your artwork, dimensions and structural details. Review your packaging specifications before production begins.</p>
                        </div>
                        <div class="hv-process__point">
                            <h4>04. We Manufacture and Deliver</h4>
                            <p>Once approved, your boxes move into manufacturing according to the agreed specifications. We arrange free delivery of your finished packaging.</p>
                        </div>
                        <div class="hv-process__cta">
                            <a href="/request-quote/" class="hv-btn hv-btn--orange hv-btn--serif">Start Your Packaging Project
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
                    <p class="hv-finish__text">Small details can make a considerable difference to the appearance of a box. Choose a smooth matte surface, textured lettering or metallic accents to complement your artwork and product positioning.</p>
                    <a href="/request-quote/" class="hv-btn hv-btn--orange hv-btn--serif">Get a Free Quote
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
                <div class="hv-finish__mosaic">
                    <div class="hv-finish__col">
                        <figure><img src="{{ asset('uploads/matte-lamination.webp') }}" alt="Matte Lamination finish on a custom box" loading="lazy"><figcaption><strong>Matte Lamination</strong></figcaption></figure>
                        <figure><img src="{{ asset('uploads/gloss-lamination.webp') }}" alt="Gloss Lamination finish on a custom box" loading="lazy"><figcaption><strong>Gloss Lamination</strong></figcaption></figure>
                        <figure><img src="{{ asset('uploads/soft-touch-lamination.webp') }}" alt="Soft-Touch Lamination finish on a custom box" loading="lazy"><figcaption><strong>Soft-Touch Lamination</strong></figcaption></figure>
                    </div>
                    <div class="hv-finish__col hv-finish__col--tall">
                        <figure><img src="{{ asset('uploads/addon-gold-foil.webp') }}" alt="Foil Stamping finish on a custom box" loading="lazy"><figcaption><strong>Foil Stamping</strong></figcaption></figure>
                        <figure><img src="{{ asset('uploads/Spot-Gloss-UV.webp') }}" alt="Spot UV finish on a custom box" loading="lazy"><figcaption><strong>Spot UV</strong></figcaption></figure>
                    </div>
                    <div class="hv-finish__col">
                        <figure><img src="{{ asset('uploads/embossing.webp') }}" alt="Embossing finish on a custom box" loading="lazy"><figcaption><strong>Embossing</strong></figcaption></figure>
                        <figure><img src="{{ asset('uploads/debossing.webp') }}" alt="Debossing finish on a custom box" loading="lazy"><figcaption><strong>Debossing</strong></figcaption></figure>
                        <figure><img src="{{ asset('uploads/window-patch.webp') }}" alt="Custom Die-Cutting finish on a custom box" loading="lazy"><figcaption><strong>Custom Die-Cutting</strong></figcaption></figure>
                    </div>
                </div>
            </div>
        </section>

        @include('components.home.testimonials')
        @include('components.home.quote')
        @include('components.content')
        @include('components.home.faq')
        @include('components.blogs')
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

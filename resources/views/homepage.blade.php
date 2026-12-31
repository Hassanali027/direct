<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $pageMeta = \App\Helpers\SeoMetadata::forStatic('home', $settings['meta_title'] ?? null, $settings['meta_description'] ?? null);
    @endphp
    <link rel="icon" href="{{ \App\Helpers\ImageAssets::url('images/favicon-direct-custom-boxes.png') }}" type="image/png">
    @include('components.canonical', $pageMeta)
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageMeta['title'] }}</title>
    <meta name="description" content="{{ $pageMeta['metaDescription'] }}">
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
    <link rel="preload" as="image" imagesrcset="{{ \App\Helpers\ImageAssets::srcset($preloadHeroPath) }}" imagesizes="(max-width: 992px) 90vw, 46vw" href="{{ \App\Helpers\ImageAssets::url($preloadHeroPath) }}?v={{ @filemtime(public_path($preloadHeroPath)) ?: 1 }}" fetchpriority="high">
    <style>*{margin:0;padding:0;box-sizing:border-box}body,html{overflow-x:clip;width:100%}body{font-family:'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;background-color:#FFFDF7;color:#000}.home-page,.home-page>section{width:100%;max-width:100%;overflow-x:clip}</style>
    <link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/home-v2.css') }}?v={{ @filemtime(public_path('css/home-v2.css')) ?: 1 }}">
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

        @include('components.home.stats')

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
                                <img src="{{ \App\Helpers\ImageAssets::url($cImg) }}" alt="{{ $cat['title'] }}" width="300" height="326" loading="lazy"
                                    onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='https://placehold.co/300x326/eeeeee/555555?text={{ urlencode($cat['title']) }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($cImg), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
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
                <h2 class="hv-h2 hv-center">Custom Packaging Made Around Your Business</h2>
                <p class="hv-lead hv-center">With 10 years of manufacturing experience, we create custom packaging around your product, artwork, order quantity and budget. Work directly with our manufacturing team from initial design to finished boxes.</p>

                <div class="hv-why__grid">
                    <div class="hv-why-card hv-why-card--mist">
                        <h3 class="hv-why-card__title">Made to Your Exact Dimensions</h3>
                        <p class="hv-why-card__text">We manufacture boxes to your required dimensions, giving your products the right fit without unnecessary packaging space.</p>
                        <span class="hv-why-card__img"><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-approved-custom-sizes-and-designs.webp') }}" alt="Custom box sizes and designs" width="1397" height="1126" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-approved-custom-sizes-and-designs.webp'), '(max-width: 768px) 90vw, 340px', true, true, false) !!}></span>
                    </div>
                    <div class="hv-why-card hv-why-card--light-teal">
                        <h3 class="hv-why-card__title">Minimum Order of 50 Units</h3>
                        <p class="hv-why-card__text">Start with just 50 boxes and scale up as your business grows. Larger orders can lower the cost per box by spreading setup costs across more units.</p>
                        <span class="hv-why-card__img"><img src="{{ \App\Helpers\ImageAssets::url('uploads/why-low-moq.png') }}" alt="Small order of custom boxes" width="666" height="375" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/why-low-moq.png'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}></span>
                    </div>
                    <div class="hv-why-card hv-why-card--blue hv-why-card--wide">
                        <div class="hv-why-card__copy">
                            <h3 class="hv-why-card__title">Clear Manufacturer-Direct Pricing</h3>
                            <p class="hv-why-card__text">Your quotation includes the agreed printing, die-cutting and delivery costs, with no additional die-cutting charges.</p>
                        </div>
                        <span class="hv-why-card__img"><img src="{{ \App\Helpers\ImageAssets::url('uploads/why-premium-materials.png') }}" alt="Box and packaging material samples" width="1397" height="1126" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/why-premium-materials.png'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}></span>
                    </div>
                    <div class="hv-why-card hv-why-card--green">
                        <h3 class="hv-why-card__title">Free Design Support and Digital Proofs</h3>
                        <p class="hv-why-card__text">Share your logo, artwork or design idea. Our graphic designers prepare the print layout and digital proof for your approval before production begins.</p>
                        <span class="hv-why-card__img"><img src="{{ \App\Helpers\ImageAssets::url('uploads/why-design-support.png') }}" alt="Packaging designer preparing box artwork" width="1397" height="1126" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/why-design-support.png'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}></span>
                    </div>
                    <div class="hv-why-card hv-why-card--skin">
                        <h3 class="hv-why-card__title">Three Turnaround Options</h3>
                        <p class="hv-why-card__text">Choose the schedule that suits your business: rush in 4–6 business days, standard in 8–12 business days, or economy for bulk orders in 22–26 business days.</p>
                        <span class="hv-why-card__img"><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-approved-fast-production-management.webp') }}" alt="Clock showing production turnaround" width="1397" height="1126" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-approved-fast-production-management.webp'), '(max-width: 768px) 90vw, 340px', true, true, false) !!}></span>
                    </div>
                    <div class="hv-why-card hv-why-card--yellow hv-why-card--wide">
                        <div class="hv-why-card__copy">
                            <h3 class="hv-why-card__title">180-Day Returns</h3>
                            <p class="hv-why-card__text">If you need to return an eligible order, you have 180 days to request a replacement or refund. A return label is included, with no restocking fee. See our Refund and Exchange Policy for details.</p>
                        </div>
                        <span class="hv-why-card__img"><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-approved-customer-service.webp') }}" alt="Support specialist ready to help with returns" width="1254" height="1254" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-approved-customer-service.webp'), '(max-width: 768px) 90vw, 340px', true, true, false) !!}></span>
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
                                <img src="{{ \App\Helpers\ImageAssets::url($pImg) }}" alt="{{ !empty($prod['alt_text']) ? $prod['alt_text'] : $prod['title'] }}" width="232" height="232" loading="lazy"
                                    onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='https://placehold.co/232x232/eeeeee/555555?text={{ urlencode($prod['title']) }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($pImg), '(max-width: 768px) 50vw, 232px', true, true, false) !!}>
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
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-matte.webp') }}" alt="Matte Lamination finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-matte.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Matte Lamination</strong></figcaption></figure>
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-gloss-v2.webp') }}" alt="Gloss Lamination finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-gloss-v2.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Gloss Lamination</strong></figcaption></figure>
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-soft-touch.webp') }}" alt="Soft-Touch Lamination finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-soft-touch.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Soft-Touch Lamination</strong></figcaption></figure>
                    </div>
                    <div class="hv-finish__col hv-finish__col--tall">
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-foil.webp') }}" alt="Foil Stamping finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-foil.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Foil Stamping</strong></figcaption></figure>
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-spot-uv.webp') }}" alt="Spot UV finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-spot-uv.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Spot UV</strong></figcaption></figure>
                    </div>
                    <div class="hv-finish__col">
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-emboss.webp') }}" alt="Embossing finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-emboss.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Embossing</strong></figcaption></figure>
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-deboss.webp') }}" alt="Debossing finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-deboss.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Debossing</strong></figcaption></figure>
                        <figure><img src="{{ \App\Helpers\ImageAssets::url('uploads/window-patch.webp') }}" alt="Custom Die-Cutting finish on a custom box" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/window-patch.webp'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}><figcaption><strong>Custom Die-Cutting</strong></figcaption></figure>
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

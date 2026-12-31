@include('components.htmlboilerplate', [
    'title' => $category['meta_title'] ?? ($category['title'] ?? 'Custom Packaging'),
    'metaDescription' => $category['meta_description'] ?? '',
    'metaKeywords' => $category['meta_keywords'] ?? '',
    'robots' => $category['robots'] ?? 'index,follow',
    'schema' => $category['schema'] ?? '',
    'homeDesign' => true,
])

    @include('components.header')

    <main class="home-page">
        @include('components.home.category-hero')
        @include('components.home.stats')

        @include('components.logo')

        {{-- ═════════ PRODUCTS OF THIS CATEGORY ═════════ --}}
        @if (!empty($products))
        <section class="hv-products">
            <div class="hv-wrap">
                <h2 class="hv-h2 hv-center">Explore Our {{ $category['title'] ?? 'Custom Packaging Boxes' }}</h2>
                <p class="hv-lead hv-center">Specialized structural packaging solutions engineered for maximum impact and
                    protection.</p>

                <div id="category-products" class="hv-products__grid">
                    @foreach ($products as $p)
                        @php
                            $pImg = '';
                            $pGalleryRaw = [];
                            if (!empty($p['images'])) {
                                $pGalleryRaw = is_string($p['images'])
                                    ? (json_decode($p['images'], true) ?:
                                    [])
                                    : (array) $p['images'];
                            }
                            
                            if (!empty($p['image'])) {
                                $pImg = $p['image'];
                            } else {
                                if (!empty($pGalleryRaw) && count($pGalleryRaw) > 0) {
                                    $pImg = $pGalleryRaw[0];
                                } else {
                                    $pImg = 'uploads/Gift-Boxes.webp';
                                }
                            }
                            
                            $pHoverImg = '';
                            if (!empty($p['hover_image'])) {
                                $pHoverImg = $p['hover_image'];
                            } elseif (count($pGalleryRaw) > 1) {
                                $pHoverImg = $pGalleryRaw[1];
                            } elseif (count($pGalleryRaw) > 0 && $pImg != $pGalleryRaw[0]) {
                                $pHoverImg = $pGalleryRaw[0];
                            } else {
                                $pHoverImg = $pImg;
                            }

                            $pImg = \Illuminate\Support\Str::startsWith($pImg, ['storage/', 'uploads/', 'images/'])
                                ? $pImg
                                : 'storage/' . $pImg;
                                
                            $pHoverImg = \Illuminate\Support\Str::startsWith($pHoverImg, ['storage/', 'uploads/', 'images/'])
                                ? $pHoverImg
                                : 'storage/' . $pHoverImg;

                            $pSlug = $p['slug'] ?? \Illuminate\Support\Str::slug($p['title']);
                        @endphp
                        <a href="{{ url('/' . $pSlug) }}/" class="hv-product">
                            <span class="hv-product__img">
                                <img src="{{ \App\Helpers\ImageAssets::url($pImg) }}?v={{ @filemtime(public_path($pImg)) ?: 1 }}" alt="{{ !empty($p['alt_text']) ? $p['alt_text'] : $p['title'] }}" width="292" height="292" loading="lazy"
                                    onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='https://placehold.co/284x322/dddddd/555555?text={{ urlencode($p['title']) }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($pImg), '(max-width: 768px) 50vw, 292px', true, true, false) !!}>
                                @if ($pHoverImg && $pHoverImg !== $pImg)
                                    <img src="{{ \App\Helpers\ImageAssets::url($pHoverImg) }}?v={{ @filemtime(public_path($pHoverImg)) ?: 1 }}" alt="" class="hv-product__hover" width="292" height="292" loading="lazy" fetchpriority="low"
                                        onerror="this.remove()" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($pHoverImg), '(max-width: 768px) 50vw, 292px', true, true, false) !!}>
                                @endif
                            </span>
                            <span class="hv-product__title">{{ $p['title'] }}</span>
                        </a>
                    @endforeach
                </div>
                <div class="hv-products__more" hidden>
                    <button class="hv-btn hv-btn--orange" type="button" aria-controls="category-products">Load More</button>
                </div>
                <script>
                    (() => {
                        const grid = document.getElementById('category-products');
                        const controls = grid.nextElementSibling;
                        const button = controls.querySelector('button');
                        const cards = Array.from(grid.children);
                        const narrow = window.matchMedia('(max-width: 768px)');
                        let batches = 1;

                        function update() {
                            const columns = narrow.matches ? 2 : 4;
                            const limit = batches * 4 * columns;
                            cards.forEach((card, index) => { card.hidden = index >= limit; });
                            controls.hidden = cards.length <= limit;
                        }

                        button.addEventListener('click', () => {
                            const firstNew = cards.find(card => card.hidden);
                            batches++;
                            update();
                            if (firstNew) firstNew.focus({ preventScroll: true });
                        });
                        narrow.addEventListener('change', update);
                        update();
                    })();
                </script>
            </div>
        </section>
        @endif

        @include('components.home.testimonials')
        @include('components.home.quote', [
            'quoteSource' => !empty($category['title']) ? 'Category Page - ' . $category['title'] : 'Category Page',
        ])
        @include('components.content')
        @include('components.home.faq', ['settings' => ['faqs' => $faqs ?? []]])
    </main>

    @include('components.footer')
</body>

</html>

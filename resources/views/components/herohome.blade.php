@php
    $isCategory = !empty($is_category) || isset($category) || (!request()->is('/') && !empty($settings));
@endphp
<style>
    .category-hero-wrapper {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background: var(--header-gradient, linear-gradient(278.74deg, #216374 0.2%, #0F4C5C 44.25%, #0B3C49 88.3%));
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .hero-bg-lines {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 1;
    }

    .category-hero-wrapper::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        pointer-events: none;
        z-index: 0;
    }

    /* Diagonal artwork from the Figma hero. The image sits above this layer. */
    .hero-line {
        position: absolute;
        width: 450px;
        height: 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        transform-origin: left center;
        /* CSS uses the opposite visual direction to Figma's exported angle. */
        transform: rotate(52.86deg);
        top: 103px;
        pointer-events: none;
        z-index: 1;
    }
    .hero-line-1 { left: calc(50% - 720px + 345px); }
    .hero-line-2 { left: calc(50% - 720px + 422px); top: 104px; }
    .hero-line-3 { left: calc(50% - 720px + 499px); top: 104px; }
    .hero-line-4 { left: calc(50% - 720px + 576px); top: 104px; }
    .hero-line-5 { left: calc(50% - 720px + 653px); top: 104px; }
    .hero-line-6 { left: calc(50% - 720px + 730px); top: 104px; }

    .hero-section {
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 40px 55px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        position: relative;
        z-index: 2;
        box-sizing: border-box;
    }

    .hero-content {
        flex: 1 1 500px;
        max-width: 540px;
        position: relative;
        z-index: 2;
        padding-top: 0;
        padding-bottom: 0;
    }



    .hero-title {
        font-family: 'Open Sans', sans-serif;
        font-weight: 800;
        font-size:32px;
        line-height: 50px;
        letter-spacing: 0%;
       
        color: #fff;
        margin-bottom: 14px;
        overflow-wrap: break-word;
    }

    .hero-title .highlight {
        color: #FB8500;
    }

    .hero-description {
        text-align: justify;
        font-family: 'DM Sans', sans-serif;
        font-size: 16px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.9);
        max-width: 510px;
        margin-bottom: 32px;
        font-weight: 300;
    }

    .hero-btn {
        display: inline-block;
        background: #fff;
        font-family: 'DM Sans', sans-serif;
        color: var(--primary-color, #0F4C5C);
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 700;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s, color 0.3s, transform 0.2s;
    }

    .hero-btn:hover {
        background: var(--secondary-color, #E7F0F2);
        transform: translateY(-2px);
    }

    .hero-image-wrapper {
        position: relative;
        flex: 1 1 580px;
        max-width: 620px;
        width: 100%;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        z-index: 3;
    }

    /* Category condition: image container width becomes 456px */
    .hero-image-wrapper.is-category-image,
    .category-hero-wrapper.is-category-hero .hero-image-wrapper {
        flex: 0 0 456px;
        max-width: 456px;
        width: 456px;
    }

    .hero-image-wrapper img {
        width: 100%;
        max-width: 100%;
        height: auto;
        aspect-ratio: 1208 / 832;
        max-height: 400px;
        border-radius: 16px;
        box-shadow: none;
        background-color: transparent;
        object-fit: contain;
        object-position: center right;
    }

    .hero-image-wrapper.is-category-image img,
    .category-hero-wrapper.is-category-hero .hero-image-wrapper img {
        max-width: 456px;
    }

    @media (max-width: 1500px) and (min-width: 993px) {
        .hero-section {
            gap: 24px;
        }
        .hero-image-wrapper {
            max-width: 580px;
        }
        .hero-image-wrapper.is-category-image,
        .category-hero-wrapper.is-category-hero .hero-image-wrapper {
            flex: 0 0 456px;
            max-width: 456px;
            width: 456px;
        }
        .hero-image-wrapper img {
            max-width: 100%;
            height: auto;
            aspect-ratio: auto;
        }
    }

    @media (max-width: 992px) {
        .hero-line {
            display: none;
        }

        .category-hero-wrapper {
            overflow: hidden;
        }

        .hero-section {
       
            flex-direction: column;
            display: flex;
            padding: 30px 20px 24px !important;
            text-align: left;
            gap: 20px;
            align-items: flex-start;
        }

        .hero-content {
            max-width: 100%;
            padding-top: 0;
            padding-bottom: 0;
            flex: 0 0 auto;
            width: 100%;
        }

        .hero-title {
            font-size: 32px;
            line-height: 1.3;
        }

        .hero-description {
            margin-bottom: 16px;
        }

        .hero-image-wrapper {
            position: relative;
            right: auto;
            top: auto;
            bottom: auto;
            justify-content: center;
            align-items: flex-end;
            width: 100%;
            flex: 0 0 auto;
            min-height: 0;
            overflow: visible;
            margin-top: 0;
        }

        .hero-image-wrapper.is-category-image,
        .category-hero-wrapper.is-category-hero .hero-image-wrapper {
            flex: 0 0 auto;
            max-width: 100%;
            width: 100%;
        }

        .hero-image-wrapper img {
            width: 100%;
            height: auto;
            max-width: 100%;
            max-height: 280px;
            aspect-ratio: 1208 / 832;
            object-fit: contain;
            object-position: center bottom;
            display: block;
        }

        /* Category page: restore original image size */
        .category-hero-wrapper.is-category-hero .hero-image-wrapper img,
        .hero-image-wrapper.is-category-image img {
            max-width: 450px;
            max-height: 456px;
        }
    }

    @media (max-width: 576px) {

        .hero-section {
            padding: 24px 16px 20px !important;
            gap: 16px;
        }

        .hero-title {
            font-size: 29px !important;
            line-height: 1.3;
            word-wrap: break-word;
        }

        .hero-description {
            font-size: 13px;
            margin-bottom: 14px;
        }

        .hero-image-wrapper {
            margin-top: 0;
        }

        .hero-image-wrapper img {
            max-height: 220px;
        }

        /* Category page: restore original image size at mobile */
        .category-hero-wrapper.is-category-hero .hero-image-wrapper img,
        .hero-image-wrapper.is-category-image img {
            max-width: 450px;
            max-height: 456px;
        }

    }

    @media (min-width: 577px) and (max-width: 768px) {
        .hero-section {
            padding-left: 20px;
            padding-right: 20px;
        }
    }
</style>

<!-- Hero Banner with gradient -->
<div class="category-hero-wrapper {{ $isCategory ? 'is-category-hero' : '' }}">
    <div class="hero-bg-lines">
        <div class="hero-line hero-line-1" aria-hidden="true"></div>
        <div class="hero-line hero-line-2" aria-hidden="true"></div>
        <div class="hero-line hero-line-3" aria-hidden="true"></div>
        <div class="hero-line hero-line-4" aria-hidden="true"></div>
        <div class="hero-line hero-line-5" aria-hidden="true"></div>
        <div class="hero-line hero-line-6" aria-hidden="true"></div>
    </div>


    <section class="hero-section">

        <div class="hero-content">
            @if(!request()->is('/'))
            <style>
                .hero-breadcrumb {
                    display: block;
                    text-align: left;
                    margin-bottom: 14px;
                    font-family: 'Open Sans', sans-serif;
                    font-size: 14px;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                    color: rgba(255, 255, 255, 0.8);
                }
                .hero-breadcrumb a {
                    color: inherit;
                    text-decoration: none;
                }
                .hero-breadcrumb a:hover {
                    color: #fff;
                    text-decoration: none;
                }
                @media (max-width: 768px) {
                    .hero-breadcrumb {
                        display: none !important;
                    }
                }
            </style>
            @php
                $catId = $settings['id'] ?? ($category['id'] ?? 0);
                $parentCatName = '';
                $parentCatUrl = '';
                if ($catId) {
                    $parentId = \Illuminate\Support\Facades\DB::table('admin_categories')->where('id', $catId)->value('parent_id');
                    if ($parentId) {
                        $parentCat = \Illuminate\Support\Facades\DB::table('admin_categories')->where('id', $parentId)->first();
                        if ($parentCat) {
                            $parentCatName = strtoupper($parentCat->title);
                            // Menu groups have no page, so their name shows without a link
                            $parentCatUrl = in_array($parentCat->slug, \App\Models\AdminCategory::GROUP_SLUGS, true)
                                ? ''
                                : url('/' . ($parentCat->slug ?? \Illuminate\Support\Str::slug($parentCat->title))) . '/';
                        }
                    }
                }
            @endphp
            <div class="hero-breadcrumb">
                <a href="/">HOME</a> / @if($parentCatName)@if($parentCatUrl)<a href="{{ $parentCatUrl }}">{{ $parentCatName }}</a>@else<span>{{ $parentCatName }}</span>@endif / @endif<strong>{{ !empty($settings['title']) ? strtoupper($settings['title']) : (!empty($category['title']) ? strtoupper($category['title']) : 'CATEGORY') }}</strong>
            </div>
            @endif
            <h1 class="hero-title">
                {!! !empty($settings['hero_title']) ? $settings['hero_title'] : 'CUSTOM <span class="highlight">COSMETIC</span><br>PACKAGING BOXES' !!}
            </h1>

            <p class="hero-description">
                {{ !empty($settings['hero_description']) ? $settings['hero_description'] : 'Crafted for prestige brands, our bespoke luxury boxes merge structural integrity with tactile sophistication. Redefining the unboxing experience through heritage craftsmanship and modern minimalism.' }}
            </p>

            <a href="/request-quote/" class="hero-btn">Get Instant Quote</a>
        </div>

        <div class="hero-image-wrapper {{ $isCategory ? 'is-category-image' : '' }}">
            @php
                $hImg = !empty($settings['hero_image']) ? $settings['hero_image'] : (!empty($category['hero_image']) ? $category['hero_image'] : 'uploads/Home-Banner.webp');
                $hImgPath = \Illuminate\Support\Str::startsWith($hImg, ['storage/', 'uploads/', 'images/']) ? $hImg : 'storage/' . $hImg;
            @endphp
            <img src="{{ \App\Helpers\ImageAssets::url($hImgPath) }}?v={{ @filemtime(public_path($hImgPath)) ?: 1 }}" alt="{{ strip_tags($settings['hero_title'] ?? ($category['hero_title'] ?? 'Custom Rigid Packaging Boxes')) }}" width="1208" height="832" fetchpriority="high" onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ \App\Helpers\ImageAssets::url('uploads/Home-Banner.webp') }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($hImgPath), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
        </div>
    </section>
</div>

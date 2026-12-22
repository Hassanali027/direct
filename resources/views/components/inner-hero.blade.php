@php
    $breadcrumb = 'ABOUT US';
    $subTitle = 'ABOUT US';
    $mainTitle = 'More Than Boxes,<br><span class="gold-text">We Build Experiences.</span>';
    $description = "At Direct Custom Boxes, we believe packaging is more than protection <br class=\"desktop-br\"> it's the first impression, the unboxing moment, and the story <br class=\"desktop-br\"> behind every brand.";

    $isWhyChooseUs = ($page ?? null) === 'whyChooseUs';

    if ($isWhyChooseUs) {
        $breadcrumb = 'WHY CHOOSE US';
        $subTitle = 'WHY CHOOSE US';
        $description = 'From premium materials to precision craftsmanship, every box is designed to protect your products, strengthen your brand, and create unforgettable unboxing experiences.';
        $desktopBg = \App\Helpers\ImageAssets::url('uploads/dcb-approved-why-choose-us-desktop.webp');
        $mobileBg  = \App\Helpers\ImageAssets::url('uploads/dcb-approved-why-choose-us-mobile.webp');
    } else {
        $desktopBg = \App\Helpers\ImageAssets::url('uploads/dcb-approved-about-us-desktop.webp');
        $mobileBg  = \App\Helpers\ImageAssets::url('uploads/dcb-approved-why-choose-us-mobile.webp');
    }
@endphp

<link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/dcb-approved-images.css') }}?v={{ filemtime(public_path('css/dcb-approved-images.css')) }}">

<style>
    .inner-hero-section {
        background-color: #0F4C5C;

        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        position: relative;
        color: #FFFFFF;
        font-family: 'Open Sans', sans-serif;
        width: 100%;
    }

    .inner-hero-section * {
        box-sizing: border-box;
    }

    .inner-hero-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 48px 55px;
        min-height: 460px;
        display: flex;
        align-items: center;
    }

    .inner-hero-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
    }

    .inner-hero-breadcrumb {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 20px;
        color: #FFFFFF;
        text-align:left !important
    }

    .inner-hero-breadcrumb span {
        color: #ffffff;
        font-weight: 700;
    }

    .inner-hero-subtitle {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 15px;
        text-transform: uppercase;
        color: #ffffff;
    }

    .inner-hero-title {
        font-size: 42px;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 20px;
        color: #ffffff;
    }

    .inner-hero-title span.gold-text {
        color: #FB8500;
    }

    .inner-hero-desc {
        font-size: 16px;
        line-height: 1.6;
        color: #f0f0f0;
    }

    @media (max-width: 768px) {

        .inner-hero-section {
            background-image: none !important;
            background: #0B3C49;
        }
        
        .inner-hero-container {

            background-position: bottom center !important;
            background-size: 100% auto !important;
            background-repeat: no-repeat;
            padding: 40px 24px 65vw 24px;
            min-height: 0;
            align-items: flex-start;
        }

        .inner-hero-title {
            font-size: 32px;
        }

        .inner-hero-content {
            text-align: left;
            margin: 0;
        }

        .inner-hero-desc {
            text-align: center;
            margin-bottom:30px;
        }

        br.desktop-br {
            display: none;
        }

        .inner-hero-breadcrumb {
            display: none;
        }
    }

    @media (min-width: 1101px) and (max-width: 1450px) {
        .inner-hero-section {
            background-position: 54% center;
        }

        .inner-hero-container {
            min-height: 420px;
            padding-left: 42px;
            padding-right: 42px;
        }

        .inner-hero-content {
            max-width: 610px;
        }
    }
</style>

<section class="inner-hero-section dcb-approved-hero">
    <picture class="dcb-banner-art" aria-hidden="true">
        <source media="(max-width: 768px)" srcset="{{ \App\Helpers\ImageAssets::srcset($mobileBg) }}" sizes="100vw" width="1024" height="1536">
        <img src="{{ $desktopBg }}" alt="" width="2172" height="724" fetchpriority="high" decoding="async" {!! \App\Helpers\ImageAssets::attributes($desktopBg, '100vw', true, true, false) !!}>
    </picture>
    <div class="inner-hero-container">
        <div class="inner-hero-content">

            <div class="inner-hero-breadcrumb">
                HOME / <span>{{ $breadcrumb }}</span>
            </div>

            @if (isset($page) && $page == 'whyChooseUs')
                <h1 class="inner-hero-title">
                    More Than Packaging,<br>
                    <span class="gold-text">We Deliver Confidence.</span>
                </h1>
            @else
                <h1 class="inner-hero-title">{!! $mainTitle !!}</h1>
            @endif

            <p class="inner-hero-desc">{!! $description !!}</p>

        </div>
    </div>
</section>

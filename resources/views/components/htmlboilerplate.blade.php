<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $title = isset($title) ? \App\Helpers\SeoMetadata::text($title) : null;
        $metaDescription = isset($metaDescription) ? \App\Helpers\SeoMetadata::text($metaDescription) : null;
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if (!empty($preloadHeroDesktop) && !empty($preloadHeroMobile))
        <link rel="preload" as="image" media="(min-width: 769px)" href="{{ \App\Helpers\ImageAssets::url($preloadHeroDesktop) }}" imagesrcset="{{ \App\Helpers\ImageAssets::srcset($preloadHeroDesktop) }}" imagesizes="100vw" fetchpriority="high">
        <link rel="preload" as="image" media="(max-width: 768px)" href="{{ \App\Helpers\ImageAssets::url($preloadHeroMobile) }}" imagesrcset="{{ \App\Helpers\ImageAssets::srcset($preloadHeroMobile) }}" imagesizes="100vw" fetchpriority="high">
    @endif
    <link rel="icon" href="{{ \App\Helpers\ImageAssets::url('images/favicon-direct-custom-boxes.png') }}" type="image/png">
    @include('components.canonical')
    <title>{{ $title ?? '' }}</title>
    @if(!empty($metaDescription))
        <meta name="description" content="{{ $metaDescription }}">
    @endif
    @if(!empty($metaKeywords))
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    @if(!empty($robots))
        <meta name="robots" content="{{ $robots }}">
    @endif
    @if(!empty($homeDesign))
    {{-- Pages in the home page design: same fonts, base styles and stylesheet as homepage.blade.php --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Open+Sans:wght@300;400;600;700;800;900&family=Inter:wght@400;500;600;700&display={{ !empty($stableFonts) ? 'optional' : 'swap' }}">
    <style>*{margin:0;padding:0;box-sizing:border-box}body,html{overflow-x:clip;width:100%}body{font-family:'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;background-color:#FFFDF7;color:#000}.home-page,.home-page>section{width:100%;max-width:100%;overflow-x:clip}</style>
    <link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/home-v2.css') }}?v={{ @filemtime(public_path('css/home-v2.css')) ?: 1 }}">
    @else
    <!-- Import Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Open+Sans:wght@300;400;600;700;800;900&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Open+Sans:wght@300;400;600;700;800;900&family=Inter:wght@400;500;600&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Open+Sans:wght@300;400;600;700;800;900&family=Inter:wght@400;500;600&display=swap">
    </noscript>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            overflow-x: clip;
            width: 100%;
        }

        body {
            font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--background-color);
            color: #000000;
            line-height: 1.6;
        }

        p {
            font-family: 'DM Sans', sans-serif;
            color: var(--section-text-color);
            font-size: 16px;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Open Sans', sans-serif;
            color: var(--section-text-color);
            font-size: 24px;
        }

        /* Shared content boundary: keep every page section aligned to header. */
        main > section > [class*="container"],
        main > section > [class*="inner"] {
            width: 100% !important;
            max-width: 1280px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: 55px !important;
            padding-right: 55px !important;
            box-sizing: border-box !important;
            min-width: 0;
        }

        @media (max-width: 768px) {
            main > section > [class*="container"],
            main > section > [class*="inner"] {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }
        }

        @media (max-width: 480px) {
            main > section > [class*="container"],
            main > section > [class*="inner"] {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }
        }
    </style>
    @endif
    @stack('page-styles')
</head>
<body class="{{ !empty($homeDesign) ? 'home-v2' : '' }}">

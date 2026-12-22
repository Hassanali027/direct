@php
    $canonicalPath = trim(request()->path(), '/');
    if ($canonicalPath === '') {
        $canonicalUrl = rtrim(url('/'), '/');
    } elseif (strtolower($canonicalPath) === 'sitemap.xml') {
        $canonicalUrl = rtrim(url('/sitemap.xml'), '/');
    } else {
        $canonicalUrl = rtrim(url('/' . $canonicalPath), '/') . '/';
    }

    $siteMetaName = 'Direct Custom Boxes';
    $pageAuthorName = $siteMetaName;
    if (!empty($blog ?? null)) {
        $schemaBlogMeta = (array) $blog;
        $pageAuthorName = trim((string) ($schemaBlogMeta['joined_author_name'] ?? $schemaBlogMeta['author_name'] ?? '')) ?: $siteMetaName;
    } elseif (!empty($author ?? null)) {
        $schemaAuthorMeta = (array) $author;
        $pageAuthorName = trim((string) ($schemaAuthorMeta['title'] ?? '')) ?: $siteMetaName;
    }

    $socialRecord = !empty($blog ?? null) ? (array) $blog : (!empty($product ?? null) ? (array) $product : (!empty($category ?? null) ? (array) $category : []));
    $socialTitle = trim((string) ($title ?? $socialRecord['meta_title'] ?? $socialRecord['title'] ?? ($author['title'] ?? null) ?? $siteMetaName)) ?: $siteMetaName;
    $socialDescriptionSource = $metaDescription ?? $socialRecord['meta_description'] ?? $socialRecord['excerpt'] ?? $socialRecord['description'] ?? $socialRecord['content'] ?? '';
    $socialDescription = preg_replace('/\s+/', ' ', trim(strip_tags(html_entity_decode((string) $socialDescriptionSource))));
    $socialDescription = $socialDescription ?: 'Custom rigid boxes and premium packaging solutions from Direct Custom Boxes.';
    $socialImagePath = $socialRecord['image'] ?? $socialRecord['hero_image'] ?? $socialRecord['banner_image'] ?? 'uploads/Home-Banner.webp';
    $socialImage = \Illuminate\Support\Str::startsWith($socialImagePath, ['http://', 'https://'])
        ? $socialImagePath
        : \App\Helpers\ImageAssets::url(ltrim($socialImagePath, '/'));
    $socialType = !empty($blog ?? null) ? 'article' : 'website';
@endphp
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta name="theme-color" content="#0F4C5C">
<meta name="author" content="{{ $pageAuthorName }}">
<meta name="publisher" content="{{ $siteMetaName }}">
<meta property="og:type" content="{{ $socialType }}">
<meta property="og:site_name" content="{{ $siteMetaName }}">
<meta property="og:title" content="{{ $socialTitle }}">
<meta property="og:description" content="{{ $socialDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $socialImage }}">
<meta property="og:image:alt" content="{{ $socialTitle }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $socialTitle }}">
<meta name="twitter:description" content="{{ $socialDescription }}">
<meta name="twitter:image" content="{{ $socialImage }}">
<!-- Google Search Console ownership verification -->
<meta name="google-site-verification" content="RI5_TgiyTBDMEZU66ukfA5N8sFiQYCEV_tyQyCGScNE" />
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-5VLT0GNXMD"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-5VLT0GNXMD');
</script>
<script>
    if (window.location.pathname === '/public' || window.location.pathname.startsWith('/public/')) {
        window.history.replaceState(
            null,
            document.title,
            (window.location.pathname.replace(/^\/public(?=\/|$)/, '') || '/')
                + window.location.search
                + window.location.hash
        );
    }
</script>
@include('components.schemas')
<link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/footer.css') }}?v={{ @filemtime(public_path('css/footer.css')) ?: 1 }}">
<style>
    .sr-only {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
    }
    /* Keep paragraph copy consistent across all public pages on desktop. */
    @media (min-width: 769px) {
        p {
            font-size: 16px !important;
        }
    }

    @media (max-width: 768px) {
        p {
            font-size: 16px !important;
        }
    }
</style>

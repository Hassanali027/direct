{{--
    Category page hero, in the home page design with a breadcrumb and one button.
    Title, description and image come from the category's admin fields.
--}}
@php
    $chName = $category['title'] ?? 'Category';
    $chTitle = !empty($category['hero_title']) ? $category['hero_title'] : e('Custom ' . $chName);
    $chText = !empty($category['hero_description'])
        ? $category['hero_description']
        : 'Crafted for prestige brands, our bespoke luxury boxes merge structural integrity with tactile sophistication. Redefining the unboxing experience through heritage craftsmanship and modern minimalism.';
    $chImg = ($category['hero_image'] ?? '') ?: (($category['image'] ?? '') ?: 'uploads/Home-Banner.webp');
    $chImgPath = \Illuminate\Support\Str::startsWith($chImg, ['storage/', 'uploads/', 'images/']) ? $chImg : 'storage/' . $chImg;
    $chParent = !empty($category['parent_id'])
        ? \Illuminate\Support\Facades\DB::table('admin_categories')->where('id', $category['parent_id'])->first()
        : null;
    // Menu groups (Box by Industry / Material / Style) have no page, so they show without a link
    $chParentHasPage = $chParent && !in_array($chParent->slug, \App\Models\AdminCategory::GROUP_SLUGS, true);
@endphp
<section class="hv-hero hv-hero--category">
    <div class="hv-wrap hv-hero__grid">
        <div class="hv-hero__copy">
            <nav class="hv-crumbs" aria-label="Breadcrumb">
                <ol>
                    <li><a href="/">Home</a></li>
                    @if ($chParent)
                        <li>@if ($chParentHasPage)<a href="{{ url('/' . $chParent->slug) }}/">{{ $chParent->title }}</a>@else<span>{{ $chParent->title }}</span>@endif</li>
                    @endif
                    <li aria-current="page">{{ $chName }}</li>
                </ol>
            </nav>
            <h1 class="hv-hero__title">{!! $chTitle !!}</h1>
            <p class="hv-hero__text">{{ $chText }}</p>
            <div class="hv-hero__btns">
                <a href="/request-quote/" class="hv-btn hv-btn--orange hv-btn--lg">Get a Free Quote</a>
            </div>
        </div>
        <div class="hv-hero__img">
            <img src="{{ \App\Helpers\ImageAssets::url($chImgPath) }}?v={{ @filemtime(public_path($chImgPath)) ?: 1 }}"
                alt="{{ strip_tags(html_entity_decode($chTitle)) }}" fetchpriority="high"
                onerror="this.onerror=null;this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ \App\Helpers\ImageAssets::url('uploads/Home-Banner.webp') }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($chImgPath), '(max-width: 992px) 90vw, 46vw', false, false, false) !!}>
        </div>
    </div>
</section>

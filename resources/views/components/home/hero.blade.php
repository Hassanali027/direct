{{--
    Home page hero (new design). Title, description and image still come from
    the admin panel (Homepage Settings → hero_title, hero_description, hero_image).
    Category pages use components/home/category-hero.
--}}
@php
    $heroTitle = !empty($settings['hero_title']) ? $settings['hero_title'] : 'Custom Boxes &amp; Packaging For Your Brand';
    $heroText = !empty($settings['hero_description'])
        ? $settings['hero_description']
        : 'Crafted for prestige brands, our bespoke luxury boxes merge structural integrity with tactile sophistication. Redefining the unboxing experience through heritage craftsmanship and modern minimalism.';
    $heroImg = !empty($settings['hero_image']) ? $settings['hero_image'] : 'uploads/Home-Banner.webp';
    $heroImgPath = \Illuminate\Support\Str::startsWith($heroImg, ['storage/', 'uploads/', 'images/']) ? $heroImg : 'storage/' . $heroImg;
@endphp
<section class="hv-hero">
    <div class="hv-wrap hv-hero__grid">
        <div class="hv-hero__copy">
            <h1 class="hv-hero__title">{!! $heroTitle !!}</h1>
            <p class="hv-hero__text">{{ $heroText }}</p>
            <div class="hv-hero__btns">
                <a href="/request-quote/" class="hv-btn hv-btn--orange hv-btn--lg">Get a Free Quote</a>
                <a href="/contact-us/" class="hv-btn hv-btn--white hv-btn--lg">Talk to Our Experts</a>
            </div>
        </div>
        <div class="hv-hero__img">
            <img src="{{ \App\Helpers\ImageAssets::url($heroImgPath) }}?v={{ @filemtime(public_path($heroImgPath)) ?: 1 }}"
                alt="{{ strip_tags(html_entity_decode($heroTitle)) }}" fetchpriority="high"
                onerror="this.onerror=null;this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ \App\Helpers\ImageAssets::url('uploads/Home-Banner.webp') }}'" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($heroImgPath), '(max-width: 992px) 90vw, 46vw', false, false, false) !!}>
        </div>
    </div>
</section>

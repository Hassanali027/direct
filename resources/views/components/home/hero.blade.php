{{--
    Home page hero (new design). Title, description and image still come from
    the admin panel (Homepage Settings → hero_title, hero_description, hero_image).
    Category pages keep using components/herohome.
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
                <a href="/request-quote/" class="hv-btn hv-btn--orange hv-btn--lg">Request a Custom Quote</a>
                <a href="{{ url('/box-by-style') }}/" class="hv-btn hv-btn--white hv-btn--lg">Choose Your Styles</a>
            </div>
        </div>
        <div class="hv-hero__img">
            <img src="{{ asset($heroImgPath) }}?v={{ @filemtime(public_path($heroImgPath)) ?: 1 }}"
                alt="{{ strip_tags(html_entity_decode($heroTitle)) }}" width="1208" height="832" fetchpriority="high"
                onerror="this.onerror=null;this.src='{{ asset('uploads/Home-Banner.webp') }}'">
        </div>
    </div>
</section>

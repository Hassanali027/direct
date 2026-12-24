{{--
    Request a Quote page. The form is the home page quote form
    (components/home/quote), so both pages always show the same one.
    Also shown by /search when nothing matches: the search text is then
    preselected as the product.
--}}
@include('components.htmlboilerplate', [
    'title' => 'Get Instant Quote',
    'metaDescription' => 'Request your free custom quote for luxury rigid packaging boxes. Fast estimates & high quality custom boxes.',
    'homeDesign' => true,
])

    @include('components.header')

    @php
        $fromSearch = request()->boolean('from_search');
        $wantedProduct = old('box_style', request('box_style', ''));
        $wantedProduct = is_string($wantedProduct) ? $wantedProduct : '';
    @endphp

    <main class="home-page">
        <section class="hv-quote-hero">
            <div class="hv-wrap">
                <nav class="hv-crumbs" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li aria-current="page">Get Instant Quote</li>
                    </ol>
                </nav>
                <h1 class="hv-hero__title">Request Your Free Custom Quote</h1>
                <p class="hv-hero__text">Fill in the details below and receive a tailored estimate within minutes. No steps, just straightforward.</p>
            </div>
        </section>

        @if (session('success'))
            <div class="hv-wrap"><p class="hv-quote__success" role="status">{{ session('success') }}</p></div>
        @endif

        @include('components.home.quote', [
            'quoteSource' => $fromSearch ? 'Search Page' : 'Request a Quote Page',
            'quoteProduct' => $wantedProduct,
            'quoteSearched' => $fromSearch ? $wantedProduct : '',
        ])

        <section class="hv-quote-info">
            <div class="hv-wrap hv-quote-info__grid">
                <div class="hv-quote-info__card">
                    <h2 class="hv-h3">Why Request a Quote?</h2>
                    <p>No obligation. No pressure. Just a detailed proposal that helps you make an informed decision backed by 500+ successful brand partnerships.</p>
                </div>

                <div class="hv-quote-info__card">
                    <h2 class="hv-h3">What Happens Next</h2>
                    <ol>
                        <li>We review your request within 4 business hours.</li>
                        <li>A dedicated packaging specialist reaches out to clarify details.</li>
                        <li>You receive a tailored quote with 3D mockups within 24 hours.</li>
                        <li>We ship a complimentary sample kit for your evaluation.</li>
                    </ol>
                </div>

                @if (!empty($siteSettings['company_phone']) || !empty($siteSettings['company_email']))
                    <div class="hv-quote-info__card">
                        <h2 class="hv-h3">Need Help Immediately?</h2>
                        @if (!empty($siteSettings['company_phone']))
                            <p><a href="tel:{{ $siteSettings['company_phone'] }}">{{ $siteSettings['company_phone'] }}</a></p>
                        @endif
                        @if (!empty($siteSettings['company_email']))
                            <p><a href="mailto:{{ $siteSettings['company_email'] }}">{{ $siteSettings['company_email'] }}</a></p>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </main>

    @include('components.footer')
</body>

</html>

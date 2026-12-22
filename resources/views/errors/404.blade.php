{{-- Shown for every address that does not exist, including the three menu groups
     (Box by Industry / Material / Style) that have no page of their own. --}}
@php
    $nfCategories = collect($navCategories ?? [])->filter(fn ($c) => !empty($c['parent_id']))->take(8);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, follow">
    <meta name="theme-color" content="#0F4C5C">
    <title>Page Not Found | Direct Custom Boxes</title>
    <link rel="icon" href="{{ \App\Helpers\ImageAssets::url('images/favicon-direct-custom-boxes.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap">
    <style>*{margin:0;padding:0;box-sizing:border-box}body,html{overflow-x:clip;width:100%}body{font-family:'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;background-color:#FFFDF7;color:#000}</style>
    {{-- components/canonical is left out on purpose: an error page needs no canonical link or schema --}}
    <link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/footer.css') }}?v={{ @filemtime(public_path('css/footer.css')) ?: 1 }}">
    <link rel="stylesheet" href="{{ \App\Helpers\ImageAssets::url('css/home-v2.css') }}?v={{ @filemtime(public_path('css/home-v2.css')) ?: 1 }}">
    <style>
        .sr-only { position: absolute !important; width: 1px !important; height: 1px !important; margin: -1px !important; padding: 0 !important; overflow: hidden !important; clip: rect(0, 0, 0, 0) !important; white-space: nowrap !important; border: 0 !important; }
        p { font-size: 16px !important; }
        .nf { padding: 64px 0 72px; text-align: center; }
        .nf__code {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            font-family: var(--hv-serif) !important;
            font-size: 150px;
            font-weight: 700;
            line-height: 1;
            color: var(--hv-teal);
        }
        .nf__code span { font-family: inherit !important; }
        .nf__code svg { width: 138px; height: 138px; }
        .nf__title {
            margin: 26px 0 12px;
            font-family: var(--hv-serif) !important;
            font-size: 36px;
            font-weight: 700;
            line-height: 1.2;
            color: var(--hv-ink);
        }
        .nf__text { max-width: 540px; margin: 0 auto 30px; line-height: 1.65; color: #444; }
        .nf__btns { display: flex; justify-content: center; flex-wrap: wrap; gap: 14px; }
        .home-v2 .nf__home { border: 1.5px solid var(--hv-teal); }
        .nf__cats { margin-top: 52px; padding-top: 36px; border-top: 1px solid #E6E3DA; }
        .nf__cats h2 { margin-bottom: 18px; font-size: 18px; font-weight: 600; color: var(--hv-ink); }
        .nf__cats ul { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; list-style: none; }
        .nf__cats a {
            display: block;
            padding: 11px 20px;
            border: 1px solid #C9D6D9;
            border-radius: 999px;
            background: #fff;
            color: var(--hv-teal);
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: background-color .2s, color .2s;
        }
        .nf__cats a:hover, .nf__cats a:focus-visible { background: var(--hv-teal); color: #fff; }
        @media (max-width: 768px) {
            .nf { padding: 40px 0 48px; }
            .nf__code { gap: 8px; font-size: 96px; }
            .nf__code svg { width: 90px; height: 90px; }
            .nf__title { font-size: 28px; }
            .nf__btns .hv-btn { width: 100%; }
            .nf__cats { margin-top: 38px; padding-top: 28px; }
            .nf__cats ul { gap: 10px; }
            .nf__cats a { padding: 10px 16px; font-size: 14px; }
        }
    </style>
</head>

<body class="home-v2">
    @include('components.header')

    <main class="home-page">
        <section class="nf">
            <div class="hv-wrap">
                {{-- The zero is an open, empty box --}}
                <div class="nf__code" role="img" aria-label="404">
                    <span aria-hidden="true">4</span>
                    <svg viewBox="0 0 120 120" aria-hidden="true" fill="none" stroke-linejoin="round">
                        <path d="M60 52 18 36v48l42 18z" fill="#0F4C5C"/>
                        <path d="m60 52 42-16v48l-42 18z" fill="#0B3C49"/>
                        <path d="m60 20 42 16-42 16-42-16z" fill="#E7F0F2"/>
                        <path d="M18 36 60 52 46 68 4 51z" fill="#FB8500"/>
                        <path d="m102 36-42 16 14 16 42-17z" fill="#FB8500"/>
                        <path d="m18 36 42-16-12-13L8 22z" fill="#FFB35C"/>
                        <path d="M102 36 60 20 72 7l40 15z" fill="#FFB35C"/>
                    </svg>
                    <span aria-hidden="true">4</span>
                </div>
                <h1 class="nf__title">This Box Is Empty</h1>
                <p class="nf__text">The page you are looking for does not exist or has been removed. Head back to the home page or pick a box category below.</p>
                <div class="nf__btns">
                    <a href="/" class="hv-btn hv-btn--orange">Back to Home</a>
                    <a href="/request-quote/" class="hv-btn hv-btn--white nf__home">Get a Free Quote</a>
                </div>

                @if ($nfCategories->isNotEmpty())
                    <nav class="nf__cats" aria-labelledby="nfCatsTitle">
                        <h2 id="nfCatsTitle">Browse our box categories</h2>
                        <ul>
                            @foreach ($nfCategories as $cat)
                                <li><a href="{{ url('/' . $cat['slug']) }}/">{{ $cat['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                @endif
            </div>
        </section>
    </main>

    @include('components.footer')
</body>

</html>

<style>
    /* ─────────────────────────────────────────
       BLOGS / INSIGHTS SECTION
    ───────────────────────────────────────── */
    .blogs-section {
        background: var(--background-color, #FFFDF7);
        padding: 35px 0;
        font-family: 'DM Sans', sans-serif;
    }

    .blogs-container {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 100px;
    }

    .blogs-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 40px;
    }

    .blogs-header-text {
        max-width: 800px;
    }

    .blogs-title {
        font-family: 'Open Sans', sans-serif;
        font-size: 32px;
        font-weight: 700;
        color: var(--section-text-color, #111);
        margin-bottom: 12px;
    }

    .blogs-subtitle {
        font-size: 16px;
        color: #444;
        line-height: 1.5;
    }

    .view-all-blogs-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-color, #0F4C5C);
        color: #fff;
        font-weight: 700;
        font-size: 16px;
        padding: 12px 28px;
        border-radius: 4px;
        text-decoration: none;
        transition: background 0.3s;
        border: none;
        white-space: nowrap;
    }

    .view-all-blogs-btn:hover {
        background: #0B3C49;
        color: #fff;
    }

    .mobile-btn-wrap {
        display: none;
    }

    .blog-dots {
        display: none;
    }

    .blogs-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .blog-card {
        background: #fff;
        border: 1px solid #EAEAEA;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: box-shadow 0.3s, transform 0.3s;
        position: relative;
        -webkit-tap-highlight-color: transparent;
    }

    .blog-card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        transform: translateY(-4px);
    }

    .blog-card__image-container {
        width: 100%;
        aspect-ratio: 1.9 / 1;
        overflow: hidden;
        background-color: #F5F5F5;
        border-bottom: 1px solid #EAEAEA;
    }

    .blog-card__image {
        width: 100%;
        height: 100%;
        aspect-ratio: 1.9 / 1;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .blog-card:hover .blog-card__image {
        transform: scale(1.05);
    }

    .blog-card__content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .blog-card__meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #666;
        margin-bottom: 14px;
    }

    .blog-card__title {
        font-family: 'Open Sans', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #111;
        line-height: 1.3;
        margin-bottom: 12px;
        text-decoration: none;
        transition: color 0.3s;
    }

    .blog-card__title::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 1;
        -webkit-tap-highlight-color: transparent;
    }

    .blog-card a {
        -webkit-tap-highlight-color: transparent;
    }

    .blog-card:hover .blog-card__title {
        color: var(--primary-color, #0F4C5C);
    }

    .blog-card__desc {
        font-size: 14px;
        color: var(--section-text-color);
        line-height: 1.6;
        margin-bottom: 24px;
        flex: 1;
    }

    .blog-card__author {
        color: var(--section-text-color);
        font-weight: 500;
    }

    .blog-card__date {
        color: var(--section-text-color);
    }

    .blog-card__readmore {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 15px;
        font-weight: 700;
        color: var(--primary-color, #0F4C5C);
        text-decoration: none;
        transition: color 0.3s;
        position: relative;
        z-index: 2;
    }

    .blog-card:hover .blog-card__readmore {
        color: var(--primary-color, #0F4C5C);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .blogs-container {
            padding: 0 5%;
        }
    }

    @media (max-width: 992px) {
        .blogs-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .blogs-section {
            padding: 0px 0;
        }

        .blogs-container {
            padding: 0 16px 25px;
        }

        .blogs-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 24px;
            gap: 10px;
        }

        .blogs-header-text {
            text-align: center;
        }

        .blogs-title {
            font-size: 24px;
            text-align: center;
            margin-bottom: 8px;
        }

        .blogs-subtitle {
            font-size: 14px;
            text-align: center;
            line-height: 1.45;
        }

        .desktop-btn {
            display: none !important;
        }

        .blogs-grid {
            display: flex !important;
            overflow-x: auto !important;
            scroll-snap-type: x mandatory !important;
            gap: 16px !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
            scroll-behavior: smooth;
        }

        .blogs-grid::-webkit-scrollbar {
            display: none !important;
        }

        .blog-card {
            flex: 0 0 100% !important;
            min-width: 100% !important;
            scroll-snap-align: center !important;
            border-radius: 16px !important;
        }

        .blog-card:hover {
            box-shadow: none !important;
        }

        .blog-card__image-container {
            width: 100% !important;
            aspect-ratio: 1.9 / 1 !important;
            height: auto !important;
            overflow: hidden !important;
            border-bottom: 1px solid #EAEAEA !important;
        }

        .blog-card__image {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            max-width: 100% !important;
            max-height: none !important;
            aspect-ratio: 1.9 / 1 !important;
            object-fit: cover !important;
            margin: 0 !important;
            padding: 0 !important;
            border-bottom: 0;
        }

        .blog-card__content {
            padding: 18px 16px 20px;
        }

        .blog-card__title {
            font-size: 18px;
        }

        .blog-card__desc {
            font-size: 13.5px;
            margin-bottom: 18px;
        }

        .blog-dots {
            display: flex !important;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
        }

        .blog-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 1.5px solid #0F4C5C;
            background: transparent;
            cursor: pointer;
            transition: background 0.3s, border-color 0.3s;
        }

        .blog-dot.active {
            background: #0F4C5C;
        }

        .mobile-btn-wrap {
            display: flex !important;
            justify-content: center;
            margin-top: 24px;
        }

        .mobile-btn {
            min-width: 200px;
            height: 46px;
            font-size: 15px;
            border-radius: 4px;
        }
    }
</style>

@if(isset($recentBlogs) && count($recentBlogs) > 0)
<section class="blogs-section">
    <div class="blogs-container">

        <div class="blogs-header">
            <div class="blogs-header-text">
                <span class="blogs-title" style="display: block;">Practical Packaging Advice From People Who Make Boxes</span>
                <p class="blogs-subtitle">Explore our packaging guides for useful information about materials, printing methods, box structures, artwork preparation and production costs. Make informed decisions before placing your next packaging order.</p>
            </div>
            <a href="/blog/" class="view-all-blogs-btn desktop-btn">Explore Our Packaging Guides</a>
        </div>

        <div class="blogs-grid" id="blogsGrid">
            @if(isset($recentBlogs) && count($recentBlogs) > 0)
                @foreach($recentBlogs->take(3) as $blog)
                    @php
                        $bTitle = $blog->title ?? 'Sustainable Packaging Trends For 2026';
                        $bAuthor = $blog->author_name ?? null;
                        $authorSlug = $blog->author_slug ?? null;
                        
                        if (!$bAuthor) {
                            $defaultAuthor = \Illuminate\Support\Facades\DB::table('admin_authors')->first();
                            if ($defaultAuthor) {
                                $bAuthor = $defaultAuthor->title;
                                $authorSlug = $defaultAuthor->slug;
                            }
                        }
                        
                        $bAuthor = $bAuthor ?: 'Joe Danley';
                        $authorSlug = $authorSlug ?: \Illuminate\Support\Str::slug($bAuthor);

                        $bDate = !empty($blog->publish_date) ? date('M d, Y', strtotime($blog->publish_date)) : (!empty($blog->created_at) ? date('M d, Y', strtotime($blog->created_at)) : 'Nov 15, 2024');
                        $bExcerpt = $blog->excerpt ?? 'Explore how eco-friendly rigid boxes are transforming luxury packaging with sustainable';
                        $bSlug = $blog->slug ?? 'blog-detail';
                        $bImg = !empty($blog->image) ? \App\Helpers\ImageAssets::url($blog->image) : \App\Helpers\ImageAssets::url('uploads/industry-custom-luxury-box.jfif');
                        $bUrl = url('/blog/' . $bSlug) . '/';
                    @endphp
                    <article class="blog-card" onclick="window.location.href='{{ $bUrl }}';" style="cursor: pointer;">
                        <div class="blog-card__image-container">
                            <img src="{{ $bImg }}" alt="{{ $bTitle }}" class="blog-card__image" onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='https://placehold.co/400x240/dddddd/555555?text=Blog+Image'" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes($bImg, '(max-width: 768px) 100vw, 640px', false, false, false) !!}>
                        </div>
                        <div class="blog-card__content">
                            <div class="blog-card__meta">
                                <a href="{{ url('/author/' . $authorSlug) }}/" class="blog-card__author" style="color:inherit;text-decoration:none;z-index:2;position:relative;" onclick="event.stopPropagation();">{{ $bAuthor }}</a>
                                <span class="blog-card__date">{{ $bDate }}</span>
                            </div>
                            <a href="{{ $bUrl }}" class="blog-card__title" onclick="event.stopPropagation();">{{ $bTitle }}</a>
                            <p class="blog-card__desc">{{ Str::limit(html_entity_decode(html_entity_decode(strip_tags($bExcerpt))), 90) }}</p>
                            <div>
                                <a href="{{ $bUrl }}" class="blog-card__readmore" onclick="event.stopPropagation();">
                                    Read More
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <!-- Card 1 Fallback -->
                <article class="blog-card">
                    <div class="blog-card__image-container">
                        <img src="{{ \App\Helpers\ImageAssets::url('uploads/industry-custom-luxury-box.jfif') }}" alt="Sustainable Packaging Trends" class="blog-card__image" onerror="this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='https://placehold.co/400x240/dddddd/555555?text=Blog+Image'" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/industry-custom-luxury-box.jfif'), '(max-width: 768px) 100vw, 640px', false, false, false) !!}>
                    </div>
                    <div class="blog-card__content">
                        <div class="blog-card__meta">
                            <span class="blog-card__author">Joe Danley</span>
                            <span class="blog-card__date">Nov 15, 2024</span>
                        </div>
                        <a href="{{ url('/blog-detail') }}/" class="blog-card__title">Sustainable Packaging Trends For 2026</a>
                        <p class="blog-card__desc">Explore how eco-friendly rigid boxes are transforming luxury packaging with sustainable</p>
                        <div>
                            <a href="{{ url('/blog-detail') }}/" class="blog-card__readmore">
                                Read More
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endif
        </div>

        <!-- Mobile Pagination Dots -->
        <div class="blog-dots" id="blogDots">
            @if(isset($recentBlogs) && count($recentBlogs) > 0)
                @foreach($recentBlogs->take(3) as $i => $b)
                    <span class="blog-dot {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}"></span>
                @endforeach
            @else
                <span class="blog-dot active" data-index="0"></span>
            @endif
        </div>

        <!-- Mobile View All Blogs Button -->
        <div class="mobile-btn-wrap">
            <a href="/blog/" class="view-all-blogs-btn mobile-btn">Explore Our Packaging Guides</a>
        </div>

    </div>
</section>

<script>
    (function () {
        var grid = document.getElementById('blogsGrid');
        var dots = document.querySelectorAll('#blogDots .blog-dot');
        if (!grid || !dots.length) return;

        grid.addEventListener('scroll', function () {
            var cardWidth = grid.offsetWidth;
            if (!cardWidth) return;
            var index = Math.round(grid.scrollLeft / cardWidth);
            dots.forEach(function (dot, i) {
                if (i === index) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        });

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                var cardWidth = grid.offsetWidth;
                grid.scrollTo({ left: i * cardWidth, behavior: 'smooth' });
            });
        });
    })();
</script>
@endif

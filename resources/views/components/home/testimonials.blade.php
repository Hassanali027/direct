{{-- Home page testimonials (new design). Same review text as components/testimonal.
     The round pictures show our boxes, not the reviewers. --}}
@php
    $hvReviews = [
        ['name' => 'Olivia Bennett', 'role' => 'Product Manager', 'company' => 'Lumera Skincare', 'img' => 'uploads/Maganetic-Closure-Boxes.webp',
         'text' => 'We wanted premium-looking packaging without a premium price. The team was very helpful and guided us on materials and dimensions. Highly recommended.'],
        ['name' => 'Daniel Carter', 'role' => 'Founder', 'company' => 'North & Vale', 'img' => 'uploads/Collapsible-Rigid-Boxes.webp',
         'text' => 'The boxes are sturdy, close smoothly and show all our branding beautifully. We will definitely order again.'],
        ['name' => 'Sophia Reynolds', 'role' => 'Creative Director', 'company' => 'Elara Fragrances', 'img' => 'uploads/Gift-Boxes.webp',
         'text' => 'I asked for rush delivery and they made it happen. The custom printing and premium finishing added real value to our pieces, and the team was professional throughout.'],
        ['name' => 'Ethan Brooks', 'role' => 'Operations Manager', 'company' => 'Cedar & Finch Gifts', 'img' => 'uploads/CardBoard-Boxes.webp',
         'text' => 'Delivery was fast and the printing was flawless. Our customers love the premium unboxing experience.'],
    ];
@endphp
<section class="hv-reviews">
    <div class="hv-wrap">
        <h2 class="hv-h2 hv-center">Good Packaging. Lasting Business Relationships.</h2>
        <p class="hv-lead hv-center hv-lead--narrow">Discover what businesses say about working with DirectCustomBoxes, from their initial packaging requirements to the finished product.</p>

        <div class="hv-reviews__viewport">
            <div class="hv-reviews__track" data-hv-reviews>
                @foreach ($hvReviews as $review)
                    <article class="hv-review">
                        <p class="hv-review__brand">
                            <svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><path fill="#4A5361" d="M0 0h10L0 10zM0 16 16 0h8L0 24zM0 32 32 0v8L8 32zM16 32 32 16v8l-8 8zM32 32h-2l2-2z"/></svg>
                            {{ $review['company'] }}
                        </p>
                        <p class="hv-review__stars" aria-label="5 out of 5 stars">
                            @for ($i = 0; $i < 5; $i++)
                                <svg viewBox="0 0 24 24" width="17" height="17" aria-hidden="true"><path fill="#00B67A" d="M12 1.5l2.6 7.6H22l-6.2 4.6 2.4 7.8L12 16.7l-6.2 4.8 2.4-7.8L2 9.1h7.4z"/></svg>
                            @endfor
                        </p>
                        <p class="hv-review__text">{{ $review['text'] }}</p>
                        <div class="hv-review__author">
                            <img src="{{ \App\Helpers\ImageAssets::url($review['img']) }}" alt="" width="64" height="64" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url($review['img']), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
                            <div>
                                <p class="hv-review__name">{{ $review['name'] }}</p>
                                <p class="hv-review__role">{{ $review['role'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="hv-reviews__dots" data-hv-review-dots role="tablist" aria-label="Testimonials"></div>
    </div>
</section>

<script>
    (function () {
        var track = document.querySelector('[data-hv-reviews]');
        var dotsBox = document.querySelector('[data-hv-review-dots]');
        if (!track || !dotsBox) return;
        var cards = Array.prototype.slice.call(track.children);
        var index = 0, timer = null;

        function perView() {
            if (window.innerWidth <= 768) return 1;
            if (window.innerWidth <= 1100) return 2;
            return 3;
        }
        function positions() { return Math.max(1, cards.length - perView() + 1); }

        function render() {
            var count = positions();
            if (index > count - 1) index = count - 1;
            dotsBox.innerHTML = '';
            for (var i = 0; i < count; i++) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'hv-reviews__dot' + (i === index ? ' is-active' : '');
                dot.setAttribute('aria-label', 'Show testimonials ' + (i + 1));
                dot.addEventListener('click', (function (n) { return function () { go(n); restart(); }; })(i));
                dotsBox.appendChild(dot);
            }
            dotsBox.style.display = count > 1 ? '' : 'none';
            go(index);
        }

        function go(n) {
            var count = positions();
            index = (n + count) % count;
            var card = cards[0];
            var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            track.style.transform = 'translateX(-' + (index * (card.getBoundingClientRect().width + gap)) + 'px)';
            var center = perView() === 3 ? index + 1 : -1;
            cards.forEach(function (c, i) { c.classList.toggle('is-center', i === center); });
            Array.prototype.forEach.call(dotsBox.children, function (d, i) { d.classList.toggle('is-active', i === index); });
        }

        function restart() {
            clearInterval(timer);
            if (positions() > 1) timer = setInterval(function () { go(index + 1); }, 5000);
        }

        render();
        restart();
        window.addEventListener('resize', function () { render(); restart(); });
    })();
</script>

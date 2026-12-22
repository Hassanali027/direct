{{-- Home page FAQ (new design). Questions still come from the admin panel (settings['faqs']). --}}
@php
    $hvFaqs = (($settings ?? [])['faqs'] ?? []) ?: [];
    $hvFaqs = is_array($hvFaqs) ? array_values(array_filter($hvFaqs, fn($f) => !empty($f['question']))) : [];
@endphp
@if (count($hvFaqs) > 0)
<section class="hv-faq">
    <div class="hv-wrap hv-faq__grid">
        <div class="hv-faq__img">
            <img src="{{ \App\Helpers\ImageAssets::url('uploads/dcb-update-faq.webp') }}" alt="Premium custom rigid boxes" width="480" height="514" loading="lazy" decoding="async" {!! \App\Helpers\ImageAssets::attributes(\App\Helpers\ImageAssets::url('uploads/dcb-update-faq.webp'), '(max-width: 768px) 100vw, 640px', true, true, false) !!}>
        </div>
        <div class="hv-faq__list">
            <h2 class="hv-h2">Frequently Asked Questions</h2>
            @foreach ($hvFaqs as $i => $faq)
                <div class="hv-faq__item{{ $i === 0 ? ' is-open' : '' }}">
                    <button type="button" class="hv-faq__q" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                        <span>{{ $faq['question'] }}</span>
                        <span class="hv-faq__sign" aria-hidden="true"></span>
                    </button>
                    <div class="hv-faq__a">
                        <p>{{ $faq['answer'] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.hv-faq__q').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('.hv-faq__item');
            var open = item.classList.contains('is-open');
            document.querySelectorAll('.hv-faq__item.is-open').forEach(function (other) {
                other.classList.remove('is-open');
                other.querySelector('.hv-faq__q').setAttribute('aria-expanded', 'false');
            });
            if (!open) {
                item.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });
</script>
@endif

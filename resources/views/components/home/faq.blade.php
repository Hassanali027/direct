{{-- The homepage and category pages share the admin-managed FAQ accordion. --}}
@php
    $hvFaqs = (($settings ?? [])['faqs'] ?? []) ?: [];
    $hvFaqs = is_array($hvFaqs) ? array_values(array_filter($hvFaqs, fn ($faq) => !empty($faq['question']))) : [];
@endphp
@if ($hvFaqs)
    @php
        $faqColumns = array_chunk($hvFaqs, (int) ceil(count($hvFaqs) / 2), true);
    @endphp
    <section class="hv-faq">
        <div class="hv-wrap hv-faq__list">
            <h2 class="hv-h2 hv-center">Frequently Asked Questions</h2>
            <div class="hv-faq__columns">
                @foreach ($faqColumns as $column)
                    <div class="hv-faq__column">
                        @foreach ($column as $i => $faq)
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
                @endforeach
            </div>
        </div>
    </section>

    @once
        <script>
            document.addEventListener('click', function (event) {
                const button = event.target.closest('.hv-faq .hv-faq__q');
                if (!button) return;

                const item = button.closest('.hv-faq__item');
                const open = item.classList.contains('is-open');
                button.closest('.hv-faq').querySelectorAll('.hv-faq__item.is-open').forEach(function (other) {
                    other.classList.remove('is-open');
                    other.querySelector('.hv-faq__q').setAttribute('aria-expanded', 'false');
                });
                if (!open) {
                    item.classList.add('is-open');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        </script>
    @endonce
@endif

@push('page-styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}?v={{ filemtime(public_path('css/about.css')) }}">
@endpush
@include('components.htmlboilerplate', ['homeDesign' => true, 'stableFonts' => true])
@include('components.header', ['stableFonts' => true])

<main class="about-page">
    <section class="about-split about-lead">
        <div>
            <small>About DirectCustomBoxes</small>
            <h1>A Packaging Manufacturer Built Around Your Brand</h1>
            <p>We are DirectCustomBoxes, a custom packaging manufacturer with 10 years of manufacturing experience. From the first design discussion to the finished boxes, we work with businesses to create packaging that fits their products, reflects their identity and meets their commercial needs.</p>
            <p>Whether you are introducing your first product or managing packaging for an established range, our team brings together structural customization, material selection, graphic design and printing to make the ordering process straightforward.</p>
            <div class="actions">
                <a class="hv-btn hv-btn--orange" href="/request-quote/">Get a Free Quote ↗</a>
                <a href="/contact-us/">Talk to Our Packaging Experts</a>
            </div>
        </div>
        <img src="{{ asset('images/about-packaging.webp') }}" width="1200" height="1200" alt="Direct Custom Boxes presentation boxes and perfume packaging" fetchpriority="high" decoding="async">
    </section>

    <section class="strip">
        <span>10 Years of Manufacturing Experience</span>
        <span>Starting at 50 Units</span>
        <span>Free Design Support</span>
        <span>Free Worldwide Shipping</span>
    </section>

    <section class="about-split">
        <div class="storyphoto">
            <img src="{{ asset('images/about-design.webp') }}" width="1200" height="1200" alt="A designer assembling a printed carton prototype" loading="lazy" decoding="async">
        </div>
        <div>
            <small>Our story</small>
            <h2>Why We Started DirectCustomBoxes</h2>
            <p>Founded by Flip Johns, DirectCustomBoxes is built around a simple idea: businesses should be able to order packaging made for their products, rather than adapt their products to standard packaging.</p>
            <p>A box may look impressive in a design file, but its success depends on how it works in practice. The dimensions must suit the product, the material must suit its intended use, and the artwork should look consistent when printed and assembled. These decisions can become complicated when a business has to coordinate them separately.</p>
            <p>Our approach brings those conversations together. We help customers understand the available structures, materials, printing methods and finishes before an order enters production. We want every business, from a growing independent brand to an established company, to have access to well-considered custom packaging without an unnecessarily complicated process.</p>
            <p>With a decade of manufacturing experience behind our work, our focus remains on dependable production, clear communication and packaging designed around the customer.</p>
        </div>
    </section>

    <section class="tinted">
        <h2 class="center">What We Work Towards</h2>
        <div class="about-grid">
            <article class="box">
                <h3>Our Mission</h3>
                <p>To make custom packaging accessible and practical for businesses of different sizes by providing suitable structures, thoughtful design, quality materials and clear manufacturing support.</p>
            </article>
            <article class="box">
                <h3>Our Vision</h3>
                <p>To become a trusted manufacturing partner for brands worldwide, known for reliable communication, consistent packaging and long-term customer relationships.</p>
            </article>
        </div>
    </section>

    <section class="packaging-range">
        <div class="center">
            <h2>Packaging for the Way Your Business Operates</h2>
            <p>Our packaging is made to order. We work with customers to select structures and materials suited to their product dimensions, intended presentation and order requirements.</p>
        </div>
        <div class="about-grid products">
            <a href="/retail-boxes/" class="hv-cat-card">
                <span class="hv-cat-card__img">
                    <img src="{{ asset('images/about-retail.webp') }}" width="880" height="880" alt="Printed skincare cartons and matching pump bottle" loading="lazy" decoding="async">
                </span>
                <div class="hv-cat-card__body">
                    <h3 class="hv-cat-card__title">
                        <span>Retail and Product Packaging</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </h3>
                    <p>Printed cartons and product boxes for businesses selling cosmetics, apparel, baked goods, accessories and other retail merchandise.</p>
                </div>
            </a>
            <a href="/rigid-boxes/" class="hv-cat-card">
                <span class="hv-cat-card__img">
                    <img src="{{ asset('images/about-rigid.webp') }}" width="880" height="880" alt="Rigid watch presentation box with a fitted insert" loading="lazy" decoding="async">
                </span>
                <div class="hv-cat-card__body">
                    <h3 class="hv-cat-card__title">
                        <span>Rigid and Presentation Boxes</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </h3>
                    <p>Structured packaging for premium product ranges, corporate gifts, jewelry and branded collections.</p>
                </div>
            </a>
            <a href="/corrugated-boxes/" class="hv-cat-card">
                <span class="hv-cat-card__img">
                    <img src="{{ asset('images/about-mailer.webp') }}" width="880" height="880" alt="Open kraft mailer with protective tissue paper" loading="lazy" decoding="async">
                </span>
                <div class="hv-cat-card__body">
                    <h3 class="hv-cat-card__title">
                        <span>E-Commerce and Corrugated Packaging</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </h3>
                    <p>Custom mailers and corrugated boxes designed around the requirements of online retail, order handling and distribution.</p>
                </div>
            </a>
            <a href="/display-boxes/" class="hv-cat-card">
                <span class="hv-cat-card__img">
                    <img src="{{ asset('images/about-display.webp') }}" width="880" height="880" alt="Countertop display box filled with packaged snack bars" loading="lazy" decoding="async">
                </span>
                <div class="hv-cat-card__body">
                    <h3 class="hv-cat-card__title">
                        <span>Displays and Packaging Accessories</span>
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </h3>
                    <p>Retail display boxes, sleeves, inserts, labels, stickers and bags to complement the way products are presented or packed.</p>
                </div>
            </a>
        </div>
        <div class="packaging-guide">
            <p>We also help customers choose suitable paperboard, kraft, corrugated board or rigid board and compatible printing or finishing options for each project. The choice depends on the actual packaging design, product and intended use.</p>
            <a class="hv-btn hv-btn--orange" href="/">Explore Our Custom Boxes ↗</a>
        </div>
    </section>

    <section class="about-split process tinted">
        <div>
            <small>Our process</small>
            <h2>From Your Requirements to the Finished Order</h2>
            <img src="{{ asset('images/about-printing.webp') }}" width="1200" height="675" alt="Printed carton sheets coming off a printing press" loading="lazy" decoding="async">
        </div>
        <ol class="steps">
            <li>
                <b>01</b>
                <h3>Understand your packaging needs</h3>
                <p>We begin with your product measurements, intended use, preferred box style, quantity and brand requirements.</p>
            </li>
            <li>
                <b>02</b>
                <h3>Develop the packaging specification</h3>
                <p>Our team discusses compatible materials, construction, artwork and finishing choices and prepares a quotation based on the selected specifications.</p>
            </li>
            <li>
                <b>03</b>
                <h3>Design and proof approval</h3>
                <p>Our graphic designers prepare the artwork on the packaging layout. We share a digital proof so you can review and approve the design before production begins.</p>
            </li>
            <li>
                <b>04</b>
                <h3>Manufacture and review</h3>
                <p>Following your approval, we manufacture the packaging according to the agreed design and requirements. We check the relevant specifications, print and assembly before dispatch.</p>
            </li>
            <li>
                <b>05</b>
                <h3>Deliver and support</h3>
                <p>We arrange free worldwide shipping and remain available to help with order-related questions, including repeat orders.</p>
            </li>
        </ol>
    </section>

    <section class="quality">
        <article>
            <img src="{{ asset('images/about-proof.webp') }}" width="1200" height="675" alt="Magnifier over a color proof and print registration strip" loading="lazy" decoding="async">
            <div>
                <h2>Quality Begins Before Printing</h2>
                <p>Good packaging requires more than an attractive design. It begins with selecting a suitable material, planning the dimensions and artwork correctly and making sure the structure can be produced according to the agreed specification.</p>
                <p>We review the print layout, material compatibility and assembly requirements as part of the manufacturing process. The approved artwork and product measurements provide a reference for the finished packaging. This helps customers maintain a consistent presentation when placing repeat orders.</p>
            </div>
        </article>
        <article>
            <img src="{{ asset('images/about-board.webp') }}" width="1120" height="630" alt="Corrugated kraft board and colored paperboard samples" loading="lazy" decoding="async">
            <div>
                <h2>Thoughtful Use of Materials</h2>
                <p>We encourage customers to select a material and structure that suit their product without adding unnecessary packaging. Paper-based options such as kraft and cardboard can be considered where appropriate. We also discuss how finishes, coatings and other components influence the overall material selection.</p>
                <p>Recyclability and environmental characteristics depend on the final construction and materials. Our team can discuss suitable options during your quotation.</p>
            </div>
        </article>
    </section>

    <section class="tinted">
        <h2 class="center">Practical Benefits of Working Directly With a Manufacturer</h2>
        <div class="about-grid perks">
            <article>
                <svg class="benefit-icon" viewBox="-5 -5 34 34" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 8l8-4 8 4v8l-8 4-8-4z M4 8l8 4 8-4 M12 12v8 M8 6l8 4"/>
                </svg>
                <h3>Custom Sizes and Structures</h3>
                <p>Boxes made to your approved dimensions and intended use.</p>
            </article>
            <article>
                <svg class="benefit-icon" viewBox="-5 -5 34 34" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 11h7v7H4z M13 11h7v7h-7z M8 3h8v6H8z"/>
                </svg>
                <h3>Minimum Order of 50 Units</h3>
                <p>Order from 50 units and scale up as your business grows.</p>
            </article>
            <article>
                <svg class="benefit-icon" viewBox="-5 -5 34 34" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 4h10v5 M11 20H4V4 M8 8h3 M8 12h3 M13 16l-1 4 4-1 5-5-3-3z M17 12l3 3"/>
                </svg>
                <h3>Free Design Support and Digital Proofs</h3>
                <p>Get free help preparing your artwork and review a digital proof before production.</p>
            </article>
            <article>
                <svg class="benefit-icon" viewBox="-5 -5 34 34" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 4h8l8 8-8 8-8-8z M8 8h.01"/>
                </svg>
                <h3>Manufacturer-Direct Pricing</h3>
                <p>Get a quote based on your box specifications, with no extra die-cutting fees.</p>
            </article>
            <article>
                <svg class="benefit-icon" viewBox="-5 -5 34 34" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h11v10H3z M14 10h4l3 4v2h-7 M3 10h4 M2 13h4 M7 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4z M18 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                </svg>
                <h3>Free Worldwide Shipping</h3>
                <p>Free worldwide shipping on custom packaging orders.</p>
            </article>
            <article>
                <svg class="benefit-icon" viewBox="-5 -5 34 34" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z M12 7v5l3 2"/>
                </svg>
                <h3>Three Turnaround Options</h3>
                <p>{{ \App\Support\DeliveryTimes::SUMMARY }}.</p>
            </article>
        </div>
        <div class="returns">
            <svg class="benefit-icon" viewBox="-5 -5 34 34" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 14v-2a9 9 0 0 1 18 0v2 M3 14h4v5H5a2 2 0 0 1-2-2z M21 14h-4v5h2a2 2 0 0 0 2-2z M17 19c0 2-2 2-5 2"/>
            </svg>
            <h3>Customer Support and 180-Day Returns</h3>
            <p>Get help with your order. Eligible orders include 180-day returns for a refund or replacement, with a return label and no restocking fee. See our <a href="https://directcustomboxes.com/return-policy/">Refund and Exchange Policy</a>.</p>
        </div>
    </section>

    <section class="about-split">
        <div>
            <small>Our customers</small>
            <h2>Built for Businesses at Every Stage</h2>
            <p>We work with independent businesses, online retailers, established brands and companies planning new product lines. Each has different packaging requirements: some need a smaller initial order to introduce a new collection, while others require repeat production across different sizes and artwork versions.</p>
            <p>Our goal is to understand those requirements, provide clear manufacturing options and help each business maintain a packaging identity that suits its products.</p>
        </div>
        <img src="{{ asset('images/about-collection.webp') }}" width="880" height="880" alt="Custom packaging for a range of retail products" loading="lazy" decoding="async">
    </section>
</main>

@include('components.footer')
</body>
</html>

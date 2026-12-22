@include('components.video-guide-styles')
<style>
    .sr-only {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
    }
    .quote-section {
        background: var(--primary-color);
        width: 100%;
        padding: 20px 0 54px;
        font-family: 'DM Sans', sans-serif;
        position: relative;
        overflow: hidden;
        margin-top: 20px;
    }
    
    /* Remove number input spinners */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] {
        -moz-appearance: textfield;
    }

    .quote-container {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 24px;
        box-sizing: border-box;
        display: flex;
        align-items: stretch;
        gap: 40px;
        position: relative;
        z-index: 2;
    }

    /* ── Left column: form card ── */
    .quote-form-card {
        width: 739px;
        min-height: 712px;
        flex-shrink: 0;
        background: #fff;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 46px 46px 46px 46px;
        box-sizing: border-box;
    }

    .quote-form-title {
        font-family: 'Open Sans', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: var(--section-text-color);
        text-align: center;
        margin-bottom: 28px;
    }

    /* Section labels */
    .form-section-label {
        font-family: 'Open Sans', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: var(--primary-color);
        margin-bottom: 10px;
        margin-top: 22px;
    }
    .form-section-label:first-of-type {
        margin-top: 0;
    }

    /* Input rows */
    .form-row {
        display: flex;
        gap: 12px;
        width: 100%;
        box-sizing: border-box;
    }

    .form-row input,
    .form-row select,
    .form-row textarea {
        flex: 1;
        min-width: 0;
        height: 44px;
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        padding: 0 14px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: #333;
        background: #FAFAFA;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
        appearance: none;
        -webkit-appearance: none;
        scroll-margin-top: 180px;
    }

    .form-row input::placeholder,
    .form-row textarea::placeholder {
        color: #AAAAAA;
    }
    .form-row input:focus,
    .form-row select:focus,
    .form-row textarea:focus {
        border-color: var(--primary-color);
        background: #fff;
    }

    /* Select with custom arrow */
    .select-wrapper {
        flex: 1;
        min-width: 0;
        position: relative;
    }

    .select-wrapper select {
        width: 100%;
        min-width: 0;
        height: 44px;
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        padding: 0 26px 0 11px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        text-overflow: ellipsis;
        color: #333;
        background: #FAFAFA;
        outline: none;
        cursor: pointer;
        transition: border-color 0.2s;
        box-sizing: border-box;
        appearance: none;
        -webkit-appearance: none;
        scroll-margin-top: 180px;
    }
    .select-wrapper select option:checked {
        background: var(--primary-color) linear-gradient(0deg, var(--primary-color) 0%, var(--primary-color) 100%);
        color: #fff;
    }
    .pref-input {
        width: 100%;
        min-width: 0;
        height: 44px;
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        padding: 0 14px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: #333;
        background: #FAFAFA;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
        scroll-margin-top: 180px;
    }
    .pref-input:focus {
        border-color: var(--primary-color);
        background: #fff;
    }
    .quote-file-control {
        width: 100%;
        min-width: 0;
        height: 44px;
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #666;
        background: #fafafa;
        font: 14px 'DM Sans', sans-serif;
        overflow: hidden;
    }
    .quote-file-control:hover {
        border-color: var(--primary-color);
        background: #fff;
    }
    .quote-file-label {
        min-width: 0;
        padding: 0 12px;
        overflow: hidden;
        color: #666;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .quote-file-button {
        align-self: stretch;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        padding: 0 14px;
        border-left: 1px solid var(--primary-color);
        background: var(--primary-color);
        color: #fff;
        font: 700 13px 'DM Sans', sans-serif;
        cursor: pointer;
    }
    .quote-file-button:hover {
        background: #0B3C49;
    }
    .quote-file-control input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .product-combobox-wrapper.is-open {
        z-index: 100;
    }
    .select-wrapper.product-combobox-wrapper::after {
        display: none;
    }
    .product-combobox-toggle {
        position: absolute;
        right: 1px;
        top: 1px;
        z-index: 3;
        width: 42px;
        height: 42px;
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }
    .product-combobox-toggle::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 14px;
        width: 9px;
        height: 9px;
        border-right: 2px solid #666;
        border-bottom: 2px solid #666;
        transform: rotate(45deg);
        transition: transform .2s ease;
    }
    .product-combobox-wrapper.is-open .product-combobox-toggle::before {
        top: 18px;
        transform: rotate(225deg);
    }
    .product-combobox-trigger {
        width: 100%;
        min-width: 0;
        height: 44px;
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        padding: 0 42px 0 14px;
        font: 14px 'DM Sans', sans-serif;
        color: #333;
        background: #fafafa;
        text-align: left;
        position: relative;
    }
    .product-combobox-menu {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        width: 100%;
        padding: 6px;
        background: #fff;
        border: 1px solid var(--primary-color);
        border-radius: 7px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .2);
    }
    .product-combobox-wrapper.is-open .product-combobox-menu {
        display: block;
    }
    .product-combobox-options {
        max-height: 220px;
        overflow-y: auto;
        overscroll-behavior: contain;
    }
    .product-combobox-option {
        display: block;
        width: 100%;
        padding: 9px 10px;
        border: 0;
        border-radius: 4px;
        background: transparent;
        color: #333;
        font: 14px 'DM Sans', sans-serif;
        text-align: left;
        cursor: pointer;
    }
    .product-combobox-option[hidden] {
        display: none;
    }
    .product-combobox-group[hidden] {
        display: none;
    }
    .product-combobox-group + .product-combobox-group {
        margin-top: 5px;
        padding-top: 5px;
        border-top: 1px solid #eee;
    }
    .product-combobox-category {
        padding: 8px 10px 5px;
        color: var(--primary-color);
        font: 700 13px 'Open Sans', sans-serif;
        text-transform: uppercase;
        letter-spacing: .03em;
    }
    .product-combobox-group .product-combobox-option {
        padding-left: 18px;
    }
    .product-combobox-option:hover,
    .product-combobox-option:focus,
    .product-combobox-option.is-selected {
        background: var(--primary-color);
        color: #fff;
        outline: none;
    }
    .product-combobox-empty {
        display: none;
        padding: 12px 10px;
        color: #777;
        font-size: 13px;
    }

    .select-wrapper::after {
        content: '';
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-top: 6px solid #666;
        pointer-events: none;
    }

    /* The searchable Box Style picker uses the same visual treatment as the
       neighbouring native selects in this form. */
    .select-wrapper .product-picker-trigger {
        padding: 0 26px 0 11px;
        border-radius: 6px;
        background: #FAFAFA;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
    }
    .select-wrapper .product-picker-chevron {
        display: none;
    }

    /* Box specs row: Width, Length, Depth + unit dropdown */
    .specs-row {
        display: flex;
        gap: 12px;
        width: 100%;
        box-sizing: border-box;
    }

    .specs-row input {
        flex: 1;
        min-width: 0;
        height: 44px;
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        padding: 0 14px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: #333;
        background: #FAFAFA;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
        scroll-margin-top: 180px;
    }

    .specs-row input::placeholder {
        color: #AAAAAA;
    }

    .specs-row input:focus {
        border-color: var(--primary-color);
        background: #fff;
    }

    .specs-unit {
        position: relative;
        width: 72px;
        flex-shrink: 0;
    }

    .specs-unit select {
        width: 100%;
        height: 44px;
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        padding: 0 24px 0 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: #333;
        background: #FAFAFA;
        outline: none;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        box-sizing: border-box;
        scroll-margin-top: 180px;
    }
    
    .specs-unit select option:checked {
        background: var(--primary-color) linear-gradient(0deg, var(--primary-color) 0%, var(--primary-color) 100%);
        color: #fff;
    }

    .specs-unit::after {
        content: '';
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid #666;
        pointer-events: none;
    }

    .preferences-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        width: 100%;
    }

    .preferences-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        width: 100%;
        margin-top: 12px;
    }

    /* Second preferences row: Coating / Stock / Color, each with a video guide */
    .preferences-grid-videos {
        margin-top: 12px;
        align-items: start;
    }
    .pref-field {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .pref-field .select-wrapper {
        flex: 0 0 auto;
        width: 100%;
    }

    /* Upload row spans the full width below the preferences */
    .upload-row {
        width: 100%;
        margin-top: 12px;
    }
    .upload-row .quote-file-control {
        width: 100%;
    }

    /* Textarea row */
    .textarea-row {
        width: 100%;
    }

    .textarea-row textarea {
        width: 100%;
        height: 128px;
        border: 1px solid var(--primary-color);
        border-radius: 8px;
        padding: 12px 14px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: #333;
        background: #FAFAFA;
        outline: none;
        resize: vertical;
        transition: border-color 0.2s;
        box-sizing: border-box;
        scroll-margin-top: 180px;
    }

    .textarea-row textarea::placeholder {
        color: #AAAAAA;
    }

    .textarea-row textarea:focus {
        border-color:0.4px var(--primary-color);
        background: #fff;
    }

    /* Submit button */
    .quote-btn-wrap {
        display: flex;
        justify-content: center;
        margin-top: 24px;
    }

    .quote-submit-btn {
        width: 284px;
        height: 50px;
        background: #FB8500;
        color: #0B0B0B;
        border: none;
        border-radius: 4px;
        padding: 12px 20px;
        font-family: 'Open Sans', sans-serif;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: opacity 0.2s;
        letter-spacing: 0.3px;
    }

    .quote-submit-btn:hover {
        background-color: #E27600;
    }

    /* ── Right column: steps ── */
    .quote-steps {
        flex: 1;
        padding-top: 57px;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .quote-step {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        /* padding-bottom removed */
        position: relative;
    }

    .quote-step:not(:last-child) {
        flex-grow: 1;
        padding-bottom: 40px;
    }

    .quote-step:not(:last-child)::before {
        content: '';
        position: absolute;
        left: 36px;
        top: 73px;
        bottom: 0;
        width: 1px;
        background: rgba(255, 255, 255, 0.15);
        z-index: 0;
    }

    /* Vertical connecting line through all steps */
    .quote-steps-inner {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .step-number-block {
        position: relative;
        flex-shrink: 0;
        width: 117px;
    }

    /* White box with step number */
    .step-num-box {
        width: 73.33px;
        height: 73.33px;
        angle: 0 deg;
          opacity: 1;
           background: #fff;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Open Sans', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--primary-color);
        position: relative;
        z-index: 2;
        flex-shrink: 0;
    }

    /* Ghost number — sits directly behind the box, slightly to the right */
    .step-ghost-num {
        position: absolute;
        left: 85px;
        top: -12px;
        font-family: 'Open Sans', sans-serif;
        font-size: 80px;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.15);
        line-height: 1;
        pointer-events: none;
        z-index: 1;
        user-select: none;
    }

    .step-text {
        flex: 1;
        padding-top: 6px;
    }

    .step-title {
        font-family: 'Open Sans', sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }

    .step-desc {
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.75);
    }

    /* ── Responsive ── */
    @media (max-width: 1280px) {
        .quote-container {
            padding: 0 24px;
            gap: 30px;
        }
        .quote-form-card {
            width: 600px;
        }
        .quote-steps {
            width: auto;
            flex: 1;
        }
    }

    @media (max-width: 992px) {
        .quote-section {
            padding: 40px 0 50px;
            margin-top: 0;
        }
        .quote-container {
            flex-direction: column-reverse;
            padding: 0 24px;
            align-items: stretch;
        }
        .quote-form-card {
            width: 100%;
            min-height: unset;
        }
        .quote-steps {
            width: 100%;
            padding-top: 0;
            padding-bottom: 0;
        }
        .quote-steps-inner {
            height: auto;
        }
        .quote-step {
            padding-bottom: 28px;
        }
    }

    @media (max-width: 576px) {
        .quote-section {
            padding: 30px 0;
        }
        .quote-container {
            gap:20px;
            padding: 0 20px;
        }
        .quote-form-card {
            padding: 10px 14px 16px;
            border-radius: 18px;
        }
        .quote-form-title {
            font-size: 19px;
            line-height: 1.3;
            margin: 0 0 10px;
        }
        .form-section-label {
            font-size: 14px;
            margin: 11px 0 8px;
        }
        .form-row {
            flex-direction: column;
            gap: 11px;
        }
        .form-row input,
        .textarea-row textarea {
            width: 100%;
        }
        .specs-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px 8px;
        }
        .specs-row input,
        .specs-unit {
            width: 100%;
        }
        .preferences-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px 8px;
        }
        .preferences-grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px 8px;
            margin-top: 11px;
        }
        .form-row input,
        .form-row select,
        .specs-row input,
        .specs-unit select,
        .preferences-grid select,
        .pref-input,
        .quote-file-control {
            height: 37px;
            padding-left: 12px;
            font-size: 12px;
        }
        .form-row input,
        .form-row select,
        .form-row textarea {
            flex: 0 0 37px;
        }
        .specs-unit,
        .select-wrapper {
            width: 100%;
        }
        .select-wrapper::after {
            right: 10px;
        }
        .preferences-grid .product-picker-trigger {
            height: 37px;
            padding: 0 32px 0 12px;
            font-size: 12px;
        }
        .textarea-row textarea {
            height: 66px;
            padding: 11px 12px;
            font-size: 12px;
        }
        .quote-btn-wrap {
            margin-top: 13px;
        }
        .quote-submit-btn {
            width: 90%;
            height: 38px;
            font-size: 13px;
        }
        .step-title {
            font-size: 16px;
        }
        .step-ghost-num {
            font-size: 64px;
        }
    }</style>

<section class="quote-section">
    <div class="quote-container">

        <!-- Left: Form Card -->
        <div class="quote-form-card">
            <form action="{{ url('/submit-quote') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="source" value="{{ request()->getPathInfo() === '/' ? 'Homepage' : (request()->is('search*') ? 'Search Page' : 'Category Page') }}">

            <h2 class="quote-form-title">Get Custom Quote</h2>

            <!-- Contact Information -->
            <p class="form-section-label">Contact Information</p>
            <div class="form-row">
                <input type="text" name="name" placeholder="Enter your name" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/^\s+/, '').replace(/\s{2,}/g, ' ')" required>
                <input type="email" name="email" placeholder="Enter your email" oninput="this.value = this.value.replace(/\s/g, '')" required>
                <input type="tel" name="phone" placeholder="Enter your number" oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '').replace(/^\s+/, '')" required>
            </div>

            <!-- Box Specifications -->
            <p class="form-section-label">Box Specifications</p>
            <div class="specs-row">
                <input type="number" name="width" placeholder="Width" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                <input type="number" name="length" placeholder="Length" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                <input type="number" name="depth" placeholder="Depth" oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                <div class="specs-unit">
                    <label for="quote-units" class="sr-only">Measurement Unit</label>
                    <select id="quote-units" name="units" aria-label="Measurement Unit" title="Measurement Unit" required>
                        <option value="mm">mm</option>
                        <option value="cm">cm</option>
                        <option value="in">in</option>
                    </select>
                </div>
            </div>

            <!-- Packaging Preferences -->
            <p class="form-section-label">Packaging Preferences</p>

            <!-- Row 1: Box Style | CAD Sample | Quantity -->
            <div class="preferences-grid">
                <div class="select-wrapper">
                    @include('components.searchable-product-select', ['name' => 'box_style', 'id' => 'home-category-box-style'])
                </div>
                <div class="select-wrapper">
                    <label for="quote-cad-sample" class="sr-only">CAD Sample</label>
                    <select id="quote-cad-sample" name="cad_sample" aria-label="CAD Sample" title="CAD Sample">
                        <option value="" disabled selected hidden>Select CAD Sample</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
                <div class="pref-input-wrapper">
                    <input type="number" name="quantity" class="pref-input" placeholder="Quantity" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                </div>
            </div>

            <!-- Row 2: Paper Coating | Paper Stock | Color (each with a video guide) -->
            <div class="preferences-grid preferences-grid-videos">
                <div class="pref-field">
                    <div class="select-wrapper">
                        <label for="quote-paper-coating" class="sr-only">Paper Coating</label>
                        <select id="quote-paper-coating" name="paper_coating" aria-label="Paper Coating" title="Paper Coating">
                            <option value="" disabled selected hidden>Select Paper Coating</option>
                            <option value="Not Sure">Not Sure</option>
                            <option>Aqueous Coating</option>
                            <option>Semi Gloss</option>
                            <option>Gloss UV</option>
                            <option>Matte UV</option>
                            <option>Semi Matte</option>
                        </select>
                    </div>
                    <button type="button" class="video-guide-btn" data-video="{{ \App\Helpers\ImageAssets::url('uploads/paper-coating.mp4') }}" data-video-title="Paper Coating Guide">
                        <span class="vg-play"><svg viewBox="0 0 10 10" fill="currentColor"><path d="M2 1l6 4-6 4z"/></svg></span>
                        Watch Video Guide
                    </button>
                </div>
                <div class="pref-field">
                    <div class="select-wrapper">
                        <label for="quote-material" class="sr-only">Paper Stock</label>
                        <select id="quote-material" name="material" aria-label="Paper Stock" title="Paper Stock">
                            <option value="" disabled selected hidden>Select Paper Stock</option>
                            <option value="Not Sure">Not Sure</option>
                            <option>12pt Cardboard Stock</option>
                            <option>14pt Cardboard Stock</option>
                            <option>16pt Cardboard Stock</option>
                            <option>18pt Cardboard Stock</option>
                            <option>20pt Cardboard Stock</option>
                            <option>22pt Cardboard Stock</option>
                            <option>24pt Cardboard Stock</option>
                            <option>Kraft Stock</option>
                            <option>Recycled BuxBoard</option>
                            <option>Corrugated Stock</option>
                            <option>No Printing Required</option>
                        </select>
                    </div>
                    <button type="button" class="video-guide-btn" data-video="{{ \App\Helpers\ImageAssets::url('uploads/paper-stock.mp4') }}" data-video-title="Paper Stock Guide">
                        <span class="vg-play"><svg viewBox="0 0 10 10" fill="currentColor"><path d="M2 1l6 4-6 4z"/></svg></span>
                        Watch Video Guide
                    </button>
                </div>
                <div class="pref-field">
                    <div class="select-wrapper">
                        <label for="quote-color" class="sr-only">Color</label>
                        <select id="quote-color" name="color" aria-label="Color" title="Color">
                            <option value="" disabled selected hidden>Select Color</option>
                            <option value="Not Sure">Not Sure</option>
                            <option>1 color</option>
                            <option>2 color</option>
                            <option>3 color</option>
                            <option>4 color</option>
                            <option>4/1 color</option>
                            <option>4/2 color</option>
                            <option>4/3 color</option>
                            <option>4/4 color</option>
                        </select>
                    </div>
                    <button type="button" class="video-guide-btn" data-video="{{ \App\Helpers\ImageAssets::url('uploads/colors.mp4') }}" data-video-title="Color Guide">
                        <span class="vg-play"><svg viewBox="0 0 10 10" fill="currentColor"><path d="M2 1l6 4-6 4z"/></svg></span>
                        Watch Video Guide
                    </button>
                </div>
            </div>

            <!-- Row 3: Upload (full width) -->
            <div class="upload-row">
                <div class="quote-file-control">
                    <span class="quote-file-label">Upload File</span>
                    <label class="quote-file-button">
                        Upload
                        <input type="file" name="quote_file" accept=".pdf,.ai,.eps,.zip,.doc,.docx,image/*" onchange="this.parentElement.previousElementSibling.textContent = this.files[0] ? this.files[0].name : 'Upload File'">
                    </label>
                </div>
            </div>

            <!-- Additional Details -->
            <p class="form-section-label">Additional Details</p>
            <div class="textarea-row">
                <textarea name="message" placeholder="Enter your message"></textarea>
            </div>

            @include('components.human-check')

            <!-- Submit -->
            <div class="quote-btn-wrap">
                <button type="submit" class="quote-submit-btn">Get Free Quote</button>
            </div>
            </form>
        </div>

        <!-- Right: Steps -->
        <div class="quote-steps">
            <div class="quote-steps-inner">

                <div class="quote-step">
                    <div class="step-number-block">
                        <div class="step-num-box">01</div>
                        <span class="step-ghost-num">1</span>
                    </div>
                    <div class="step-text">
                        <div class="step-title">Tell Us What You Need</div>
                        <p class="step-desc">Tell our team about your box requirements, intented use, box style, design and closure. Our team is there to help you choose the best.</p>
                    </div>
                </div>

                <div class="quote-step">
                    <div class="step-number-block">
                        <div class="step-num-box">02</div>
                        <span class="step-ghost-num">2</span>
                    </div>
                    <div class="step-text">
                        <div class="step-title">See It Before We Make It</div>
                        <p class="step-desc">Brands can get physical and digital samples to review the artwork, text placement and box strength.</p>
                    </div>
                </div>

                <div class="quote-step">
                    <div class="step-number-block">
                        <div class="step-num-box">03</div>
                        <span class="step-ghost-num">3</span>
                    </div>
                    <div class="step-text">
                        <div class="step-title">We Bring Your Box to Life</div>
                        <p class="step-desc">Your vision is our goal. From material to box structure, we consider your requirements and customization. We deliver you packaging that matches your brand vision.</p>
                    </div>
                </div>

                <div class="quote-step">
                    <div class="step-number-block">
                        <div class="step-num-box">04</div>
                        <span class="step-ghost-num">4</span>
                    </div>
                    <div class="step-text">
                        <div class="step-title">Packed and On Its Way</div>
                        <p class="step-desc">Right on schedule, every order. Count on us because you are in capable hands. We deliver your package on time, rest assured.</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@include('components.video-guide-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-product-combobox]').forEach(function (combobox) {
        const trigger = combobox.querySelector('.product-combobox-trigger');
        const toggle = combobox.querySelector('.product-combobox-toggle');
        const hiddenInput = combobox.querySelector('input[name="box_style"]');
        const options = Array.from(combobox.querySelectorAll('.product-combobox-option'));
        const groups = Array.from(combobox.querySelectorAll('.product-combobox-group'));
        const emptyState = combobox.querySelector('.product-combobox-empty');

        function setOpen(open) {
            const wasOpen = combobox.classList.contains('is-open');
            combobox.classList.toggle('is-open', open);
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open && !wasOpen) {
                options.forEach(function (option) { option.hidden = false; });
                groups.forEach(function (group) { group.hidden = false; });
                emptyState.style.display = 'none';
                window.setTimeout(function () { trigger.focus(); }, 0);
            }
        }

        trigger.addEventListener('focus', function () {
            setOpen(true);
        });

        trigger.addEventListener('click', function () {
            setOpen(true);
        });

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            setOpen(!combobox.classList.contains('is-open'));
        });

        trigger.addEventListener('input', function () {
            hiddenInput.value = '';
            setOpen(true);
            const query = trigger.value.trim().toLowerCase();
            let visibleCount = 0;
            groups.forEach(function (group) {
                const categoryMatches = group.dataset.category.toLowerCase().includes(query);
                let groupMatches = 0;
                group.querySelectorAll('.product-combobox-option').forEach(function (option) {
                    const matches = categoryMatches || option.textContent.trim().toLowerCase().includes(query);
                    option.hidden = !matches;
                    if (matches) groupMatches++;
                });
                group.hidden = groupMatches === 0;
                visibleCount += groupMatches;
            });
            emptyState.style.display = visibleCount ? 'none' : 'block';
        });

        options.forEach(function (option) {
            option.addEventListener('click', function () {
                hiddenInput.value = option.dataset.value;
                trigger.value = option.dataset.value;
                options.forEach(function (item) { item.classList.remove('is-selected'); });
                option.classList.add('is-selected');
                setOpen(false);
            });
        });

        document.addEventListener('click', function (event) {
            if (!combobox.contains(event.target)) setOpen(false);
        });

        combobox.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setOpen(false);
                trigger.focus();
            }
        });
    });

    document.querySelectorAll('input[name="quote_file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            const label = input.closest('.quote-file-control').querySelector('.quote-file-label');
            label.textContent = input.files && input.files[0] ? input.files[0].name : 'Upload File';
        });
    });
});
</script>

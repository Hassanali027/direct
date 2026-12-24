@extends('admin.layout')
@section('title', ($item ? 'Edit ' : 'Add ') . $meta['singular'])
@section('heading', ($item ? 'Edit ' : 'Add ') . $meta['singular'])
@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>

@php
    $v = fn($key, $default = '') => old($key, $item[$key] ?? $default);
    $editing = (bool)$item;
    $resolveImg = fn($path) => empty($path) ? '' : (\Illuminate\Support\Str::startsWith($path, ['storage/', 'uploads/', 'images/']) ? asset($path) . '?v=' . (@filemtime(public_path($path)) ?: 1) : asset('storage/' . $path) . '?v=' . (@filemtime(storage_path('app/public/' . $path)) ?: 1));
    $selectedCats = (array) old('categories', json_decode($item['categories'] ?? '[]', true) ?? []);
    $selectedRelated = (array) old('related', json_decode($item['related'] ?? '[]', true) ?? []);
    $productFaqs = $productFaqs ?? [];
    // Also check pivot table if no categories stored on product itself
@endphp

<style>
    .custom-multiselect-container { position: relative; width: 100%; z-index: 50; }
    .multiselect-trigger {
        min-height: 48px; padding: 8px 14px; background: #ffffff;
        border: 1.5px solid #CBDADD; border-radius: 10px;
        display: flex; align-items: center; justify-content: space-between;
        cursor: pointer; transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .multiselect-trigger:hover, .custom-multiselect-container.open .multiselect-trigger {
        border-color: var(--primary); box-shadow: 0 0 0 3px rgba(11,60,73,0.1);
    }
    .selected-tags { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; flex: 1; margin-right: 10px; }
    .tag-chip {
        background: var(--soft); color: var(--primary); font-size: 12px;
        font-weight: 700; padding: 4px 10px; border-radius: 6px;
        display: inline-flex; align-items: center; gap: 6px; border: 1px solid #CBDADD;
    }
    .tag-chip i { cursor: pointer; font-size: 11px; }
    .tag-chip i:hover { color: var(--primary-dark); }
    .dropdown-placeholder { color: var(--muted); font-size: 13px; font-weight: 500; }
    .multiselect-dropdown {
        display: none; position: absolute; top: calc(100% + 6px); left: 0; right: 0;
        background: #ffffff; border: 1.5px solid #CBDADD; border-radius: 12px;
        box-shadow: 0 12px 35px rgba(0,0,0,0.18); z-index: 9999; padding: 12px;
    }
    .custom-multiselect-container.open .multiselect-dropdown { display: block; }
    .dropdown-search { position: relative; margin-bottom: 8px; }
    .dropdown-search input {
        width: 100%; padding: 9px 12px 9px 34px; font-size: 13px;
        border-radius: 8px; border: 1px solid var(--line); background: #F4F9FA;
    }
    .dropdown-search i.search-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 12px; }
    .dropdown-actions {
        display: flex; justify-content: space-between; padding: 4px 6px 8px;
        font-size: 11px; font-weight: 700; border-bottom: 1px solid var(--line); margin-bottom: 6px;
    }
    .dropdown-actions span { color: var(--primary); cursor: pointer; }
    .dropdown-actions span:hover { text-decoration: underline; }
    .dropdown-options-list { max-height: 220px; overflow-y: auto; display: flex; flex-direction: column; gap: 4px; }
    .dropdown-option-item {
        display: flex; align-items: center; gap: 10px; padding: 8px 10px;
        border-radius: 6px; cursor: pointer; transition: background 0.15s ease;
        font-size: 13px; font-weight: 600; color: var(--text);
    }
    .dropdown-option-item:hover { background: var(--soft); }
    .dropdown-option-item input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--primary); cursor: pointer; }
</style>

@if($errors->any())
    <div class="alert" style="background:#fff0f0; color:#9c2828">
        {{ $errors->first() }}
    </div>
@endif

<form class="panel" style="margin-top:0" method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.module.update', [$module, $item['id']]) : route('admin.module.store', $module) }}">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div class="section">
        <h3>Basic Information</h3>
        <div class="form-grid">
            <div class="field">
                <label>Title / Name *</label>
                <input name="title" required value="{{ $v('title') }}" placeholder="Enter {{ strtolower($meta['singular']) }} title">
            </div>
            <div class="field">
                <label>URL Slug</label>
                <input name="slug" value="{{ $v('slug') }}" placeholder="auto-generated-from-title">
            </div>
            <div class="field">
                <label>Status</label>
                <select name="status">
                    <option value="published" {{ strtolower(trim($v('status', 'published'))) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ strtolower(trim($v('status', 'published'))) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="inactive" {{ strtolower(trim($v('status', 'published'))) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="field">
                <label>Featured Image</label>
                @if($editing && !empty($item['image']))
                    <div class="single-image-wrapper" style="margin-bottom:8px; position:relative; display:inline-block;">
                        <img src="{{ $resolveImg($item['image']) }}" style="height:60px; border-radius:4px; border:1px solid #ddd; display:block;">
                        <span onclick="removeSingleImage(this, 'image')" style="position:absolute; top:-6px; right:-6px; background:#e74c3c; color:white; border-radius:50%; width:18px; height:18px; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:bold; cursor:pointer; box-shadow:0 1px 3px rgba(0,0,0,0.3); line-height:1;" title="Remove Image">&times;</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="field">
                <label>Hover Image</label>
                @if($editing && !empty($item['hover_image']))
                    <div class="single-image-wrapper" style="margin-bottom:8px; position:relative; display:inline-block;">
                        <img src="{{ $resolveImg($item['hover_image']) }}" style="height:60px; border-radius:4px; border:1px solid #ddd; display:block;">
                        <span onclick="removeSingleImage(this, 'hover_image')" style="position:absolute; top:-6px; right:-6px; background:#e74c3c; color:white; border-radius:50%; width:18px; height:18px; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:bold; cursor:pointer; box-shadow:0 1px 3px rgba(0,0,0,0.3); line-height:1;" title="Remove Image">&times;</span>
                    </div>
                @endif
                <input type="file" name="hover_image" accept="image/*">
            </div>
        </div>
    </div>

    <div class="section" style="overflow:visible; position:relative; z-index:30;">
        <h3>Product Organization</h3>
        <div class="form-grid" style="overflow:visible;">

            {{-- Categories Multiselect --}}
            <div class="field full" style="overflow:visible; position:relative; z-index:30;">
                <label>Categories (multiple allowed)</label>
                @php
                    $editingCatIds = [];
                    if ($editing && !empty($item['id'])) {
                        $editingCatIds = \Illuminate\Support\Facades\DB::table('admin_category_product')
                            ->where('product_id', $item['id'])->pluck('category_id')->toArray();
                    }
                @endphp
                <div class="custom-multiselect-container" id="categoryMultiselect">
                    <div class="multiselect-trigger" onclick="toggleDropdown('categoryMultiselect')">
                        <div class="selected-tags" id="categorySelectedTags"></div>
                        <i class="fa-solid fa-chevron-down" style="font-size:12px; color:var(--muted);"></i>
                    </div>
                    <div class="multiselect-dropdown">
                        <div class="dropdown-search">
                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                            <input type="text" placeholder="Search categories..." onkeyup="filterOptions(this, 'categoryOptionsList')">
                        </div>
                        <div class="dropdown-actions">
                            <span onclick="selectAllOptions('categoryMultiselect', true)">Select All</span>
                            <span onclick="selectAllOptions('categoryMultiselect', false)">Clear All</span>
                        </div>
                        <div class="dropdown-options-list" id="categoryOptionsList">
                            @foreach($categories as $cat)
                                <label class="dropdown-option-item">
                                    <input type="checkbox" name="categories[]" value="{{ $cat['id'] }}"
                                        data-title="{{ $cat['title'] }}"
                                        {{ in_array($cat['id'], $editingCatIds) ? 'checked' : '' }}
                                        onchange="updateMultiselectDisplay('categoryMultiselect')">
                                    <span>{{ $cat['title'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <small style="margin-top:6px; display:block;">First selected category becomes the primary category.</small>
            </div>

            {{-- Related Products Multiselect --}}
            <div class="field full" style="overflow:visible; position:relative; z-index:20;">
                <label>Related Products</label>
                @php
                    $editingRelatedIds = [];
                    if ($editing && !empty($item['related'])) {
                        $rel = is_string($item['related']) ? json_decode($item['related'], true) : $item['related'];
                        $editingRelatedIds = (array) ($rel ?? []);
                    }
                @endphp
                <div class="custom-multiselect-container" id="productMultiselect">
                    <div class="multiselect-trigger" onclick="toggleDropdown('productMultiselect')">
                        <div class="selected-tags" id="productSelectedTags"></div>
                        <i class="fa-solid fa-chevron-down" style="font-size:12px; color:var(--muted);"></i>
                    </div>
                    <div class="multiselect-dropdown">
                        <div class="dropdown-search">
                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                            <input type="text" placeholder="Search products..." onkeyup="filterOptions(this, 'productOptionsList')">
                        </div>
                        <div class="dropdown-actions">
                            <span onclick="selectAllOptions('productMultiselect', true)">Select All</span>
                            <span onclick="selectAllOptions('productMultiselect', false)">Clear All</span>
                        </div>
                        <div class="dropdown-options-list" id="productOptionsList">
                            @foreach($products as $prod)
                                @if(!$editing || empty($item['id']) || $prod['id'] != ($item['id'] ?? null))
                                <label class="dropdown-option-item">
                                    <input type="checkbox" name="related[]" value="{{ $prod['id'] }}"
                                        data-title="{{ $prod['title'] }}"
                                        {{ in_array($prod['id'], $editingRelatedIds) ? 'checked' : '' }}
                                        onchange="updateMultiselectDisplay('productMultiselect')">
                                    <span>{{ $prod['title'] }}</span>
                                </label>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="section">
        <h3>Product Content & Media</h3>
        <div class="form-grid">
            <div class="field full">
                <label>Short Description</label>
                <textarea name="description">{{ $v('description') }}</textarea>
            </div>
            <div class="field full">
                <label>Long Description</label>
                <textarea name="long_description" style="min-height:220px">{{ $v('long_description') }}</textarea>
            </div>
            <div class="field full">
                <label>Default Image Alt Text</label>
                <input name="alt_text" value="{{ $v('alt_text') }}">
                <small>Used on product cards, and for any image below that has no alt text of its own.</small>
            </div>
            <div class="field full">
                <label>Product Page Images</label>
                <small>Pick the order: 1 is shown first on the product page, then 2, 3 and so on. Alt text describes the image for Google and screen readers; the caption is shown under the image.</small>

                @php
                    $imageRows = \App\Support\ProductImages::forProduct($item ?? []);
                    $imageRows = array_map(fn($row) => $row + ['key' => $row['in_gallery'] ? 'path:' . $row['raw'] : 'featured'], $imageRows);
                    // After a validation error keep what was typed, in the chosen order.
                    // (New files have to be chosen again: browsers do not resend them.)
                    if (is_array(old('image_key'))) {
                        $rowsByKey = array_column($imageRows, null, 'key');
                        $imageRows = [];
                        foreach (old('image_key') as $oldIndex => $oldKey) {
                            if (isset($rowsByKey[$oldKey])) {
                                $imageRows[] = array_merge($rowsByKey[$oldKey], ['alt' => old('image_alt.' . $oldIndex), 'caption' => old('image_caption.' . $oldIndex)]);
                            }
                        }
                    }
                @endphp
                <div class="pimg-list" id="productImageList">
                    @foreach($imageRows as $row)
                        <div class="pimg" data-featured="{{ $row['featured'] ? '1' : '0' }}">
                            <input type="hidden" name="image_key[]" value="{{ $row['key'] }}">
                            <div class="pimg-thumb"><img src="{{ \App\Helpers\ImageAssets::url($row['path']) }}?v={{ @filemtime(public_path($row['path'])) ?: 1 }}" alt=""></div>
                            <div class="pimg-fields">
                                <div class="pimg-top">
                                    <label>Order <select class="pimg-order" aria-label="Image order"></select></label>
                                    <span class="pimg-badge" @if(!$row['featured']) hidden @endif>Featured Image</span>
                                    @if($row['in_gallery'])
                                        <button type="button" class="pimg-remove">Remove</button>
                                    @endif
                                </div>
                                <label>Alt text <input name="image_alt[]" maxlength="255" value="{{ $row['alt'] }}" placeholder="e.g. Rigid gift box with gold foil logo"></label>
                                <label>Caption <input name="image_caption[]" maxlength="500" value="{{ $row['caption'] }}" placeholder="Shown under the image (optional)"></label>
                            </div>
                        </div>
                    @endforeach
                </div>
                <template id="productImageTemplate">
                    <div class="pimg" data-featured="0">
                        <input type="hidden" name="image_key[]" value="">
                        <div class="pimg-thumb"><img src="" alt=""></div>
                        <div class="pimg-fields">
                            <div class="pimg-top">
                                <label>Order <select class="pimg-order" aria-label="Image order"></select></label>
                                <span class="pimg-badge" hidden>Featured Image</span>
                                <span class="pimg-new">New</span>
                                <button type="button" class="pimg-remove">Remove</button>
                            </div>
                            <label>Alt text <input name="image_alt[]" maxlength="255" placeholder="e.g. Rigid gift box with gold foil logo"></label>
                            <label>Caption <input name="image_caption[]" maxlength="500" placeholder="Shown under the image (optional)"></label>
                        </div>
                    </div>
                </template>

                <label for="productGalleryInput" style="margin-top:8px;">Add images</label>
                <input type="file" id="productGalleryInput" name="images[]" accept="image/*" multiple>
                <small>You can choose several at once. Changes are saved with the Save button.</small>

                <style>
                    .pimg-list { display:grid; grid-template-columns:repeat(auto-fill, minmax(min(420px, 100%), 1fr)); gap:14px; }
                    .pimg { display:flex; gap:14px; padding:12px; border:1px solid var(--line, #d1d5db); border-radius:10px; background:#fff; }
                    .pimg-thumb { flex:0 0 110px; height:110px; border-radius:8px; background:#f3f4f6; overflow:hidden; }
                    .pimg-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
                    .pimg-fields { flex:1; min-width:0; display:grid; gap:8px; }
                    .pimg-fields label { display:block; font-size:13px; }
                    .pimg-fields label > input { width:100%; margin-top:4px; }
                    .pimg-top { display:flex; flex-wrap:wrap; align-items:center; gap:10px; }
                    .pimg-top label { display:flex; align-items:center; gap:8px; }
                    .pimg-top select { width:auto; min-width:70px; padding:6px 10px; }
                    .pimg-badge, .pimg-new { padding:3px 8px; border-radius:6px; background:var(--soft, #eaf3f5); color:var(--primary, #0F4C5C); font-size:12px; font-weight:700; }
                    .pimg-badge[hidden] { display:none; }
                    .pimg-remove { margin-left:auto; border:0; background:none; color:#c0392b; font-size:13px; font-weight:700; cursor:pointer; }
                </style>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>Product Specifications</h3>
        <div class="form-grid">
            @foreach(['box_style' => 'Box Style', 'material' => 'Material / Stock', 'printing' => 'Printing Method', 'finishing' => 'Finishing', 'dimensions' => 'Dimensions', 'moq' => 'Minimum Order Quantity', 'turnaround' => 'Turnaround Time'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <input name="{{ $key }}" value="{{ $v($key) }}">
                </div>
            @endforeach
        </div>
    </div>

    <div class="section">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin-bottom: 0;">Product FAQs</h3>
            <button type="button" onclick="addFaqRow()" class="btn light" style="padding: 6px 12px; font-size: 13px;"><i class="fa-solid fa-plus"></i> Add FAQ</button>
        </div>
        <div class="form-grid" id="faqsContainer">
            @php
                $faqsCount = max(1, count($productFaqs ?? []), count(old('faq_question', [])));
            @endphp
            @for($i = 0; $i < $faqsCount; $i++)
                <div class="field faq-question-field">
                    <label class="faq-q-label">Question {{ $i + 1 }}</label>
                    <input name="faq_question[]" value="{{ old('faq_question.' . $i, $productFaqs[$i]['question'] ?? '') }}">
                </div>
                <div class="field faq-answer-field">
                    <label class="faq-a-label">Answer {{ $i + 1 }}</label>
                    <div style="display: flex; gap: 10px; align-items: flex-start;">
                        <textarea name="faq_answer[]" style="min-height:70px; flex: 1;">{{ old('faq_answer.' . $i, $productFaqs[$i]['answer'] ?? '') }}</textarea>
                        <button type="button" onclick="removeFaqRow(this)" style="background: none; border: none; color: #e74c3c; cursor: pointer; padding: 5px; margin-top: 5px;" title="Remove FAQ"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <div class="section">
        <h3>SEO & Search Visibility</h3>
        <div class="form-grid">
            <div class="field">
                <label>Meta Title</label>
                <input name="meta_title" value="{{ $v('meta_title') }}">
            </div>
            <div class="field">
                <label>Robots</label>
                <select name="robots">
                    <option value="index,follow" @selected($v('robots') === 'index,follow')>index, follow</option>
                    <option value="noindex,nofollow" @selected($v('robots') === 'noindex,nofollow')>noindex, nofollow</option>
                </select>
            </div>
            <div class="field full">
                <label>Meta Description</label>
                <textarea name="meta_description">{{ $v('meta_description') }}</textarea>
            </div>
            <div class="field full">
                <label>Meta Keywords / Tags</label>
                <input name="meta_keywords" value="{{ $v('meta_keywords') }}">
            </div>
            <div class="field full">
                <label>Schema JSON-LD</label>
                <textarea name="schema" placeholder='{"@context":"https://schema.org"}'>{{ $v('schema') }}</textarea>
                <small>Leave empty to generate the product schema automatically. A custom schema takes priority.</small>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>Schema Rating, Reviews, Prices &amp; SKU</h3>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">
            <div class="field">
                <label>Rating Value (★)</label>
                <div class="schema-prefix-input"><span>★</span><input name="rating_value" value="{{ $v('rating_value') }}" placeholder="4.8" inputmode="decimal"></div>
                @error('rating_value')<small role="alert" style="color:#9c2828">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label>Review Count</label>
                <div class="schema-prefix-input"><span>💬</span><input name="review_count" value="{{ $v('review_count') }}" placeholder="27" inputmode="numeric"></div>
                @error('review_count')<small role="alert" style="color:#9c2828">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label>Regular Price (USD $)</label>
                <div class="schema-prefix-input"><span>$</span><input name="price" value="{{ $v('price') }}" placeholder="0.25" inputmode="decimal"></div>
            </div>
            <div class="field">
                <label>Sale Price (USD $)</label>
                <div class="schema-prefix-input"><span>$</span><input name="sale_price" value="{{ $v('sale_price') }}" placeholder="0.10" inputmode="decimal"></div>
                @error('sale_price')<small role="alert" style="color:#9c2828">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label>SKU</label>
                <input name="sku" maxlength="100" value="{{ $v('sku') }}" placeholder="{{ $editing ? \App\Support\ProductSchema::defaultSku($item['id']) : 'Made automatically' }}">
            </div>
        </div>
        <small style="display:block; margin-top:10px; color:var(--muted, #6b7280);">
            Enter both rating and review count to include the rating. Prices are optional: with both filled in, the regular price is shown as crossed out and the sale price as the current one.
            If SKU is empty, one is made from the product number. These values are used in the automatic schema; a custom schema takes priority.
        </small>
        <style>
            .schema-prefix-input { display:flex; align-items:stretch; }
            .schema-prefix-input span { display:flex; align-items:center; justify-content:center; min-width:44px; padding:0 10px; border:1px solid var(--line, #d1d5db); border-right:0; border-radius:8px 0 0 8px; background:#f3f4f6; color:#b45309; font-weight:700; }
            .schema-prefix-input input { flex:1; min-width:0; border-radius:0 8px 8px 0 !important; }
        </style>
    </div>

    <div class="section">
        <h3>Visibility</h3>
        <div class="checks">
            <label class="check">
                <input type="checkbox" name="show_home" value="1" @if((bool) $v('show_home')) checked @endif>
                Show on home page
            </label>
        </div>
    </div>

    <div class="actions">
        <a class="btn light" href="{{ route('admin.module.index', $module) }}">Cancel</a>
        <button class="btn" type="submit">Save {{ $meta['singular'] }}</button>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof tinymce !== 'undefined') {
            tinymce.init({
                ...window.tinyMceUploadConfig,
                selector: 'textarea[name="description"], textarea[name="long_description"]',
                height: 420,
                plugins: 'code advlist autolink lists link image charmap preview anchor searchreplace visualblocks fullscreen insertdatetime media table help wordcount',
                toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table | code fullscreen preview',
                block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Heading 5=h5; Heading 6=h6; Preformatted=pre',
                branding: false,
                promotion: false,
                content_style: 'body { font-family:"DM Sans",sans-serif; font-size:14px; line-height:1.6; color:#000000; } a, a * { color: #0F4C5C !important; text-decoration: underline !important; } table { border-collapse: collapse; } h3 { font-size:20px !important; line-height:1.4; }'
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        updateMultiselectDisplay('categoryMultiselect');
        updateMultiselectDisplay('productMultiselect');
    });

    function toggleDropdown(containerId) {
        const container = document.getElementById(containerId);
        const isOpen = container.classList.contains('open');
        document.querySelectorAll('.custom-multiselect-container').forEach(c => c.classList.remove('open'));
        if (!isOpen) container.classList.add('open');
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.custom-multiselect-container')) {
            document.querySelectorAll('.custom-multiselect-container').forEach(c => c.classList.remove('open'));
        }
    });

    function updateMultiselectDisplay(containerId) {
        const container = document.getElementById(containerId);
        const tagsBox = container.querySelector('.selected-tags');
        const checkedInputs = container.querySelectorAll('.dropdown-options-list input[type="checkbox"]:checked');
        tagsBox.innerHTML = '';
        if (checkedInputs.length === 0) {
            tagsBox.innerHTML = '<span class="dropdown-placeholder">Click to select items...</span>';
        } else {
            checkedInputs.forEach(cb => {
                const title = cb.getAttribute('data-title');
                const val = cb.value;
                const chip = document.createElement('span');
                chip.className = 'tag-chip';
                chip.innerHTML = `${title} <i class="fa-solid fa-xmark" onclick="event.stopPropagation(); uncheckOption('${containerId}', '${val}')"></i>`;
                tagsBox.appendChild(chip);
            });
        }
    }

    function uncheckOption(containerId, val) {
        const container = document.getElementById(containerId);
        const cb = container.querySelector(`input[value="${val}"]`);
        if (cb) { cb.checked = false; updateMultiselectDisplay(containerId); }
    }

    function filterOptions(searchInput, listId) {
        const filter = searchInput.value.toLowerCase();
        const list = document.getElementById(listId);
        list.querySelectorAll('.dropdown-option-item').forEach(item => {
            item.style.display = item.textContent.toLowerCase().includes(filter) ? 'flex' : 'none';
        });
    }

    function selectAllOptions(containerId, selectAll) {
        const container = document.getElementById(containerId);
        container.querySelectorAll('.dropdown-options-list input[type="checkbox"]').forEach(cb => {
            if (cb.closest('.dropdown-option-item').style.display !== 'none') cb.checked = selectAll;
        });
        updateMultiselectDisplay(containerId);
    }

    /* Product page images: order, alt text and caption per image. The rows are
       sent in the order they appear here; new files keep the same order. */
    const productImages = (function () {
        const list = document.getElementById('productImageList');
        const template = document.getElementById('productImageTemplate');
        const galleryInput = document.getElementById('productGalleryInput');
        const featuredInput = document.querySelector('input[type="file"][name="image"]');
        const files = new Map();

        const cards = () => Array.from(list.querySelectorAll('.pimg'));
        const keyOf = (card) => card.querySelector('input[name="image_key[]"]');
        const featuredCard = () => cards().find((card) => keyOf(card).value === 'featured');

        function refresh() {
            const all = cards();
            const upload = new DataTransfer();
            all.forEach((card, index) => {
                const select = card.querySelector('.pimg-order');
                select.innerHTML = all.map((_, i) => '<option value="' + i + '">' + (i + 1) + '</option>').join('');
                select.value = String(index);
                if (files.has(card)) {
                    keyOf(card).value = 'new:' + upload.items.length;
                    upload.items.add(files.get(card));
                }
            });
            galleryInput.files = upload.files;
        }

        function addCard(file, first) {
            const card = template.content.firstElementChild.cloneNode(true);
            card.querySelector('img').src = URL.createObjectURL(file);
            first ? list.prepend(card) : list.append(card);
            return card;
        }

        list.addEventListener('change', function (event) {
            if (!event.target.matches('.pimg-order')) return;
            const card = event.target.closest('.pimg');
            const others = cards().filter((other) => other !== card);
            list.insertBefore(card, others[Number(event.target.value)] || null);
            refresh();
            card.querySelector('.pimg-order').focus();
        });

        list.addEventListener('click', function (event) {
            if (!event.target.matches('.pimg-remove')) return;
            const card = event.target.closest('.pimg');
            if (!files.has(card) && !confirm('Are you sure you want to remove this image?')) return;
            files.delete(card);
            if (card.dataset.featured === '1') {
                // Still the featured image: only its gallery copy is removed.
                keyOf(card).value = 'featured';
                event.target.remove();
            } else {
                card.remove();
            }
            refresh();
        });

        galleryInput.addEventListener('change', function () {
            Array.from(galleryInput.files).forEach((file) => files.set(addCard(file, false), file));
            refresh();
        });

        function clearFeatured() {
            cards().filter((card) => card.dataset.featured === '1').forEach((card) => {
                if (keyOf(card).value === 'featured') {
                    card.remove();
                } else {
                    card.dataset.featured = '0';
                    card.querySelector('.pimg-badge').hidden = true;
                }
            });
            refresh();
        }

        featuredInput.addEventListener('change', function () {
            const file = featuredInput.files[0];
            if (!file) return;
            let card = featuredCard();
            if (card) {
                card.querySelector('img').src = URL.createObjectURL(file);
                return;
            }
            clearFeatured();
            card = addCard(file, true);
            keyOf(card).value = 'featured';
            card.dataset.featured = '1';
            card.querySelector('.pimg-badge').hidden = false;
            card.querySelector('.pimg-remove').remove();
            refresh();
        });

        refresh();
        return { clearFeatured };
    })();

    function removeSingleImage(btn, fieldName) {
        if (!confirm('Are you sure you want to remove this image?')) return;
        const wrapper = btn.closest('.single-image-wrapper');
        const form = wrapper.closest('form');
        let hidden = form.querySelector('input[name="remove_' + fieldName + '"]');
        if (!hidden) {
            hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'remove_' + fieldName;
            form.appendChild(hidden);
        }
        hidden.value = '1';
        wrapper.style.display = 'none';
        if (fieldName === 'image') productImages.clearFeatured();
    }

    function addFaqRow() {
        const container = document.getElementById('faqsContainer');
        const count = container.querySelectorAll('.faq-question-field').length;
        const newIndex = count + 1;
        
        const qField = document.createElement('div');
        qField.className = 'field faq-question-field';
        qField.innerHTML = `<label class="faq-q-label">Question ${newIndex}</label><input name="faq_question[]" value="">`;
        
        const aField = document.createElement('div');
        aField.className = 'field faq-answer-field';
        aField.innerHTML = `
            <label class="faq-a-label">Answer ${newIndex}</label>
            <div style="display: flex; gap: 10px; align-items: flex-start;">
                <textarea name="faq_answer[]" style="min-height:70px; flex: 1;"></textarea>
                <button type="button" onclick="removeFaqRow(this)" style="background: none; border: none; color: #e74c3c; cursor: pointer; padding: 5px; margin-top: 5px;" title="Remove FAQ"><i class="fa-solid fa-trash"></i></button>
            </div>
        `;
        
        container.appendChild(qField);
        container.appendChild(aField);
    }

    function removeFaqRow(btn) {
        const aField = btn.closest('.faq-answer-field');
        const qField = aField.previousElementSibling;
        aField.remove();
        qField.remove();
        
        const qLabels = document.querySelectorAll('#faqsContainer .faq-q-label');
        const aLabels = document.querySelectorAll('#faqsContainer .faq-a-label');
        qLabels.forEach((lbl, idx) => lbl.innerText = 'Question ' + (idx + 1));
        aLabels.forEach((lbl, idx) => lbl.innerText = 'Answer ' + (idx + 1));
    }
</script>

@endsection

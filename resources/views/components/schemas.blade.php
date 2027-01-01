@php
    $schemaSiteUrl = \App\Helpers\SeoMetadata::canonicalUrl('/');
    $schemaPageUrl = $canonicalUrl ?? \App\Helpers\SeoMetadata::canonicalUrl(request()->path());
    $schemaLogo = \App\Helpers\ImageAssets::url('images/direct-custom-boxes.png');
    $schemaSettings = $siteSettings ?? [];

    $schemaImageUrl = function ($path) {
        if (empty($path)) {
            return null;
        }
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        $path = ltrim($path, '/');
        if (\Illuminate\Support\Str::startsWith($path, ['storage/', 'images/'])) {
            return \App\Helpers\ImageAssets::url($path);
        }
        if (\Illuminate\Support\Str::startsWith($path, 'uploads/')) {
            return file_exists(public_path($path))
                ? \App\Helpers\ImageAssets::url($path)
                : \App\Helpers\ImageAssets::url('storage/' . $path);
        }
        return \App\Helpers\ImageAssets::url('storage/' . $path);
    };

    $schemaProduct = isset($product) ? (array) $product : [];
    $schemaCategory = isset($category) ? (array) $category : [];
    $schemaBlog = isset($blog) ? (array) $blog : [];
    $schemaAuthor = isset($author) ? (array) $author : [];

    $schemaPageName = $title
        ?? ($schemaProduct['meta_title'] ?? $schemaProduct['title'] ?? null)
        ?? ($schemaCategory['meta_title'] ?? $schemaCategory['title'] ?? null)
        ?? ($schemaBlog['meta_title'] ?? $schemaBlog['title'] ?? null)
        ?? ($schemaAuthor['title'] ?? null)
        ?? (($settings ?? [])['meta_title'] ?? null)
        ?? (trim(request()->path(), '/') === ''
            ? 'Direct Custom Boxes'
            : ucwords(str_replace(['-', '/'], [' ', ' - '], trim(request()->path(), '/'))));

    $schemaPageDescription = $metaDescription
        ?? ($schemaProduct['meta_description'] ?? $schemaProduct['description'] ?? null)
        ?? ($schemaCategory['meta_description'] ?? $schemaCategory['description'] ?? null)
        ?? ($schemaBlog['meta_description'] ?? $schemaBlog['excerpt'] ?? null)
        ?? (($settings ?? [])['meta_description'] ?? null)
        ?? 'Custom rigid boxes and premium packaging solutions designed for brands and products.';
    $schemaPageName = \App\Helpers\SeoMetadata::text($schemaPageName);
    $schemaPageDescription = \App\Helpers\SeoMetadata::text($schemaPageDescription);

    $schemaBusinessId = $schemaSiteUrl . '#localbusiness';

    $schemaGraph = [];
    if (!empty($schemaProduct)) {
        $schemaGraph = \App\Support\ProductBusinessSchema::nodes(
            $schemaSettings,
            $schemaLogo,
            $schemaImageUrl('uploads/Home-Banner.webp')
        );
    } elseif (empty($schemaBlog)) {
        $schemaAddress = \App\Helpers\SeoMetadata::text(
            preg_replace('~<br\s*/?>~i', ' ', $schemaSettings['company_address'] ?? '')
        );
        $schemaSocialProfiles = \App\Support\SocialProfiles::fromSettings($schemaSettings);
        $schemaLatitude = $schemaSettings['company_latitude'] ?? null;
        $schemaLongitude = $schemaSettings['company_longitude'] ?? null;
        $schemaOpeningHours = preg_split('/\R/u', trim($schemaSettings['company_opening_hours'] ?? ''));
        $schemaOpeningHours = array_values(array_filter(array_map('trim', $schemaOpeningHours)));
        $schemaHeroImage = ($settings ?? [])['hero_image'] ?? null;

        $schemaGraph[] = array_filter([
            '@type' => 'LocalBusiness',
            '@id' => $schemaBusinessId,
            'name' => 'Direct Custom Boxes',
            'alternateName' => 'DirectCustomBoxes',
            'url' => $schemaSiteUrl,
            'logo' => $schemaLogo,
            'image' => $schemaImageUrl($schemaHeroImage ?: 'uploads/Home-Banner.webp'),
            'email' => $schemaSettings['company_email'] ?? null,
            'description' => 'Direct Custom Boxes is a custom packaging manufacturer offering personalized boxes in custom sizes, materials, styles, printing and finishes with a minimum order of 50 units, free design support and free delivery.',
            'telephone' => $schemaSettings['company_phone'] ?? null,
            'address' => $schemaAddress === '' ? null : [
                '@type' => 'PostalAddress',
                'streetAddress' => $schemaAddress,
            ],
            'sameAs' => $schemaSocialProfiles,
            'geo' => is_numeric($schemaLatitude) && is_numeric($schemaLongitude) ? [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $schemaLatitude,
                'longitude' => (float) $schemaLongitude,
            ] : null,
            'openingHours' => $schemaOpeningHours,
        ], fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    $schemaWebPageType = 'WebPage';
    if (request()->is('contact-us')) {
        $schemaWebPageType = 'ContactPage';
    } elseif (request()->is('about-us')) {
        $schemaWebPageType = 'AboutPage';
    } elseif (request()->is('search')) {
        $schemaWebPageType = 'SearchResultsPage';
    } elseif (
        request()->is('blog') ||
        request()->is('categories') ||
        request()->is('category') ||
        request()->is('category/*')
    ) {
        $schemaWebPageType = 'CollectionPage';
    } elseif (!empty($schemaAuthor)) {
        $schemaWebPageType = 'ProfilePage';
    }

    $schemaFaqs = [];
    if (!empty($faqs) && is_iterable($faqs)) {
        $schemaFaqs = $faqs;
    } elseif (!empty(($settings ?? [])['faqs']) && is_iterable($settings['faqs'])) {
        $schemaFaqs = $settings['faqs'];
    } elseif (!empty(($settings ?? [])['faq_page_sections']) && is_iterable($settings['faq_page_sections'])) {
        foreach ($settings['faq_page_sections'] as $faqSection) {
            $faqSectionArr = (array) $faqSection;
            if (!empty($faqSectionArr['faqs']) && is_iterable($faqSectionArr['faqs'])) {
                foreach ($faqSectionArr['faqs'] as $sectionFaq) {
                    $schemaFaqs[] = $sectionFaq;
                }
            }
        }
    }
    $schemaFaqEntities = collect($schemaFaqs)
        ->map(fn ($faq) => (array) $faq)
        ->filter(fn ($faq) => !empty(trim($faq['question'] ?? '')) && !empty(trim($faq['answer'] ?? '')))
        ->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => trim(strip_tags($faq['question'])),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => trim(strip_tags($faq['answer'])),
            ],
        ])
        ->values()
        ->all();
    if (!empty($schemaFaqEntities)) {
        $schemaGraph[] = [
            '@type' => 'FAQPage',
            '@id' => $schemaPageUrl . '#faq',
            'url' => $schemaPageUrl,
            'mainEntity' => $schemaFaqEntities,
        ];
    }

    if (!empty($schemaCategory) && !empty($products)) {
        $schemaListItems = collect($products)
            ->map(fn ($row) => (array) $row)
            ->filter(fn ($row) => !empty($row['slug']) && !empty($row['title']))
            ->unique('slug')
            ->values()
            ->map(fn ($row, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => \App\Helpers\SeoMetadata::text($row['title']),
                'url' => \App\Helpers\SeoMetadata::canonicalUrl($row['slug']),
            ])
            ->all();

        if (!empty($schemaListItems)) {
            $schemaItemListId = $schemaPageUrl . '#itemlist';
            $schemaGraph[] = [
                '@type' => 'ItemList',
                '@id' => $schemaItemListId,
                'name' => trim(strip_tags((string) $schemaPageName)),
                'description' => $schemaPageDescription,
                'url' => $schemaPageUrl,
                'itemListOrder' => 'https://schema.org/ItemListOrderAscending',
                'numberOfItems' => count($schemaListItems),
                'itemListElement' => $schemaListItems,
            ];
            // WebPage schema removed, skip mainEntity addition
        }
    }

    if (!empty($schemaCategory) || !empty($schemaProduct)) {
        $schemaCrumbs = [
            ['name' => 'Home', 'item' => $schemaSiteUrl],
        ];

        if (!empty($schemaProduct) && !empty($catHasPage)) {
            $schemaCrumbs[] = [
                'name' => $productCategory->title,
                'item' => \App\Helpers\SeoMetadata::canonicalUrl($productCategory->slug),
            ];
        }

        $schemaCrumbs[] = [
            'name' => $schemaProduct['title'] ?? $schemaCategory['title'] ?? $schemaPageName,
            'item' => $schemaPageUrl,
        ];

        $schemaGraph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $schemaPageUrl . '#breadcrumb',
            'itemListElement' => array_map(
                fn ($crumb, $index) => ['@type' => 'ListItem', 'position' => $index + 1] + $crumb,
                $schemaCrumbs,
                array_keys($schemaCrumbs)
            ),
        ];
    }

    if (!empty($schemaProduct)) {
        // Same images and order as the product page.
        $schemaProductImages = array_filter(array_map(
            fn ($image) => $schemaImageUrl($image['path']),
            \App\Support\ProductImages::forProduct($schemaProduct)
        ));

        $schemaGraph[] = array_filter([
            '@type' => 'Product',
            '@id' => $schemaPageUrl . '#product',
            'name' => $schemaProduct['title'] ?? $schemaPageName,
            'url' => $schemaPageUrl,
            'image' => array_values(array_unique($schemaProductImages)),
            'description' => \App\Helpers\SeoMetadata::text(
                $schemaProduct['description']
                ?? $schemaProduct['meta_description']
                ?? $schemaProduct['long_description']
                ?? ''
            ),
            'sku' => \App\Support\ProductSchema::sku($schemaProduct),
            'brand' => [
                '@type' => 'Brand',
                'name' => 'DirectCustomBoxes',
            ],
            // Rating, prices and SKU come from the product's admin fields.
            'aggregateRating' => \App\Support\ProductSchema::rating($schemaProduct),
            'offers' => \App\Support\ProductSchema::offer($schemaProduct, $schemaPageUrl),
        ], fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    if (!empty($schemaBlog)) {
        $schemaBlogAuthor = $schemaBlog['joined_author_name']
            ?? $schemaBlog['author_name']
            ?? 'Direct Custom Boxes';
        $schemaGraph[] = array_filter([
            '@type' => 'BlogPosting',
            '@id' => $schemaPageUrl . '#article',
            'headline' => \App\Helpers\SeoMetadata::text($schemaBlog['title'] ?? $schemaPageName),
            'description' => \App\Helpers\SeoMetadata::text(
                $schemaBlog['meta_description']
                ?? $schemaBlog['excerpt']
                ?? $schemaBlog['content']
                ?? ''
            ),
            'image' => $schemaImageUrl($schemaBlog['image'] ?? null),
            'datePublished' => $schemaBlog['publish_date'] ?? $schemaBlog['created_at'] ?? null,
            'dateModified' => $schemaBlog['updated_at'] ?? $schemaBlog['publish_date'] ?? null,
            'author' => [
                '@type' => !empty($schemaBlog['joined_author_name']) ? 'Person' : 'Organization',
                'name' => $schemaBlogAuthor,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Direct Custom Boxes',
                'url' => $schemaSiteUrl,
                'logo' => $schemaLogo,
            ],
        ], fn ($value) => $value !== null && $value !== '');
    }

    if (!empty($schemaAuthor)) {
        $schemaPersonId = $schemaPageUrl . '#person';
        $schemaGraph[] = array_filter([
            '@type' => 'Person',
            '@id' => $schemaPersonId,
            'name' => $schemaAuthor['title'] ?? $schemaPageName,
            'url' => $schemaPageUrl,
            'image' => $schemaImageUrl($schemaAuthor['image'] ?? null),
            'description' => \App\Helpers\SeoMetadata::text($schemaAuthor['description'] ?? ''),
            'worksFor' => ['@id' => $schemaBusinessId],
        ], fn ($value) => $value !== null && $value !== '');
    }

    if (!empty($schemaProduct)) {
        $schemaTypeOrder = array_flip(['Product', 'Organization', 'LocalBusiness', 'BreadcrumbList', 'FAQPage']);
        usort($schemaGraph, fn ($left, $right) =>
            ($schemaTypeOrder[$left['@type']] ?? 99) <=> ($schemaTypeOrder[$right['@type']] ?? 99)
        );
    }

    $schemaCustomPayload = \App\Support\ManualSchema::parse(
        $schemaProduct['schema']
        ?? $schemaCategory['schema']
        ?? $schemaBlog['schema']
        ?? ($page['schema'] ?? null)
        ?? (($settings ?? [])['schema'] ?? null)
        ?? ($schema ?? null)
    );

    $schemaPayload = $schemaCustomPayload ?? [
        '@context' => 'https://schema.org',
        '@graph' => $schemaGraph,
    ];
@endphp
<script type="application/ld+json">
{!! json_encode(
    $schemaPayload,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
) !!}
</script>

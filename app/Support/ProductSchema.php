<?php

namespace App\Support;

/**
 * Builds the values of the automatic Product schema that come from the
 * product's admin fields: rating, prices and SKU.
 */
class ProductSchema
{
    public const COUNTRIES = [
        'US' => 'United States', 'CA' => 'Canada', 'GB' => 'United Kingdom',
        'AU' => 'Australia', 'NZ' => 'New Zealand', 'IE' => 'Ireland',
        'IT' => 'Italy', 'DK' => 'Denmark', 'FI' => 'Finland', 'SE' => 'Sweden',
    ];

    /** Days: [min, max]. */
    private const HANDLING_DAYS = [1, 2];
    private const TRANSIT_DAYS = [7, 10];
    private const RETURN_DAYS = 180;

    /** SKU for products without one of their own, e.g. DCB0054. */
    public static function defaultSku($id): string
    {
        return 'DCB' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    }

    public static function sku(array $product): ?string
    {
        $sku = trim((string) ($product['sku'] ?? ''));

        return $sku !== '' ? $sku : (!empty($product['id']) ? self::defaultSku($product['id']) : null);
    }

    /** Only when both the rating and the review count are filled in. */
    public static function rating(array $product): ?array
    {
        $rating = (float) ($product['rating_value'] ?? 0);
        $reviews = (int) ($product['review_count'] ?? 0);
        if ($rating <= 0 || $reviews <= 0) {
            return null;
        }

        return [
            '@type' => 'AggregateRating',
            'ratingValue' => $rating,
            'reviewCount' => $reviews,
            'bestRating' => 5,
        ];
    }

    /** Only when the product has a price. */
    public static function offer(array $product, string $url): ?array
    {
        $regular = (float) ($product['price'] ?? 0);
        $sale = (float) ($product['sale_price'] ?? 0);
        $onSale = $regular > 0 && $sale > 0 && $sale < $regular;
        $current = $onSale || $regular <= 0 ? $sale : $regular;
        if ($current <= 0) {
            return null;
        }
        $updated = strtotime((string) ($product['updated_at'] ?? '')) ?: time();

        $offer = [
            '@type' => 'Offer',
            'url' => $url,
            'availability' => 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => ['@id' => config('seo.origin') . '/#organization'],
            'price' => number_format($current, 2, '.', ''),
            'priceCurrency' => 'USD',
            'validFrom' => date('Y-m-d', $updated),
            'priceValidUntil' => '2030-12-31',
        ];
        if ($onSale) {
            $offer['priceSpecification'] = [
                '@type' => 'UnitPriceSpecification',
                'name' => 'Regular Price',
                'price' => number_format($regular, 2, '.', ''),
                'priceCurrency' => 'USD',
                'priceType' => 'https://schema.org/StrikethroughPrice',
            ];
        }
        $offer['shippingDetails'] = self::shipping();
        $offer['hasMerchantReturnPolicy'] = [
            '@type' => 'MerchantReturnPolicy',
            'applicableCountry' => array_keys(self::COUNTRIES),
            'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
            'merchantReturnDays' => self::RETURN_DAYS,
            'returnMethod' => 'https://schema.org/ReturnByMail',
            'returnFees' => 'https://schema.org/FreeReturn',
            'refundType' => 'https://schema.org/FullRefund',
        ];

        return $offer;
    }

    private static function shipping(): array
    {
        $days = fn (array $range) => [
            '@type' => 'QuantitativeValue',
            'minValue' => $range[0],
            'maxValue' => $range[1],
            'unitCode' => 'DAY',
        ];

        $details = [];
        foreach (self::COUNTRIES as $country => $name) {
            $details[] = [
                '@type' => 'OfferShippingDetails',
                'name' => 'Standard Delivery',
                'shippingRate' => ['@type' => 'MonetaryAmount', 'value' => 0, 'currency' => 'USD'],
                'shippingDestination' => ['@type' => 'DefinedRegion', 'addressCountry' => $country],
                'deliveryTime' => [
                    '@type' => 'ShippingDeliveryTime',
                    'handlingTime' => $days(self::HANDLING_DAYS),
                    'transitTime' => $days(self::TRANSIT_DAYS),
                ],
            ];
        }

        return $details;
    }
}

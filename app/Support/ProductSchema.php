<?php

namespace App\Support;

/**
 * Builds the values of the automatic Product schema that come from the
 * product's admin fields: rating, prices and SKU.
 */
class ProductSchema
{
    private const BRAND = 'Direct Custom Boxes';

    /** Countries with free delivery, and the currency used in each. */
    private const SHIPPING = [
        'US' => 'USD', 'CA' => 'CAD', 'GB' => 'GBP', 'AU' => 'AUD', 'NZ' => 'NZD',
        'IE' => 'EUR', 'IT' => 'EUR', 'DK' => 'DKK', 'FI' => 'EUR', 'SE' => 'SEK',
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
        ];
    }

    /** Only when the product has a price. */
    public static function offer(array $product, string $url): ?array
    {
        $prices = self::prices($product);
        if (!$prices) {
            return null;
        }

        return [
            '@type' => 'Offer',
            'url' => $url,
            'availability' => 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => ['@type' => 'Organization', 'name' => self::BRAND],
            'priceSpecification' => $prices,
            'shippingDetails' => self::shipping(),
            'hasMerchantReturnPolicy' => [
                '@type' => 'MerchantReturnPolicy',
                'applicableCountry' => array_keys(self::SHIPPING),
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => self::RETURN_DAYS,
                'returnMethod' => 'https://schema.org/ReturnByMail',
                'returnFees' => 'https://schema.org/FreeReturn',
                'refundType' => 'https://schema.org/FullRefund',
            ],
        ];
    }

    /**
     * With both prices, the regular one is marked as crossed out and the sale
     * price is the current one. A single price is simply the current price.
     */
    private static function prices(array $product): array
    {
        $regular = (float) ($product['price'] ?? 0);
        $sale = (float) ($product['sale_price'] ?? 0);
        $onSale = $regular > 0 && $sale > 0 && $sale < $regular;
        $useSalePrice = $onSale || $regular <= 0;
        $current = $useSalePrice ? $sale : $regular;
        if ($current <= 0) {
            return [];
        }

        $price = fn (string $name, float $amount) => [
            '@type' => 'UnitPriceSpecification',
            'name' => $name,
            'price' => number_format($amount, 2, '.', ''),
            'priceCurrency' => 'USD',
        ];

        $prices = [];
        if ($onSale) {
            $prices[] = $price('Regular Price', $regular) + ['priceType' => 'https://schema.org/StrikethroughPrice'];
        }
        $updated = strtotime((string) ($product['updated_at'] ?? '')) ?: time();
        $prices[] = $price($useSalePrice ? 'Sale Price' : 'Price', $current) + [
            'validFrom' => date('Y-m-d', $updated),
            // Always the end of next year, so the price never shows as expired.
            'validThrough' => (date('Y') + 1) . '-12-31',
        ];

        return $prices;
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
        foreach (self::SHIPPING as $country => $currency) {
            $details[] = [
                '@type' => 'OfferShippingDetails',
                'name' => 'Standard delivery',
                'shippingRate' => ['@type' => 'MonetaryAmount', 'value' => 0, 'currency' => $currency],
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

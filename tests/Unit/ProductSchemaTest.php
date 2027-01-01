<?php

namespace Tests\Unit;

use App\Support\ProductSchema;
use Tests\TestCase;

class ProductSchemaTest extends TestCase
{
    private const URL = 'https://directcustomboxes.com/sample-boxes/';

    public function test_offer_uses_sale_price_as_current_and_marks_regular_price(): void
    {
        $offer = ProductSchema::offer(['price' => '0.35', 'sale_price' => '0.25'], self::URL);

        $regular = $offer['priceSpecification'];

        self::assertSame('Regular Price', $regular['name']);
        self::assertSame('0.35', $regular['price']);
        self::assertSame('https://schema.org/StrikethroughPrice', $regular['priceType']);
        self::assertSame('0.25', $offer['price']);
        self::assertSame('USD', $offer['priceCurrency']);
        self::assertArrayHasKey('validFrom', $offer);
        self::assertSame('2030-12-31', $offer['priceValidUntil']);
        $policy = $offer['hasMerchantReturnPolicy'];
        self::assertSame(180, $policy['merchantReturnDays']);
        self::assertSame(array_keys(ProductSchema::COUNTRIES), $policy['applicableCountry']);
        self::assertSame('https://schema.org/FreeReturn', $policy['returnFees']);
    }

    public function test_offer_uses_a_single_saved_price(): void
    {
        foreach (['price', 'sale_price'] as $field) {
            $offer = ProductSchema::offer([$field => '0.35'], self::URL);
            self::assertSame('0.35', $offer['price']);
            self::assertSame('USD', $offer['priceCurrency']);
            self::assertArrayNotHasKey('priceSpecification', $offer);
        }
        self::assertNull(ProductSchema::offer([], self::URL));
        self::assertSame('0.35', ProductSchema::offer(['price' => 0.35, 'sale_price' => 0.50], self::URL)['price']);
        foreach (ProductSchema::offer(['price' => 0.35], self::URL)['shippingDetails'] as $shipping) {
            self::assertSame('USD', $shipping['shippingRate']['currency']);
            self::assertSame(7, $shipping['deliveryTime']['transitTime']['minValue']);
            self::assertSame(10, $shipping['deliveryTime']['transitTime']['maxValue']);
        }
    }

    public function test_prices_keep_two_decimal_places_after_json_encoding(): void
    {
        $offer = ProductSchema::offer(['price' => '1.00', 'sale_price' => '0.10'], self::URL);
        $decoded = json_decode(json_encode($offer), true);

        self::assertSame('0.10', $decoded['price']);
        self::assertSame('1.00', $decoded['priceSpecification']['price']);
        foreach (['price', 'sale_price'] as $field) {
            $single = ProductSchema::offer([$field => '0.10'], self::URL);
            self::assertSame('0.10', json_decode(json_encode($single), true)['price']);
        }
    }

    public function test_aggregate_rating_uses_numeric_values_and_requires_both_fields(): void
    {
        self::assertSame([
            '@type' => 'AggregateRating',
            'ratingValue' => 4.6,
            'reviewCount' => 35,
            'bestRating' => 5,
        ], ProductSchema::rating(['rating_value' => '4.6', 'review_count' => '35']));

        self::assertNull(ProductSchema::rating(['rating_value' => '4.6']));
        self::assertNull(ProductSchema::rating(['review_count' => '35']));
    }
}

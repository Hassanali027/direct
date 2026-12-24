<?php

namespace Tests\Unit;

use App\Support\ProductSchema;
use PHPUnit\Framework\TestCase;

class ProductSchemaTest extends TestCase
{
    private const URL = 'https://directcustomboxes.com/sample-boxes/';

    public function test_offer_uses_sale_price_as_current_and_marks_regular_price(): void
    {
        $offer = ProductSchema::offer(['price' => '0.35', 'sale_price' => '0.25'], self::URL);

        [$regular, $sale] = $offer['priceSpecification'];

        self::assertSame('Regular Price', $regular['name']);
        self::assertSame('0.35', $regular['price']);
        self::assertSame('https://schema.org/StrikethroughPrice', $regular['priceType']);
        self::assertSame('Sale Price', $sale['name']);
        self::assertSame('0.25', $sale['price']);
        self::assertSame('USD', $sale['priceCurrency']);
        self::assertArrayNotHasKey('priceType', $sale);
        self::assertArrayNotHasKey('price', $offer);
    }

    public function test_offer_uses_a_single_saved_price(): void
    {
        foreach (['price' => 'Price', 'sale_price' => 'Sale Price'] as $field => $name) {
            $offer = ProductSchema::offer([$field => '0.35'], self::URL);
            $specs = $offer['priceSpecification'];

            self::assertCount(1, $specs);
            self::assertSame($name, $specs[0]['name']);
            self::assertSame('0.35', $specs[0]['price']);
            self::assertArrayNotHasKey('priceType', $specs[0]);
        }
    }

    public function test_aggregate_rating_uses_numeric_values_and_requires_both_fields(): void
    {
        self::assertSame([
            '@type' => 'AggregateRating',
            'ratingValue' => 4.6,
            'reviewCount' => 35,
        ], ProductSchema::rating(['rating_value' => '4.6', 'review_count' => '35']));

        self::assertNull(ProductSchema::rating(['rating_value' => '4.6']));
        self::assertNull(ProductSchema::rating(['review_count' => '35']));
    }
}

<?php

namespace App\Support;

use App\Helpers\SeoMetadata;

class ProductBusinessSchema
{
    public static function nodes(array $settings, string $logo, string $image): array
    {
        $origin = rtrim(config('seo.origin'), '/') . '/';
        $organizationId = $origin . '#organization';
        $businessId = $origin . '#localbusiness';
        $countries = array_keys(ProductSchema::COUNTRIES);
        $contact = [
            '@type' => 'ContactPoint',
            'email' => $settings['company_email'] ?? 'support@directcustomboxes.com',
            'contactType' => 'Customer Service',
            'areaServed' => $countries,
            'availableLanguage' => 'English',
        ];
        $phone = trim($settings['company_phone'] ?? '');
        if ($phone !== '') {
            $contact['telephone'] = $phone;
        }
        $address = [
            '@type' => 'PostalAddress',
            'streetAddress' => '2301 Gates Street',
            'addressLocality' => 'Lincoln Heights',
            'addressRegion' => 'CA',
            'postalCode' => '90031',
            'addressCountry' => 'US',
        ];
        $savedAddress = SeoMetadata::text(preg_replace('~<br\s*/?>~i', ', ', $settings['company_address'] ?? ''));
        if ($savedAddress !== '') {
            if (preg_match('/^(.+?),\s*([^,]+),\s*([A-Z]{2})\s+(\d{5}(?:-\d{4})?)(?:,?\s*(?:US|USA))?$/', $savedAddress, $parts)) {
                $address['streetAddress'] = trim($parts[1]);
                $address['addressLocality'] = trim($parts[2]);
                $address['addressRegion'] = $parts[3];
                $address['postalCode'] = $parts[4];
            } else {
                $address = ['@type' => 'PostalAddress', 'streetAddress' => $savedAddress];
            }
        }
        $socials = SocialProfiles::fromSettings($settings);
        $base = [
            'name' => 'DirectCustomBoxes',
            'alternateName' => 'Direct Custom Boxes',
            'url' => $origin,
            'logo' => $logo,
            'image' => $image,
            'email' => $contact['email'],
            'description' => 'DirectCustomBoxes is a custom packaging manufacturer offering personalized boxes in custom sizes, materials, styles, printing and finishes with a minimum order of 50 units, free design support and free delivery.',
            'address' => $address,
            'sameAs' => $socials,
            'contactPoint' => $contact,
        ];
        if ($phone !== '') {
            $base['telephone'] = $phone;
        }
        $organization = [
            '@type' => 'Organization',
            '@id' => $organizationId,
        ] + $base + [
            'location' => ['@id' => $businessId],
            'hasMerchantReturnPolicy' => [
                '@type' => 'MerchantReturnPolicy',
                '@id' => $origin . '#return-policy',
                'applicableCountry' => $countries,
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => 180,
                'returnMethod' => 'https://schema.org/ReturnByMail',
                'returnFees' => 'https://schema.org/FreeReturn',
                'refundType' => 'https://schema.org/FullRefund',
                'merchantReturnLink' => $origin . 'return-policy/',
            ],
        ];
        $latitude = is_numeric($settings['company_latitude'] ?? null) ? $settings['company_latitude'] : 34.0721829;
        $longitude = is_numeric($settings['company_longitude'] ?? null) ? $settings['company_longitude'] : -118.2066899;
        $hours = array_values(array_filter(array_map('trim', preg_split('/\R/', $settings['company_opening_hours'] ?? 'Mo-Fr 09:00-18:00'))));
        $business = [
            '@type' => 'LocalBusiness',
            '@id' => $businessId,
        ] + $base + [
            'parentOrganization' => ['@id' => $organizationId],
            'openingHours' => $hours,
            'paymentAccepted' => 'Credit Card, PayPal, Bank Transfer',
            'priceRange' => '$$$',
            'areaServed' => array_map(fn ($name) => ['@type' => 'Country', 'name' => $name], array_values(ProductSchema::COUNTRIES)),
            'department' => [
                '@type' => 'Organization',
                '@id' => $origin . '#customer-support',
                'name' => 'Customer Support',
                'contactPoint' => $contact,
            ],
        ];
        if (is_numeric($latitude) && is_numeric($longitude)) {
            $business['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $latitude,
                'longitude' => (float) $longitude,
            ];
        }

        return [$organization, $business];
    }
}

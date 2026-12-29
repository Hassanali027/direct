<?php

use App\Support\MinimumOrderCopy;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PUBLIC_FIELDS = [
        'admin_products' => ['title', 'description', 'long_description', 'moq', 'alt_text', 'meta_title', 'meta_description', 'meta_keywords', 'schema', 'image_details'],
        'admin_categories' => ['title', 'hero_title', 'hero_badge', 'hero_description', 'description', 'feature_description', 'feature_title', 'products_heading', 'products_description', 'why_choose_title', 'why_choose_description', 'meta_title', 'meta_description', 'meta_keywords', 'schema'],
        'admin_blogs' => ['title', 'excerpt', 'content', 'alt_text', 'meta_title', 'meta_description', 'meta_keywords', 'schema'],
        'admin_pages' => ['title', 'heading', 'content', 'alt_text', 'meta_title', 'meta_description', 'meta_keywords', 'schema'],
        'admin_product_faqs' => ['question', 'answer'],
        'admin_category_faqs' => ['question', 'answer'],
    ];

    private const HOMEPAGE_FIELDS = [
        'meta_title', 'meta_description', 'meta_keywords', 'schema', 'hero_title', 'hero_description',
        'content_section', 'faqs', 'faq_page_title', 'faq_meta_title', 'faq_meta_description',
        'faq_meta_keywords', 'faq_schema', 'faq_page_sections',
        'about_page_title', 'about_meta_title', 'about_meta_description', 'about_meta_keywords', 'about_schema',
    ];

    private const JSON_FIELDS = ['schema', 'image_details', 'faqs', 'faq_schema', 'faq_page_sections', 'about_schema'];

    public function up(): void
    {
        foreach (self::PUBLIC_FIELDS as $table => $fields) {
            $fields = array_values(array_intersect($fields, Schema::getColumnListing($table)));
            DB::table($table)->select(array_merge(['id'], $fields))->chunkById(200, function ($rows) use ($table, $fields) {
                foreach ($rows as $row) {
                    foreach ($fields as $field) {
                        $this->rewrite($table, $row->id, $field, $row->{$field}, $field);
                    }
                }
            });
        }

        DB::table('homepage_contents')
            ->whereIn('field_key', self::HOMEPAGE_FIELDS)
            ->select('id', 'field_key', 'value')
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    $this->rewrite('homepage_contents', $row->id, 'value', $row->value, $row->field_key);
                }
            });
    }

    private function rewrite(string $table, int $id, string $column, ?string $value, string $field): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $updated = in_array($field, self::JSON_FIELDS, true)
            ? MinimumOrderCopy::json($value)
            : MinimumOrderCopy::replace($value, $field);

        if ($updated !== $value) {
            DB::table($table)->where('id', $id)->where($column, $value)->update([$column => $updated]);
        }
    }

    public function down(): void
    {
        // The same wording may already exist on unrelated products, so it cannot be reversed safely.
    }
};

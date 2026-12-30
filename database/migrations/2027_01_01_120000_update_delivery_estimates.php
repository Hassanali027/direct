<?php

use App\Support\DeliveryTimes;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $fields = [
            'admin_products' => ['turnaround', 'description', 'long_description', 'meta_title', 'meta_description'],
            'admin_categories' => ['hero_description', 'description', 'feature_description', 'products_description', 'why_choose_description', 'meta_title', 'meta_description'],
            'admin_pages' => ['heading', 'content', 'meta_title', 'meta_description'],
            'admin_blogs' => ['excerpt', 'content', 'meta_title', 'meta_description'],
            'admin_product_faqs' => ['question', 'answer'],
            'admin_category_faqs' => ['question', 'answer'],
        ];
        foreach ($fields as $table => $columns) {
            $this->updateRows(DB::table($table), $table, $columns);
        }

        $home = DB::table('homepage_contents')->whereIn('field_key', [
            'hero_description', 'content_section', 'faqs', 'faq_page_sections',
            'meta_title', 'meta_description', 'faq_meta_description', 'about_meta_description',
        ]);
        $this->updateRows($home, 'homepage_contents', ['value']);
    }

    private function updateRows($query, string $table, array $columns): void
    {
        $query->select(array_merge(['id'], $columns))->chunkById(100, function ($rows) use ($table, $columns) {
            foreach ($rows as $row) {
                foreach ($columns as $column) {
                    $old = $row->{$column};
                    if ($old === null || stripos($old, 'day') === false) {
                        continue;
                    }
                    $new = DeliveryTimes::updateCopy($old, $column === 'turnaround');
                    if ($old !== $new) {
                        DB::table($table)->where('id', $row->id)->where($column, $old)->update([$column => $new]);
                    }
                }
            }
        });
    }

    public function down(): void
    {
        // Original admin-authored delivery estimates differ by record.
    }
};

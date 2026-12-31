<?php

use App\Support\DeliveryTimes;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const FIELDS = [
        'admin_products' => ['turnaround', 'description', 'long_description', 'meta_title', 'meta_description'],
        'admin_categories' => ['hero_description', 'description', 'feature_description', 'products_description', 'why_choose_description', 'meta_title', 'meta_description'],
        'admin_pages' => ['heading', 'content', 'meta_title', 'meta_description'],
        'admin_blogs' => ['excerpt', 'content', 'meta_title', 'meta_description'],
        'admin_product_faqs' => ['question', 'answer'],
        'admin_category_faqs' => ['question', 'answer'],
        'homepage_contents' => ['value'],
    ];

    public function up(): void
    {
        foreach (self::FIELDS as $table => $columns) {
            DB::table($table)->select(array_merge(['id'], $columns))->chunkById(100, function ($rows) use ($table, $columns) {
                foreach ($rows as $row) {
                    foreach ($columns as $column) {
                        $old = $row->{$column};
                        if ($old === null || stripos($old, 'rush') === false) {
                            continue;
                        }
                        $new = DeliveryTimes::updateRush($old);
                        if ($new !== $old) {
                            DB::table($table)->where('id', $row->id)->where($column, $old)->update([$column => $new]);
                        }
                    }
                }
            });
        }
    }

    public function down(): void
    {
        // The earlier rush wording differed by record, so it cannot be restored.
    }
};

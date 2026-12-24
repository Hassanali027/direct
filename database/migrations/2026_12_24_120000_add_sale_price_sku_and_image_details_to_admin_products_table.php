<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * sale_price and sku are used in the Product schema; the existing price column
 * is the regular price. image_details holds the order, alt text and caption of
 * the product's images. All of them are optional.
 */
return new class extends Migration {
    public function up()
    {
        Schema::table('admin_products', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_products', 'sale_price')) {
                $table->decimal('sale_price', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('admin_products', 'sku')) {
                $table->string('sku', 100)->nullable()->after('sale_price');
            }
            if (!Schema::hasColumn('admin_products', 'image_details')) {
                $table->longText('image_details')->nullable()->after('images');
            }
        });
    }

    public function down()
    {
        Schema::table('admin_products', function (Blueprint $table) {
            foreach (['sale_price', 'sku', 'image_details'] as $column) {
                if (Schema::hasColumn('admin_products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

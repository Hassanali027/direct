<?php

namespace App\Console\Commands;

use App\Support\ResponsiveUploads;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/** Makes the small copies of all product and category images in one go. */
class OptimizeUploads extends Command
{
    protected $signature = 'images:optimize';
    protected $description = 'Make small WebP copies of the images uploaded in admin';

    public function handle()
    {
        $paths = [];
        foreach (DB::table('admin_products')->get(['image', 'hover_image', 'images']) as $product) {
            $paths[] = $product->image;
            $paths[] = $product->hover_image;
            $paths = array_merge($paths, \App\Support\ProductImages::decode($product->images));
        }
        foreach (DB::table('admin_categories')->get(['image', 'hero_image', 'banner_image']) as $category) {
            array_push($paths, $category->image, $category->hero_image, $category->banner_image);
        }
        $paths = array_unique(array_filter(array_map([\App\Support\ProductImages::class, 'normalize'], array_filter($paths, 'is_string'))));

        $done = 0;
        $this->withProgressBar($paths, function ($path) use (&$done) {
            $done += ResponsiveUploads::generate($path) ? 1 : 0;
        });
        $this->newLine();
        $this->info($done . ' of ' . count($paths) . ' images have small copies. The others are missing, very small or cannot be resized; they are shown as they are.');

        return 0;
    }
}

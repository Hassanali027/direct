<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AboutUsController extends Controller
{
    public function index(){
        $rows = DB::table('homepage_contents')->where('section', 'about_us_page')->get();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row->field_key] = $row->value;
        }

        $metadata = \App\Helpers\SeoMetadata::forStatic('about', $settings['about_meta_title'] ?? null, $settings['about_meta_description'] ?? null);
        ['title' => $title, 'metaDescription' => $metaDescription] = $metadata;
        $metaKeywords = $settings['about_meta_keywords'] ?? '';
        $robots = $settings['about_robots'] ?? 'index,follow';

        $schema = $settings['about_schema'] ?? null;

        return view('aboutUs', compact('title', 'metaDescription', 'metaKeywords', 'robots', 'schema'));
    }
}

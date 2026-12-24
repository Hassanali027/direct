<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhyChooseUsController extends Controller
{
    public function index()
    {
        return view('whyChooseUs', \App\Helpers\SeoMetadata::forStatic('why_choose_us') + ['robots' => 'index,follow']);
    }
}

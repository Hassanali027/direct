<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminFaqPageController extends Controller
{
    public function getSettings(): array
    {
        $defaults = [
            'faq_page_title' => 'Frequently Asked Questions',
            'faq_page_slug' => 'frequently-asked-questions',
            'faq_meta_title' => config('seo.faq.title'),
            'faq_meta_description' => config('seo.faq.description'),
            'faq_meta_keywords' => '',
            'faq_robots' => 'index,follow',
            'faq_page_sections' => []
        ];

        try {
            $rows = DB::table('homepage_contents')
                ->where('section', 'faq_page')
                ->get();
                
            if ($rows->count() > 0) {
                $settings = [];
                foreach ($rows as $row) {
                    $key = $row->field_key;
                    $val = $row->value;
                    $type = $row->value_type;

                    if ($type === 'json' || $type === 'array') {
                        $settings[$key] = json_decode($val, true) ?: [];
                    } else {
                        $settings[$key] = $val;
                    }
                }
                return array_merge($defaults, $settings);
            }
        } catch (\Exception $e) {
            // Fallback
        }

        return $defaults;
    }

    public function edit()
    {
        $settings = $this->getSettings();
        return view('admin.faq_page_settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'faq_page_title' => 'required|string|max:255',
            'faq_page_slug' => 'required|string|max:255',
            'faq_meta_title' => 'nullable|string|max:255',
            'faq_meta_description' => 'nullable|string',
            'faq_meta_keywords' => 'nullable|string|max:255',
            'faq_robots' => 'nullable|string|max:50',
            'faq_schema' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if (\App\Support\ManualSchema::parse($value) === null) {
                    $fail('Enter valid JSON-LD. You can paste JSON or a JSON-LD script.');
                }
            }],
            'headings' => 'nullable|array',
            'questions' => 'nullable|array',
            'answers' => 'nullable|array',
        ]);

        $settings = $this->getSettings();
        $settings['faq_page_title'] = $request->input('faq_page_title');
        $settings['faq_page_slug'] = Str::slug($request->input('faq_page_slug'));
        $settings['faq_meta_title'] = $request->input('faq_meta_title');
        $settings['faq_meta_description'] = $request->input('faq_meta_description');
        $settings['faq_meta_keywords'] = $request->input('faq_meta_keywords');
        $settings['faq_robots'] = $request->input('faq_robots', 'index,follow');
        $settings['faq_schema'] = $request->input('faq_schema');

        // Reconstruct the sections JSON
        $sections = [];
        $headings = (array) $request->input('headings', []);
        $questionsInput = (array) $request->input('questions', []);
        $answersInput = (array) $request->input('answers', []);

        foreach ($headings as $index => $headingText) {
            if (empty(trim($headingText))) continue;

            $faqs = [];
            $qs = $questionsInput[$index] ?? [];
            $as = $answersInput[$index] ?? [];

            foreach ($qs as $qIndex => $qText) {
                $aText = $as[$qIndex] ?? '';
                if (!empty(trim($qText)) && !empty(trim($aText))) {
                    $faqs[] = [
                        'question' => trim($qText),
                        'answer' => trim($aText)
                    ];
                }
            }

            $sections[] = [
                'heading' => trim($headingText),
                'faqs' => $faqs
            ];
        }

        $settings['faq_page_sections'] = $sections;

        foreach ($settings as $key => $value) {
            $isJson = is_array($value);
            $strValue = $isJson ? json_encode($value) : (string) $value;

            DB::table('homepage_contents')->updateOrInsert(
                ['section' => 'faq_page', 'field_key' => $key],
                [
                    'value' => $strValue,
                    'value_type' => $isJson ? 'json' : 'string',
                    'updated_at' => now()
                ]
            );
        }

        return redirect()->back()->with('success', 'FAQ Page Settings updated successfully!');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFooterController extends Controller
{
    private function getSettingsPath(): string
    {
        return storage_path('app/site-settings.json');
    }

    public function getSettings(): array
    {
        $defaults = [
            'company_email' => config('mail.support_address'),
            'company_phone' => '',
            'company_address' => config('company.address'),
            'company_opening_hours' => config('company.opening_hours'),
            'footer_categories' => [],
            'footer_quick_links' => [],
            'social_facebook' => 'https://www.facebook.com/premiumboxesusa',
            'social_twitter' => '',
            'social_instagram' => 'https://www.instagram.com/premiumboxes.usa/',
            'social_pinterest' => 'https://www.pinterest.com/premiumboxesusa/',
            'social_linkedin' => 'https://www.linkedin.com/company/premium-boxes-usa/',
            'social_youtube' => '',
            'social_tiktok' => ''
        ];

        try {
            $rows = DB::table('homepage_contents')
                ->whereIn('section', ['footer', 'company_info', 'social_links'])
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
                        $settings[$key] = $val ?? '';
                    }
                }
                $merged = array_merge($defaults, $settings);
                foreach (['company_email', 'company_phone', 'company_address'] as $contactKey) {
                    if (array_key_exists($contactKey, $merged) && $merged[$contactKey] === null) {
                        $merged[$contactKey] = '';
                    }
                }
                return $merged;
            }
        } catch (\Exception $e) {
            // Fallback
        }

        $path = $this->getSettingsPath();
        if (file_exists($path)) {
            $data = json_decode(file_get_contents($path), true);
            if (is_array($data)) {
                $merged = array_merge($defaults, $data);
                foreach (['company_email', 'company_phone', 'company_address'] as $contactKey) {
                    if (array_key_exists($contactKey, $merged) && $merged[$contactKey] === null) {
                        $merged[$contactKey] = '';
                    }
                }
                return $merged;
            }
        }

        return $defaults;
    }

    public function edit()
    {
        $settings = $this->getSettings();
        $categories = DB::table('admin_categories')->get()->map(fn($r) => (array)$r)->all();
        
        return view('admin.footer_settings', compact('settings', 'categories'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'company_email' => 'nullable|email|max:255',
            'company_phone' => 'nullable|string|max:100',
            'company_address' => 'required|string',
            'company_latitude' => 'nullable|required_with:company_longitude|numeric|between:-90,90',
            'company_longitude' => 'nullable|required_with:company_latitude|numeric|between:-180,180',
            'company_opening_hours' => 'nullable|string|max:500',
            'footer_categories' => 'nullable|array',
            'footer_quick_links_names' => 'nullable|array',
            'footer_quick_links_urls' => 'nullable|array',
            'social_facebook' => 'nullable|url|max:255',
            'social_twitter' => 'nullable|url|max:255',
            'social_instagram' => 'nullable|url|max:255',
            'social_pinterest' => 'nullable|url|max:255',
            'social_linkedin' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            'social_tiktok' => 'nullable|url|max:255',
        ]);

        $settings = $this->getSettings();

        $settings['company_email'] = $request->input('company_email') ?: '';
        $settings['company_phone'] = $request->input('company_phone') ?: '';
        $settings['company_address'] = $request->input('company_address');
        $settings['company_latitude'] = $request->input('company_latitude');
        $settings['company_longitude'] = $request->input('company_longitude');
        $settings['company_opening_hours'] = $request->input('company_opening_hours');
        $settings['social_facebook'] = $request->input('social_facebook');
        $settings['social_twitter'] = $request->input('social_twitter');
        $settings['social_instagram'] = $request->input('social_instagram');
        $settings['social_pinterest'] = $request->input('social_pinterest');
        $settings['social_linkedin'] = $request->input('social_linkedin');
        $settings['social_youtube'] = $request->input('social_youtube');
        $settings['social_tiktok'] = $request->input('social_tiktok');
        $settings['footer_categories'] = array_map('intval', (array) $request->input('footer_categories', []));

        $quickLinks = [];
        $names = (array) $request->input('footer_quick_links_names', []);
        $urls = (array) $request->input('footer_quick_links_urls', []);

        foreach ($names as $i => $name) {
            if (!empty(trim($name))) {
                $quickLinks[] = [
                    'name' => trim($name),
                    'url' => trim($urls[$i] ?? '#')
                ];
            }
        }
        $settings['footer_quick_links'] = $quickLinks;

        foreach ($settings as $key => $value) {
            $valueType = 'text';
            $section = 'company_info';

            if (in_array($key, ['footer_categories', 'footer_quick_links'])) {
                $section = 'footer';
                $valueType = 'json';
                $value = json_encode($value);
            } elseif (str_starts_with($key, 'social_')) {
                $section = 'social_links';
            }

            // Write only fields whose value changed, so saving without edits
            // keeps updated_at (and the sitemap dates built from it) as they were.
            $existing = DB::table('homepage_contents')->where('field_key', $key)->first();
            if ($existing) {
                if ((string) $existing->value === (string) $value && $existing->section === $section && $existing->value_type === $valueType) {
                    continue;
                }
                DB::table('homepage_contents')->where('id', $existing->id)->update([
                    'section' => $section,
                    'value' => $value,
                    'value_type' => $valueType,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('homepage_contents')->insert([
                    'field_key' => $key,
                    'section' => $section,
                    'value' => $value,
                    'value_type' => $valueType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        file_put_contents($this->getSettingsPath(), json_encode($settings, JSON_PRETTY_PRINT));

        return redirect()->route('admin.footer.edit')->with('success', 'Footer & Company settings updated successfully.');
    }
}

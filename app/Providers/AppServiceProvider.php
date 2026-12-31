<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    private function footerSettingsBackup(): array
    {
        $path = storage_path('app/site-settings.json');

        if (!file_exists($path)) {
            return [];
        }

        $settings = json_decode(file_get_contents($path), true);

        return is_array($settings) ? $settings : [];
    }

    public function register()
    {
        //
    }

    public function boot()
    {
        // Laravel 9+ convenience directives backported for Laravel 8 compatibility
        Blade::directive('checked', function ($expression) {
            return "<?php if ({$expression}): echo 'checked'; endif; ?>";
        });
        Blade::directive('selected', function ($expression) {
            return "<?php if ({$expression}): echo 'selected'; endif; ?>";
        });

        // Shared hosts sometimes point APP_URL at "/public" or misconfigure SCRIPT_NAME.
        // Keep generated links, assets, canonicals and schemas on the clean domain instead.
        $configuredUrl = rtrim((string) config('app.url'), '/');
        $cleanUrl = preg_replace('#/public$#i', '', $configuredUrl);
        if ($cleanUrl && $cleanUrl !== 'http://localhost') {
            URL::forceRootUrl($cleanUrl);
        }

        // Share all categories with every view so the header nav dropdown works dynamically
        View::composer('*', function ($view) {
            static $shared = null;
            if ($shared !== null) {
                $view->with($shared);
                return;
            }

            try {
                $allCats = DB::table('admin_categories')
                    ->select('id', 'title', 'slug', 'parent_id', 'icon')
                    ->where('show_in_nav', 1)
                    ->where('status', 'published')
                    ->get()
                    ->map(fn($r) => (array) $r)
                    ->all();
                $view->with('navCategories', $allCats);

                // Load Global Settings for Header/Footer
                $defaults = [
                    'company_email' => config('mail.support_address'),
                    'company_phone' => '',
                    'company_address' => config('company.address'),
                    'company_opening_hours' => config('company.opening_hours'),
                    'footer_categories' => [],
                    'footer_quick_links' => []
                ];
                
                $rows = DB::table('homepage_contents')
                    ->whereIn('section', ['footer', 'company_info', 'social_links'])
                    ->get();
                    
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
                
                // The admin settings page also keeps a JSON backup. Use it here
                // as well so a deployment cannot make the public footer fall
                // back to the placeholder details while the backup is present.
                $siteSettings = array_merge($defaults, $this->footerSettingsBackup(), $settings);

                // If any contact detail was cleared/saved as null, convert it to empty string
                foreach (['company_email', 'company_phone', 'company_address'] as $contactKey) {
                    if (array_key_exists($contactKey, $siteSettings) && $siteSettings[$contactKey] === null) {
                        $siteSettings[$contactKey] = '';
                    }
                }

                $view->with('siteSettings', $siteSettings);
            } catch (\Exception $e) {
                $view->with('navCategories', []);
                $view->with('siteSettings', array_merge([
                    'company_email' => config('mail.support_address'),
                    'company_phone' => '',
                    'company_address' => config('company.address'),
                    'company_opening_hours' => config('company.opening_hours'),
                    'footer_categories' => [],
                    'footer_quick_links' => []
                ], $this->footerSettingsBackup()));
            }

            $data = $view->getData();
            $hoursLabel = \App\Support\OpeningHours::label($data['siteSettings']['company_opening_hours'] ?? null);
            $view->with('companyHoursLabel', $hoursLabel);
            $shared = [
                'navCategories' => $data['navCategories'],
                'siteSettings' => $data['siteSettings'],
                'companyHoursLabel' => $hoursLabel,
            ];
        });
    }
}

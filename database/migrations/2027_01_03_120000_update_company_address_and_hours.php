<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $settings = [
                'company_address' => '2301 Gates Street<br>Lincoln Heights, CA 90031',
                'company_opening_hours' => 'Mo-Fr 09:00-18:00',
                'company_latitude' => null,
                'company_longitude' => null,
            ];

            foreach ($settings as $key => $value) {
                DB::table('homepage_contents')
                    ->whereIn('section', ['footer', 'company_info', 'social_links'])
                    ->where('field_key', $key)
                    ->update(['value' => $value, 'updated_at' => now()]);

                DB::table('homepage_contents')->insertOrIgnore([
                    'section' => 'company_info',
                    'field_key' => $key,
                    'value' => $value,
                    'value_type' => 'text',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        // Previous settings were editable and may differ across deployments.
    }
};

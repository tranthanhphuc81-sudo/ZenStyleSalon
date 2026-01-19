<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\SalonSetting;

echo "=== Checking Salon Settings ===\n\n";

$count = SalonSetting::count();
echo "Total settings: $count\n\n";

if ($count > 0) {
    echo "Current Settings:\n";
    $settings = SalonSetting::all();
    foreach ($settings as $setting) {
        echo "  - {$setting->key} ({$setting->type}): {$setting->value}\n";
        echo "    Description: {$setting->description}\n";
    }

    // Ensure currency settings exist - add missing keys with defaults
    $defaults = [
        'currency_locale' => ['value' => 'vi-VN', 'type' => 'string', 'description' => 'Locale used for currency formatting in frontend (e.g., vi-VN, en-US)'],
        'currency_code' => ['value' => 'VND', 'type' => 'string', 'description' => 'Currency code used for formatting (e.g., VND, USD)'],
        'currency_fraction_digits' => ['value' => '0', 'type' => 'integer', 'description' => 'Number of fraction digits to display for currency (default 0 for VND)']
    ];

    foreach ($defaults as $key => $meta) {
        $exists = SalonSetting::where('key', $key)->exists();
        if (!$exists) {
            DB::table('salon_settings')->insert([
                'key' => $key,
                'value' => $meta['value'],
                'type' => $meta['type'],
                'description' => $meta['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "Inserted missing setting: {$key}\n";
        }
    }

} else {
    echo "❌ No settings found! Running seeder...\n\n";
    
    // Insert default settings manually
    DB::table('salon_settings')->insert([
        [
            'key' => 'max_concurrent_appointments',
            'value' => '5',
            'type' => 'integer',
            'description' => 'Maximum number of concurrent appointments (salon capacity)',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'max_daily_appointments',
            'value' => '30',
            'type' => 'integer',
            'description' => 'Maximum number of appointments per day',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'working_hours_start',
            'value' => '09:00',
            'type' => 'string',
            'description' => 'Salon opening time',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'working_hours_end',
            'value' => '18:00',
            'type' => 'string',
            'description' => 'Salon closing time',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'enable_capacity_check',
            'value' => 'true',
            'type' => 'boolean',
            'description' => 'Enable salon capacity checking',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'capacity_warning_threshold',
            'value' => '80',
            'type' => 'integer',
            'description' => 'Show warning when capacity reaches this percentage',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'enable_waiting_list',
            'value' => 'false',
            'type' => 'boolean',
            'description' => 'Enable waiting list when salon is at full capacity',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        // Currency / Localization settings
        [
            'key' => 'currency_locale',
            'value' => 'vi-VN',
            'type' => 'string',
            'description' => 'Locale used for currency formatting in frontend (e.g., vi-VN, en-US)',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'currency_code',
            'value' => 'VND',
            'type' => 'string',
            'description' => 'Currency code used for formatting (e.g., VND, USD)',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'key' => 'currency_fraction_digits',
            'value' => '0',
            'type' => 'integer',
            'description' => 'Number of fraction digits to display for currency (default 0 for VND)',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    
    echo "✅ Default settings inserted!\n\n";
    
    echo "Settings after insert:\n";
    $settings = SalonSetting::all();
    foreach ($settings as $setting) {
        echo "  - {$setting->key}: {$setting->value}\n";
    }
}

echo "\n=== Testing SalonSetting Methods ===\n\n";

echo "Get max_concurrent_appointments: " . SalonSetting::getValue('max_concurrent_appointments') . "\n";
echo "Get max_daily_appointments: " . SalonSetting::getValue('max_daily_appointments') . "\n";
echo "Get enable_capacity_check: " . (SalonSetting::getValue('enable_capacity_check') ? 'true' : 'false') . "\n";

echo "\n✅ Salon settings initialized successfully!\n";

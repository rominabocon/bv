<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'judd@brightvessel.com'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Judd Dunagan',
                'password' => Hash::make((string) config('app.admin_password')),
                'role' => 'admin',
            ]
        );

        $defaults = [
            'email_unanswered_high_hours' => '24',
            'email_unanswered_critical_hours' => '48',
            'client_silent_days' => '14',
            'health_score_at_risk' => '60',
            'health_score_high_value_threshold' => '70',
            'sop_compliance_warning' => '80',
            'qa_bottleneck_hours' => '48',
            'contract_renewal_warning_days' => '30',
            'contract_renewal_early_days' => '60',
            'profit_margin_warning' => '40',
        ];

        foreach ($defaults as $key => $value) {
            $setting = Setting::query()->where('key', $key)->first();

            if (! $setting) {
                $setting = new Setting;
                $setting->id = (string) Str::uuid();
                $setting->key = $key;
            }

            $setting->value = $value;
            $setting->updated_at = now();
            $setting->save();
        }

        if (TeamMember::query()->exists()) {
            return;
        }
    }
}

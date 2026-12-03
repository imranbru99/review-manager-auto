<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ReviewManagerAutoRecord;
use App\Models\ReviewManagerAutoParty;
use App\Models\ReviewManagerAutoCash;
use App\Models\ReviewManagerAutoCrew;
use App\Models\ReviewManagerAutoSupply;
use App\Models\ReviewManagerAutoDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Goldenbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000773',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@review-manager-auto.test'],
            [
                'name' => 'Hana Park Goldenbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000007731',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@review-manager-auto.test'],
            [
                'name' => 'Kenji Kim Goldenbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000007732',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenbarn',
            'legal_name' => 'Goldenbarn Review Manager Auto',
            'tagline' => 'Review Manager Auto in Shanghai',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '873 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000773',
            'company_email' => 'hello@review-manager-auto.test',
            'whatsapp' => '8600000773',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'GOLD-0773',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ReviewManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Review Manager Auto record 1 · Hana Park Goldenbarn · Goldenbarn'],
            [
                'job_card' => 'Review Manager Auto record 1 · Hana Park Goldenbarn · Goldenbarn',
                'plate_no' => 'Shanghai Plate 1',
                'due_on' => '2026-12-18',
                'external_ref' => 'Shanghai External reference 1',
                'renewal_on' => '2026-12-18',
                'sequence_no' => 55
            ]
        );
        ReviewManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Review Manager Auto record 2 · Kenji Kim Goldenbarn · Goldenbarn'],
            [
                'job_card' => 'Review Manager Auto record 2 · Kenji Kim Goldenbarn · Goldenbarn',
                'plate_no' => 'Shanghai Plate 2',
                'due_on' => '2026-12-19',
                'external_ref' => 'Shanghai External reference 2',
                'renewal_on' => '2026-12-19',
                'sequence_no' => 60
            ]
        );
        ReviewManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Review Manager Auto record 3 · Mei Park Goldenbarn · Goldenbarn'],
            [
                'job_card' => 'Review Manager Auto record 3 · Mei Park Goldenbarn · Goldenbarn',
                'plate_no' => 'Shanghai Plate 3',
                'due_on' => '2026-12-20',
                'external_ref' => 'Shanghai External reference 3',
                'renewal_on' => '2026-12-20',
                'sequence_no' => 65
            ]
        );
        ReviewManagerAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Review Manager Auto record 4 · Sora Kim Goldenbarn · Goldenbarn'],
            [
                'job_card' => 'Review Manager Auto record 4 · Sora Kim Goldenbarn · Goldenbarn',
                'plate_no' => 'Shanghai Plate 4',
                'due_on' => '2026-12-21',
                'external_ref' => 'Shanghai External reference 4',
                'renewal_on' => '2026-12-21',
                'sequence_no' => 70
            ]
        );
        ReviewManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Auto party 1 · Minh Park Goldenbarn · Goldenbarn'],
            [
                'account_name' => 'Review Manager Auto party 1 · Minh Park Goldenbarn · Goldenbarn',
                'contact_name' => 'Minh Park Goldenbarn',
                'priority_band' => 'low',
                'location_name' => 'Minh Park Goldenbarn',
                'window_start' => '2026-12-18 08:15:00',
                'tax_amount' => 338.00
            ]
        );
        ReviewManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Auto party 2 · Aya Kim Goldenbarn · Goldenbarn'],
            [
                'account_name' => 'Review Manager Auto party 2 · Aya Kim Goldenbarn · Goldenbarn',
                'contact_name' => 'Aya Kim Goldenbarn',
                'priority_band' => 'normal',
                'location_name' => 'Aya Kim Goldenbarn',
                'window_start' => '2026-12-19 09:15:00',
                'tax_amount' => 362.00
            ]
        );
        ReviewManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Auto party 3 · Wei Park Goldenbarn · Goldenbarn'],
            [
                'account_name' => 'Review Manager Auto party 3 · Wei Park Goldenbarn · Goldenbarn',
                'contact_name' => 'Wei Park Goldenbarn',
                'priority_band' => 'high',
                'location_name' => 'Wei Park Goldenbarn',
                'window_start' => '2026-12-20 10:15:00',
                'tax_amount' => 386.00
            ]
        );
        ReviewManagerAutoParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Auto party 4 · Haruto Kim Goldenbarn · Goldenbarn'],
            [
                'account_name' => 'Review Manager Auto party 4 · Haruto Kim Goldenbarn · Goldenbarn',
                'contact_name' => 'Haruto Kim Goldenbarn',
                'priority_band' => 'urgent',
                'location_name' => 'Haruto Kim Goldenbarn',
                'window_start' => '2026-12-21 11:15:00',
                'tax_amount' => 410.00
            ]
        );
        ReviewManagerAutoCash::query()->updateOrCreate(
            ['reference_code' => 'Review Manager Auto cash 1 · Linh Park Goldenbarn · Goldenbarn'],
            [
                'reference_code' => 'Review Manager Auto cash 1 · Linh Park Goldenbarn · Goldenbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        ReviewManagerAutoCash::query()->updateOrCreate(
            ['reference_code' => 'Review Manager Auto cash 2 · Jiwoo Kim Goldenbarn · Goldenbarn'],
            [
                'reference_code' => 'Review Manager Auto cash 2 · Jiwoo Kim Goldenbarn · Goldenbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        ReviewManagerAutoCash::query()->updateOrCreate(
            ['reference_code' => 'Review Manager Auto cash 3 · An Park Goldenbarn · Goldenbarn'],
            [
                'reference_code' => 'Review Manager Auto cash 3 · An Park Goldenbarn · Goldenbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        ReviewManagerAutoCash::query()->updateOrCreate(
            ['reference_code' => 'Review Manager Auto cash 4 · Riku Kim Goldenbarn · Goldenbarn'],
            [
                'reference_code' => 'Review Manager Auto cash 4 · Riku Kim Goldenbarn · Goldenbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        ReviewManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Review Manager Auto crew 1 · Hana Park Goldenbarn · Goldenbarn'],
            [
                'phone_no' => 'Review Manager Auto crew 1 · Hana Park Goldenbarn · Goldenbarn',
                'hired_on' => '2026-12-18',
                'hours_week' => 55,
                'station_name' => 'Hana Park Goldenbarn',
                'review_on' => '2026-12-18',
                'shift_name' => 'open'
            ]
        );
        ReviewManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Review Manager Auto crew 2 · Kenji Kim Goldenbarn · Goldenbarn'],
            [
                'phone_no' => 'Review Manager Auto crew 2 · Kenji Kim Goldenbarn · Goldenbarn',
                'hired_on' => '2026-12-19',
                'hours_week' => 60,
                'station_name' => 'Kenji Kim Goldenbarn',
                'review_on' => '2026-12-19',
                'shift_name' => 'mid'
            ]
        );
        ReviewManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Review Manager Auto crew 3 · Mei Park Goldenbarn · Goldenbarn'],
            [
                'phone_no' => 'Review Manager Auto crew 3 · Mei Park Goldenbarn · Goldenbarn',
                'hired_on' => '2026-12-20',
                'hours_week' => 65,
                'station_name' => 'Mei Park Goldenbarn',
                'review_on' => '2026-12-20',
                'shift_name' => 'close'
            ]
        );
        ReviewManagerAutoCrew::query()->updateOrCreate(
            ['phone_no' => 'Review Manager Auto crew 4 · Sora Kim Goldenbarn · Goldenbarn'],
            [
                'phone_no' => 'Review Manager Auto crew 4 · Sora Kim Goldenbarn · Goldenbarn',
                'hired_on' => '2026-12-21',
                'hours_week' => 70,
                'station_name' => 'Sora Kim Goldenbarn',
                'review_on' => '2026-12-21',
                'shift_name' => 'night'
            ]
        );
        ReviewManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Auto supply 1 · Minh Park Goldenbarn · Goldenbarn'],
            [
                'sku_code' => 'Review Manager Auto supply 1 · Minh Park Goldenbarn · Goldenbarn',
                'last_cost' => 371.00,
                'next_delivery' => '2026-12-18',
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Shanghai Tax number 1'
            ]
        );
        ReviewManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Auto supply 2 · Aya Kim Goldenbarn · Goldenbarn'],
            [
                'sku_code' => 'Review Manager Auto supply 2 · Aya Kim Goldenbarn · Goldenbarn',
                'last_cost' => 395.00,
                'next_delivery' => '2026-12-19',
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Shanghai Tax number 2'
            ]
        );
        ReviewManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Auto supply 3 · Wei Park Goldenbarn · Goldenbarn'],
            [
                'sku_code' => 'Review Manager Auto supply 3 · Wei Park Goldenbarn · Goldenbarn',
                'last_cost' => 419.00,
                'next_delivery' => '2026-12-20',
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Shanghai Tax number 3'
            ]
        );
        ReviewManagerAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Review Manager Auto supply 4 · Haruto Kim Goldenbarn · Goldenbarn'],
            [
                'sku_code' => 'Review Manager Auto supply 4 · Haruto Kim Goldenbarn · Goldenbarn',
                'last_cost' => 443.00,
                'next_delivery' => '2026-12-21',
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Shanghai Tax number 4'
            ]
        );
        ReviewManagerAutoDiary::query()->updateOrCreate(
            ['location_name' => 'Review Manager Auto diary 1 · Linh Park Goldenbarn · Goldenbarn'],
            [
                'location_name' => 'Review Manager Auto diary 1 · Linh Park Goldenbarn · Goldenbarn',
                'severity' => 'info',
                'witness_name' => 'Linh Park Goldenbarn',
                'cost_impact' => 382.00,
                'diary_note' => 'Review Manager Auto diary 1 · Linh Park Goldenbarn · Goldenbarn is a automotive row for Goldenbarn in Shanghai, China. The amount on this row is 382.00 CNY. It belongs on the Diary · Goldenbarn book and is not reused by another application.',
                'happened_at' => '2026-12-18 08:15:00'
            ]
        );
        ReviewManagerAutoDiary::query()->updateOrCreate(
            ['location_name' => 'Review Manager Auto diary 2 · Jiwoo Kim Goldenbarn · Goldenbarn'],
            [
                'location_name' => 'Review Manager Auto diary 2 · Jiwoo Kim Goldenbarn · Goldenbarn',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Kim Goldenbarn',
                'cost_impact' => 406.00,
                'diary_note' => 'Review Manager Auto diary 2 · Jiwoo Kim Goldenbarn · Goldenbarn is a automotive row for Goldenbarn in Shanghai, China. The amount on this row is 406.00 CNY. It belongs on the Diary · Goldenbarn book and is not reused by another application.',
                'happened_at' => '2026-12-19 09:15:00'
            ]
        );
        ReviewManagerAutoDiary::query()->updateOrCreate(
            ['location_name' => 'Review Manager Auto diary 3 · An Park Goldenbarn · Goldenbarn'],
            [
                'location_name' => 'Review Manager Auto diary 3 · An Park Goldenbarn · Goldenbarn',
                'severity' => 'act',
                'witness_name' => 'An Park Goldenbarn',
                'cost_impact' => 430.00,
                'diary_note' => 'Review Manager Auto diary 3 · An Park Goldenbarn · Goldenbarn is a automotive row for Goldenbarn in Shanghai, China. The amount on this row is 430.00 CNY. It belongs on the Diary · Goldenbarn book and is not reused by another application.',
                'happened_at' => '2026-12-20 10:15:00'
            ]
        );
        ReviewManagerAutoDiary::query()->updateOrCreate(
            ['location_name' => 'Review Manager Auto diary 4 · Riku Kim Goldenbarn · Goldenbarn'],
            [
                'location_name' => 'Review Manager Auto diary 4 · Riku Kim Goldenbarn · Goldenbarn',
                'severity' => 'stop',
                'witness_name' => 'Riku Kim Goldenbarn',
                'cost_impact' => 454.00,
                'diary_note' => 'Review Manager Auto diary 4 · Riku Kim Goldenbarn · Goldenbarn is a automotive row for Goldenbarn in Shanghai, China. The amount on this row is 454.00 CNY. It belongs on the Diary · Goldenbarn book and is not reused by another application.',
                'happened_at' => '2026-12-21 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'review-manager-auto-open'],
            [
                'title' => 'How Goldenbarn opens Review Manager Auto',
                'excerpt' => 'Open Goldenbarn when the garage in Shanghai needs Review Manager Auto handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Goldenbarn in Shanghai runs Review Manager Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'review-manager-auto-monday'],
            [
                'title' => 'Review Manager Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Review Manager Auto, then Money · Goldenbarn, then Diary · Goldenbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

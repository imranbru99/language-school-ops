<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LanguageSchoolOpsRecord;
use App\Models\LanguageSchoolOpsParty;
use App\Models\LanguageSchoolOpsCash;
use App\Models\LanguageSchoolOpsCrew;
use App\Models\LanguageSchoolOpsSupply;
use App\Models\LanguageSchoolOpsDiary;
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
                'name' => 'Riverhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000861',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@language-school-ops.test'],
            [
                'name' => 'Amara Okeke Riverhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000008611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@language-school-ops.test'],
            [
                'name' => 'Chika Mwangi Riverhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000008612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverhall',
            'legal_name' => 'Riverhall Language School',
            'tagline' => 'Language School in Johannesburg',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '961 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000861',
            'company_email' => 'hello@language-school-ops.test',
            'whatsapp' => '2700000861',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'RIVE-0861',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LanguageSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Language School record 1 · Amara Okeke Riverhall · Riverhall'],
            [
                'job_title' => 'Language School record 1 · Amara Okeke Riverhall · Riverhall',
                'booked_for' => '2026-12-25 08:15:00',
                'charge_amt' => 1999.00,
                'due_on' => '2026-12-25',
                'approved_flag' => true,
                'sequence_no' => 53
            ]
        );
        LanguageSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Language School record 2 · Chika Mwangi Riverhall · Riverhall'],
            [
                'job_title' => 'Language School record 2 · Chika Mwangi Riverhall · Riverhall',
                'booked_for' => '2026-12-26 09:15:00',
                'charge_amt' => 2023.00,
                'due_on' => '2026-12-26',
                'approved_flag' => false,
                'sequence_no' => 58
            ]
        );
        LanguageSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Language School record 3 · Kwame Okeke Riverhall · Riverhall'],
            [
                'job_title' => 'Language School record 3 · Kwame Okeke Riverhall · Riverhall',
                'booked_for' => '2026-12-27 10:15:00',
                'charge_amt' => 2047.00,
                'due_on' => '2026-12-27',
                'approved_flag' => true,
                'sequence_no' => 63
            ]
        );
        LanguageSchoolOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Language School record 4 · Amina Mwangi Riverhall · Riverhall'],
            [
                'job_title' => 'Language School record 4 · Amina Mwangi Riverhall · Riverhall',
                'booked_for' => '2026-12-01 11:15:00',
                'charge_amt' => 2071.00,
                'due_on' => '2026-12-01',
                'approved_flag' => false,
                'sequence_no' => 68
            ]
        );
        LanguageSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Language School party 1 · Jelani Okeke Riverhall · Riverhall'],
            [
                'account_name' => 'Language School party 1 · Jelani Okeke Riverhall · Riverhall',
                'contact_name' => 'Jelani Okeke Riverhall',
                'window_start' => '2026-12-25 08:15:00',
                'window_end' => '2026-12-25 08:15:00',
                'balance_due' => 2010.00,
                'source_name' => 'Jelani Okeke Riverhall'
            ]
        );
        LanguageSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Language School party 2 · Zuri Mwangi Riverhall · Riverhall'],
            [
                'account_name' => 'Language School party 2 · Zuri Mwangi Riverhall · Riverhall',
                'contact_name' => 'Zuri Mwangi Riverhall',
                'window_start' => '2026-12-26 09:15:00',
                'window_end' => '2026-12-26 09:15:00',
                'balance_due' => 2034.00,
                'source_name' => 'Zuri Mwangi Riverhall'
            ]
        );
        LanguageSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Language School party 3 · Kofi Okeke Riverhall · Riverhall'],
            [
                'account_name' => 'Language School party 3 · Kofi Okeke Riverhall · Riverhall',
                'contact_name' => 'Kofi Okeke Riverhall',
                'window_start' => '2026-12-27 10:15:00',
                'window_end' => '2026-12-27 10:15:00',
                'balance_due' => 2058.00,
                'source_name' => 'Kofi Okeke Riverhall'
            ]
        );
        LanguageSchoolOpsParty::query()->updateOrCreate(
            ['account_name' => 'Language School party 4 · Ayo Mwangi Riverhall · Riverhall'],
            [
                'account_name' => 'Language School party 4 · Ayo Mwangi Riverhall · Riverhall',
                'contact_name' => 'Ayo Mwangi Riverhall',
                'window_start' => '2026-12-01 11:15:00',
                'window_end' => '2026-12-01 11:15:00',
                'balance_due' => 2082.00,
                'source_name' => 'Ayo Mwangi Riverhall'
            ]
        );
        LanguageSchoolOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Language School cash 1 · Imani Okeke Riverhall · Riverhall'],
            [
                'currency_code' => 'Language School cash 1 · Imani Okeke Riverhall · Riverhall',
                'money_note' => 'Language School cash 1 · Imani Okeke Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2021.00 ZAR. It belongs on the Money · Riverhall book and is not reused by another application.',
                'due_on' => '2026-12-25',
                'paid_amount' => 2021.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-25'
            ]
        );
        LanguageSchoolOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Language School cash 2 · Thabo Mwangi Riverhall · Riverhall'],
            [
                'currency_code' => 'Language School cash 2 · Thabo Mwangi Riverhall · Riverhall',
                'money_note' => 'Language School cash 2 · Thabo Mwangi Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2045.00 ZAR. It belongs on the Money · Riverhall book and is not reused by another application.',
                'due_on' => '2026-12-26',
                'paid_amount' => 2045.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-26'
            ]
        );
        LanguageSchoolOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Language School cash 3 · Nia Okeke Riverhall · Riverhall'],
            [
                'currency_code' => 'Language School cash 3 · Nia Okeke Riverhall · Riverhall',
                'money_note' => 'Language School cash 3 · Nia Okeke Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2069.00 ZAR. It belongs on the Money · Riverhall book and is not reused by another application.',
                'due_on' => '2026-12-27',
                'paid_amount' => 2069.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-27'
            ]
        );
        LanguageSchoolOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Language School cash 4 · Sefu Mwangi Riverhall · Riverhall'],
            [
                'currency_code' => 'Language School cash 4 · Sefu Mwangi Riverhall · Riverhall',
                'money_note' => 'Language School cash 4 · Sefu Mwangi Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2093.00 ZAR. It belongs on the Money · Riverhall book and is not reused by another application.',
                'due_on' => '2026-12-01',
                'paid_amount' => 2093.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-01'
            ]
        );
        LanguageSchoolOpsCrew::query()->updateOrCreate(
            ['skill_name' => 'Language School crew 1 · Amara Okeke Riverhall · Riverhall'],
            [
                'skill_name' => 'Language School crew 1 · Amara Okeke Riverhall · Riverhall',
                'overtime_ok' => true,
                'badge_code' => 'Johannesburg Badge 1',
                'language_name' => 'Amara Okeke Riverhall',
                'hourly_rate' => 2032.00,
                'active_crew' => true
            ]
        );
        LanguageSchoolOpsCrew::query()->updateOrCreate(
            ['skill_name' => 'Language School crew 2 · Chika Mwangi Riverhall · Riverhall'],
            [
                'skill_name' => 'Language School crew 2 · Chika Mwangi Riverhall · Riverhall',
                'overtime_ok' => false,
                'badge_code' => 'Johannesburg Badge 2',
                'language_name' => 'Chika Mwangi Riverhall',
                'hourly_rate' => 2056.00,
                'active_crew' => false
            ]
        );
        LanguageSchoolOpsCrew::query()->updateOrCreate(
            ['skill_name' => 'Language School crew 3 · Kwame Okeke Riverhall · Riverhall'],
            [
                'skill_name' => 'Language School crew 3 · Kwame Okeke Riverhall · Riverhall',
                'overtime_ok' => true,
                'badge_code' => 'Johannesburg Badge 3',
                'language_name' => 'Kwame Okeke Riverhall',
                'hourly_rate' => 2080.00,
                'active_crew' => true
            ]
        );
        LanguageSchoolOpsCrew::query()->updateOrCreate(
            ['skill_name' => 'Language School crew 4 · Amina Mwangi Riverhall · Riverhall'],
            [
                'skill_name' => 'Language School crew 4 · Amina Mwangi Riverhall · Riverhall',
                'overtime_ok' => false,
                'badge_code' => 'Johannesburg Badge 4',
                'language_name' => 'Amina Mwangi Riverhall',
                'hourly_rate' => 2104.00,
                'active_crew' => false
            ]
        );
        LanguageSchoolOpsSupply::query()->updateOrCreate(
            ['tax_number' => 'Language School supply 1 · Jelani Okeke Riverhall · Riverhall'],
            [
                'tax_number' => 'Language School supply 1 · Jelani Okeke Riverhall · Riverhall',
                'last_cost' => 2043.00,
                'lead_days' => 53,
                'next_delivery' => '2026-12-25',
                'min_order' => 53,
                'contract_until' => '2026-12-25'
            ]
        );
        LanguageSchoolOpsSupply::query()->updateOrCreate(
            ['tax_number' => 'Language School supply 2 · Zuri Mwangi Riverhall · Riverhall'],
            [
                'tax_number' => 'Language School supply 2 · Zuri Mwangi Riverhall · Riverhall',
                'last_cost' => 2067.00,
                'lead_days' => 58,
                'next_delivery' => '2026-12-26',
                'min_order' => 58,
                'contract_until' => '2026-12-26'
            ]
        );
        LanguageSchoolOpsSupply::query()->updateOrCreate(
            ['tax_number' => 'Language School supply 3 · Kofi Okeke Riverhall · Riverhall'],
            [
                'tax_number' => 'Language School supply 3 · Kofi Okeke Riverhall · Riverhall',
                'last_cost' => 2091.00,
                'lead_days' => 63,
                'next_delivery' => '2026-12-27',
                'min_order' => 63,
                'contract_until' => '2026-12-27'
            ]
        );
        LanguageSchoolOpsSupply::query()->updateOrCreate(
            ['tax_number' => 'Language School supply 4 · Ayo Mwangi Riverhall · Riverhall'],
            [
                'tax_number' => 'Language School supply 4 · Ayo Mwangi Riverhall · Riverhall',
                'last_cost' => 2115.00,
                'lead_days' => 68,
                'next_delivery' => '2026-12-01',
                'min_order' => 68,
                'contract_until' => '2026-12-01'
            ]
        );
        LanguageSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Language School diary 1 · Imani Okeke Riverhall · Riverhall'],
            [
                'location_name' => 'Language School diary 1 · Imani Okeke Riverhall · Riverhall',
                'follow_up_on' => '2026-12-25',
                'witness_name' => 'Imani Okeke Riverhall',
                'attachment_ref' => 'Johannesburg File reference 1',
                'public_flag' => true,
                'diary_note' => 'Language School diary 1 · Imani Okeke Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2054.00 ZAR. It belongs on the Diary · Riverhall book and is not reused by another application.'
            ]
        );
        LanguageSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Language School diary 2 · Thabo Mwangi Riverhall · Riverhall'],
            [
                'location_name' => 'Language School diary 2 · Thabo Mwangi Riverhall · Riverhall',
                'follow_up_on' => '2026-12-26',
                'witness_name' => 'Thabo Mwangi Riverhall',
                'attachment_ref' => 'Johannesburg File reference 2',
                'public_flag' => false,
                'diary_note' => 'Language School diary 2 · Thabo Mwangi Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2078.00 ZAR. It belongs on the Diary · Riverhall book and is not reused by another application.'
            ]
        );
        LanguageSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Language School diary 3 · Nia Okeke Riverhall · Riverhall'],
            [
                'location_name' => 'Language School diary 3 · Nia Okeke Riverhall · Riverhall',
                'follow_up_on' => '2026-12-27',
                'witness_name' => 'Nia Okeke Riverhall',
                'attachment_ref' => 'Johannesburg File reference 3',
                'public_flag' => true,
                'diary_note' => 'Language School diary 3 · Nia Okeke Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2102.00 ZAR. It belongs on the Diary · Riverhall book and is not reused by another application.'
            ]
        );
        LanguageSchoolOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Language School diary 4 · Sefu Mwangi Riverhall · Riverhall'],
            [
                'location_name' => 'Language School diary 4 · Sefu Mwangi Riverhall · Riverhall',
                'follow_up_on' => '2026-12-01',
                'witness_name' => 'Sefu Mwangi Riverhall',
                'attachment_ref' => 'Johannesburg File reference 4',
                'public_flag' => false,
                'diary_note' => 'Language School diary 4 · Sefu Mwangi Riverhall · Riverhall is a local business row for Riverhall in Johannesburg, South Africa. The amount on this row is 2126.00 ZAR. It belongs on the Diary · Riverhall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'language-school-ops-open'],
            [
                'title' => 'How Riverhall opens Language School',
                'excerpt' => 'Open Riverhall when the desk in Johannesburg needs Language School handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Riverhall in Johannesburg runs Language School from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'language-school-ops-monday'],
            [
                'title' => 'Language School Monday checklist',
                'category' => 'local business',
                'body' => 'Open Language School, then Money · Riverhall, then Diary · Riverhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

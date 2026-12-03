<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalNotificationRecord;
use App\Models\ProfessionalNotificationParty;
use App\Models\ProfessionalNotificationCash;
use App\Models\ProfessionalNotificationCrew;
use App\Models\ProfessionalNotificationSupply;
use App\Models\ProfessionalNotificationDiary;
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
                'name' => 'Oakgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000621',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-notification.test'],
            [
                'name' => 'Elena Berg Oakgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000006211',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-notification.test'],
            [
                'name' => 'Jonas Rossi Oakgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000006212',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakgate',
            'legal_name' => 'Oakgate Professional Notification',
            'tagline' => 'Professional Notification in Warsaw',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '721 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000621',
            'company_email' => 'hello@professional-notification.test',
            'whatsapp' => '4800000621',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'OAKG-0621',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Notification record 1 · Elena Berg Oakgate · Oakgate'],
            [
                'matter_code' => 'Professional Notification record 1 · Elena Berg Oakgate · Oakgate',
                'client_name' => 'Elena Berg Oakgate',
                'window_end' => '2026-12-01 08:15:00',
                'approved_flag' => true,
                'condition_note' => 'Professional Notification record 1 · Elena Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2239.00 PLN. It belongs on the Professional Notification book and is not reused by another application.',
                'renewal_on' => '2026-12-01'
            ]
        );
        ProfessionalNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Notification record 2 · Jonas Rossi Oakgate · Oakgate'],
            [
                'matter_code' => 'Professional Notification record 2 · Jonas Rossi Oakgate · Oakgate',
                'client_name' => 'Jonas Rossi Oakgate',
                'window_end' => '2026-12-02 09:15:00',
                'approved_flag' => false,
                'condition_note' => 'Professional Notification record 2 · Jonas Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2263.00 PLN. It belongs on the Professional Notification book and is not reused by another application.',
                'renewal_on' => '2026-12-02'
            ]
        );
        ProfessionalNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Notification record 3 · Ines Berg Oakgate · Oakgate'],
            [
                'matter_code' => 'Professional Notification record 3 · Ines Berg Oakgate · Oakgate',
                'client_name' => 'Ines Berg Oakgate',
                'window_end' => '2026-12-03 10:15:00',
                'approved_flag' => true,
                'condition_note' => 'Professional Notification record 3 · Ines Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2287.00 PLN. It belongs on the Professional Notification book and is not reused by another application.',
                'renewal_on' => '2026-12-03'
            ]
        );
        ProfessionalNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Notification record 4 · Hugo Rossi Oakgate · Oakgate'],
            [
                'matter_code' => 'Professional Notification record 4 · Hugo Rossi Oakgate · Oakgate',
                'client_name' => 'Hugo Rossi Oakgate',
                'window_end' => '2026-12-04 11:15:00',
                'approved_flag' => false,
                'condition_note' => 'Professional Notification record 4 · Hugo Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2311.00 PLN. It belongs on the Professional Notification book and is not reused by another application.',
                'renewal_on' => '2026-12-04'
            ]
        );
        ProfessionalNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Notification party 1 · Greta Berg Oakgate · Oakgate'],
            [
                'account_name' => 'Professional Notification party 1 · Greta Berg Oakgate · Oakgate',
                'contact_name' => 'Greta Berg Oakgate',
                'reference_code' => 'Warsaw Reference 1',
                'channel_name' => 'Greta Berg Oakgate',
                'window_start' => '2026-12-01 08:15:00',
                'renewal_on' => '2026-12-01'
            ]
        );
        ProfessionalNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Notification party 2 · Luca Rossi Oakgate · Oakgate'],
            [
                'account_name' => 'Professional Notification party 2 · Luca Rossi Oakgate · Oakgate',
                'contact_name' => 'Luca Rossi Oakgate',
                'reference_code' => 'Warsaw Reference 2',
                'channel_name' => 'Luca Rossi Oakgate',
                'window_start' => '2026-12-02 09:15:00',
                'renewal_on' => '2026-12-02'
            ]
        );
        ProfessionalNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Notification party 3 · Freya Berg Oakgate · Oakgate'],
            [
                'account_name' => 'Professional Notification party 3 · Freya Berg Oakgate · Oakgate',
                'contact_name' => 'Freya Berg Oakgate',
                'reference_code' => 'Warsaw Reference 3',
                'channel_name' => 'Freya Berg Oakgate',
                'window_start' => '2026-12-03 10:15:00',
                'renewal_on' => '2026-12-03'
            ]
        );
        ProfessionalNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Notification party 4 · Mateo Rossi Oakgate · Oakgate'],
            [
                'account_name' => 'Professional Notification party 4 · Mateo Rossi Oakgate · Oakgate',
                'contact_name' => 'Mateo Rossi Oakgate',
                'reference_code' => 'Warsaw Reference 4',
                'channel_name' => 'Mateo Rossi Oakgate',
                'window_start' => '2026-12-04 11:15:00',
                'renewal_on' => '2026-12-04'
            ]
        );
        ProfessionalNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Professional Notification cash 1 · Clara Berg Oakgate · Oakgate'],
            [
                'money_title' => 'Professional Notification cash 1 · Clara Berg Oakgate · Oakgate',
                'paid_amount' => 2261.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-01',
                'late_fee' => 2261.00,
                'approved_flag' => true
            ]
        );
        ProfessionalNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Professional Notification cash 2 · Soren Rossi Oakgate · Oakgate'],
            [
                'money_title' => 'Professional Notification cash 2 · Soren Rossi Oakgate · Oakgate',
                'paid_amount' => 2285.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-02',
                'late_fee' => 2285.00,
                'approved_flag' => false
            ]
        );
        ProfessionalNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Professional Notification cash 3 · Petra Berg Oakgate · Oakgate'],
            [
                'money_title' => 'Professional Notification cash 3 · Petra Berg Oakgate · Oakgate',
                'paid_amount' => 2309.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-03',
                'late_fee' => 2309.00,
                'approved_flag' => true
            ]
        );
        ProfessionalNotificationCash::query()->updateOrCreate(
            ['money_title' => 'Professional Notification cash 4 · Nolan Rossi Oakgate · Oakgate'],
            [
                'money_title' => 'Professional Notification cash 4 · Nolan Rossi Oakgate · Oakgate',
                'paid_amount' => 2333.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-04',
                'late_fee' => 2333.00,
                'approved_flag' => false
            ]
        );
        ProfessionalNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Notification crew 1 · Elena Berg Oakgate · Oakgate'],
            [
                'crew_name' => 'Professional Notification crew 1 · Elena Berg Oakgate · Oakgate',
                'active_crew' => true,
                'skill_name' => 'Elena Berg Oakgate',
                'overtime_ok' => true,
                'crew_note' => 'Professional Notification crew 1 · Elena Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2272.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Elena Berg Oakgate'
            ]
        );
        ProfessionalNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Notification crew 2 · Jonas Rossi Oakgate · Oakgate'],
            [
                'crew_name' => 'Professional Notification crew 2 · Jonas Rossi Oakgate · Oakgate',
                'active_crew' => false,
                'skill_name' => 'Jonas Rossi Oakgate',
                'overtime_ok' => false,
                'crew_note' => 'Professional Notification crew 2 · Jonas Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2296.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Jonas Rossi Oakgate'
            ]
        );
        ProfessionalNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Notification crew 3 · Ines Berg Oakgate · Oakgate'],
            [
                'crew_name' => 'Professional Notification crew 3 · Ines Berg Oakgate · Oakgate',
                'active_crew' => true,
                'skill_name' => 'Ines Berg Oakgate',
                'overtime_ok' => true,
                'crew_note' => 'Professional Notification crew 3 · Ines Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2320.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Ines Berg Oakgate'
            ]
        );
        ProfessionalNotificationCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Notification crew 4 · Hugo Rossi Oakgate · Oakgate'],
            [
                'crew_name' => 'Professional Notification crew 4 · Hugo Rossi Oakgate · Oakgate',
                'active_crew' => false,
                'skill_name' => 'Hugo Rossi Oakgate',
                'overtime_ok' => false,
                'crew_note' => 'Professional Notification crew 4 · Hugo Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2344.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'emergency_name' => 'Hugo Rossi Oakgate'
            ]
        );
        ProfessionalNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Notification supply 1 · Greta Berg Oakgate · Oakgate'],
            [
                'item_name' => 'Professional Notification supply 1 · Greta Berg Oakgate · Oakgate',
                'sku_code' => 'Warsaw Supplier SKU 1',
                'pack_qty' => 83,
                'last_cost' => 2283.00,
                'supply_note' => 'Professional Notification supply 1 · Greta Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2283.00 PLN. It belongs on the Suppliers · Professional Notification book and is not reused by another application.',
                'currency_code' => 'Warsaw Currency 1'
            ]
        );
        ProfessionalNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Notification supply 2 · Luca Rossi Oakgate · Oakgate'],
            [
                'item_name' => 'Professional Notification supply 2 · Luca Rossi Oakgate · Oakgate',
                'sku_code' => 'Warsaw Supplier SKU 2',
                'pack_qty' => 88,
                'last_cost' => 2307.00,
                'supply_note' => 'Professional Notification supply 2 · Luca Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2307.00 PLN. It belongs on the Suppliers · Professional Notification book and is not reused by another application.',
                'currency_code' => 'Warsaw Currency 2'
            ]
        );
        ProfessionalNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Notification supply 3 · Freya Berg Oakgate · Oakgate'],
            [
                'item_name' => 'Professional Notification supply 3 · Freya Berg Oakgate · Oakgate',
                'sku_code' => 'Warsaw Supplier SKU 3',
                'pack_qty' => 3,
                'last_cost' => 2331.00,
                'supply_note' => 'Professional Notification supply 3 · Freya Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2331.00 PLN. It belongs on the Suppliers · Professional Notification book and is not reused by another application.',
                'currency_code' => 'Warsaw Currency 3'
            ]
        );
        ProfessionalNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Notification supply 4 · Mateo Rossi Oakgate · Oakgate'],
            [
                'item_name' => 'Professional Notification supply 4 · Mateo Rossi Oakgate · Oakgate',
                'sku_code' => 'Warsaw Supplier SKU 4',
                'pack_qty' => 8,
                'last_cost' => 2355.00,
                'supply_note' => 'Professional Notification supply 4 · Mateo Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2355.00 PLN. It belongs on the Suppliers · Professional Notification book and is not reused by another application.',
                'currency_code' => 'Warsaw Currency 4'
            ]
        );
        ProfessionalNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Notification diary 1 · Clara Berg Oakgate · Oakgate'],
            [
                'owner_name' => 'Professional Notification diary 1 · Clara Berg Oakgate · Oakgate',
                'severity' => 'info',
                'next_step' => 'Warsaw Next step 1',
                'diary_note' => 'Professional Notification diary 1 · Clara Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2294.00 PLN. It belongs on the Diary · Oakgate book and is not reused by another application.',
                'happened_on' => '2026-12-01',
                'happened_at' => '2026-12-01 08:15:00'
            ]
        );
        ProfessionalNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Notification diary 2 · Soren Rossi Oakgate · Oakgate'],
            [
                'owner_name' => 'Professional Notification diary 2 · Soren Rossi Oakgate · Oakgate',
                'severity' => 'watch',
                'next_step' => 'Warsaw Next step 2',
                'diary_note' => 'Professional Notification diary 2 · Soren Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2318.00 PLN. It belongs on the Diary · Oakgate book and is not reused by another application.',
                'happened_on' => '2026-12-02',
                'happened_at' => '2026-12-02 09:15:00'
            ]
        );
        ProfessionalNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Notification diary 3 · Petra Berg Oakgate · Oakgate'],
            [
                'owner_name' => 'Professional Notification diary 3 · Petra Berg Oakgate · Oakgate',
                'severity' => 'act',
                'next_step' => 'Warsaw Next step 3',
                'diary_note' => 'Professional Notification diary 3 · Petra Berg Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2342.00 PLN. It belongs on the Diary · Oakgate book and is not reused by another application.',
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 10:15:00'
            ]
        );
        ProfessionalNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Notification diary 4 · Nolan Rossi Oakgate · Oakgate'],
            [
                'owner_name' => 'Professional Notification diary 4 · Nolan Rossi Oakgate · Oakgate',
                'severity' => 'stop',
                'next_step' => 'Warsaw Next step 4',
                'diary_note' => 'Professional Notification diary 4 · Nolan Rossi Oakgate · Oakgate is a professional services row for Oakgate in Warsaw, Poland. The amount on this row is 2366.00 PLN. It belongs on the Diary · Oakgate book and is not reused by another application.',
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-notification-open'],
            [
                'title' => 'How Oakgate opens Professional Notification',
                'excerpt' => 'Open Oakgate when the office in Warsaw needs Professional Notification handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Oakgate in Warsaw runs Professional Notification from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-notification-monday'],
            [
                'title' => 'Professional Notification Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Notification, then Money · Oakgate, then Diary · Oakgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

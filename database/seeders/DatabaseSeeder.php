<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FoodBusinessControlPanelRecord;
use App\Models\FoodBusinessControlPanelParty;
use App\Models\FoodBusinessControlPanelCash;
use App\Models\FoodBusinessControlPanelCrew;
use App\Models\FoodBusinessControlPanelSupply;
use App\Models\FoodBusinessControlPanelDiary;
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
                'name' => 'Yarrowdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000150',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@food-business-control-panel.test'],
            [
                'name' => 'Mateo Cunha Yarrowdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000001501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@food-business-control-panel.test'],
            [
                'name' => 'Sofia Duarte Yarrowdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000001502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowdesk',
            'legal_name' => 'Yarrowdesk Food Business Control Panel',
            'tagline' => 'Food Business Control Panel in Santiago',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '250 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000150',
            'company_email' => 'hello@food-business-control-panel.test',
            'whatsapp' => '5600000150',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'YARR-0150',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FoodBusinessControlPanelRecord::query()->updateOrCreate(
            ['ticket_no' => 'Food Business Control Panel record 1 · Mateo Cunha Yarrowdesk · Yarrowdesk'],
            [
                'ticket_no' => 'Food Business Control Panel record 1 · Mateo Cunha Yarrowdesk · Yarrowdesk',
                'table_code' => 'Santiago Table 1',
                'course_name' => 'Mateo Cunha Yarrowdesk',
                'bill_total' => 2890.00,
                'balance_due' => 2890.00,
                'external_ref' => 'Santiago External reference 1'
            ]
        );
        FoodBusinessControlPanelRecord::query()->updateOrCreate(
            ['ticket_no' => 'Food Business Control Panel record 2 · Sofia Duarte Yarrowdesk · Yarrowdesk'],
            [
                'ticket_no' => 'Food Business Control Panel record 2 · Sofia Duarte Yarrowdesk · Yarrowdesk',
                'table_code' => 'Santiago Table 2',
                'course_name' => 'Sofia Duarte Yarrowdesk',
                'bill_total' => 2914.00,
                'balance_due' => 2914.00,
                'external_ref' => 'Santiago External reference 2'
            ]
        );
        FoodBusinessControlPanelRecord::query()->updateOrCreate(
            ['ticket_no' => 'Food Business Control Panel record 3 · Camila Cunha Yarrowdesk · Yarrowdesk'],
            [
                'ticket_no' => 'Food Business Control Panel record 3 · Camila Cunha Yarrowdesk · Yarrowdesk',
                'table_code' => 'Santiago Table 3',
                'course_name' => 'Camila Cunha Yarrowdesk',
                'bill_total' => 2938.00,
                'balance_due' => 2938.00,
                'external_ref' => 'Santiago External reference 3'
            ]
        );
        FoodBusinessControlPanelRecord::query()->updateOrCreate(
            ['ticket_no' => 'Food Business Control Panel record 4 · Andre Duarte Yarrowdesk · Yarrowdesk'],
            [
                'ticket_no' => 'Food Business Control Panel record 4 · Andre Duarte Yarrowdesk · Yarrowdesk',
                'table_code' => 'Santiago Table 4',
                'course_name' => 'Andre Duarte Yarrowdesk',
                'bill_total' => 2962.00,
                'balance_due' => 2962.00,
                'external_ref' => 'Santiago External reference 4'
            ]
        );
        FoodBusinessControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Food Business Control Panel party 1 · Lucia Cunha Yarrowdesk · Yarrowdesk'],
            [
                'guest_name' => 'Food Business Control Panel party 1 · Lucia Cunha Yarrowdesk · Yarrowdesk',
                'favourite_dish' => 'Santiago Favourite dish 1',
                'cover_count' => 62,
                'contact_name' => 'Lucia Cunha Yarrowdesk',
                'account_note' => 'Food Business Control Panel party 1 · Lucia Cunha Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2901.00 CLP. It belongs on the Accounts · Food Business Control Panel book and is not reused by another application.',
                'source_name' => 'Lucia Cunha Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Food Business Control Panel party 2 · Diego Duarte Yarrowdesk · Yarrowdesk'],
            [
                'guest_name' => 'Food Business Control Panel party 2 · Diego Duarte Yarrowdesk · Yarrowdesk',
                'favourite_dish' => 'Santiago Favourite dish 2',
                'cover_count' => 67,
                'contact_name' => 'Diego Duarte Yarrowdesk',
                'account_note' => 'Food Business Control Panel party 2 · Diego Duarte Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2925.00 CLP. It belongs on the Accounts · Food Business Control Panel book and is not reused by another application.',
                'source_name' => 'Diego Duarte Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Food Business Control Panel party 3 · Valentina Cunha Yarrowdesk · Yarrowdesk'],
            [
                'guest_name' => 'Food Business Control Panel party 3 · Valentina Cunha Yarrowdesk · Yarrowdesk',
                'favourite_dish' => 'Santiago Favourite dish 3',
                'cover_count' => 72,
                'contact_name' => 'Valentina Cunha Yarrowdesk',
                'account_note' => 'Food Business Control Panel party 3 · Valentina Cunha Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2949.00 CLP. It belongs on the Accounts · Food Business Control Panel book and is not reused by another application.',
                'source_name' => 'Valentina Cunha Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Food Business Control Panel party 4 · Noah Duarte Yarrowdesk · Yarrowdesk'],
            [
                'guest_name' => 'Food Business Control Panel party 4 · Noah Duarte Yarrowdesk · Yarrowdesk',
                'favourite_dish' => 'Santiago Favourite dish 4',
                'cover_count' => 77,
                'contact_name' => 'Noah Duarte Yarrowdesk',
                'account_note' => 'Food Business Control Panel party 4 · Noah Duarte Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2973.00 CLP. It belongs on the Accounts · Food Business Control Panel book and is not reused by another application.',
                'source_name' => 'Noah Duarte Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Food Business Control Panel cash 1 · Isabella Cunha Yarrowdesk · Yarrowdesk'],
            [
                'money_title' => 'Food Business Control Panel cash 1 · Isabella Cunha Yarrowdesk · Yarrowdesk',
                'paid_amount' => 2912.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-16',
                'late_fee' => 2912.00,
                'money_note' => 'Food Business Control Panel cash 1 · Isabella Cunha Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2912.00 CLP. It belongs on the Money · Yarrowdesk book and is not reused by another application.'
            ]
        );
        FoodBusinessControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Food Business Control Panel cash 2 · Leo Duarte Yarrowdesk · Yarrowdesk'],
            [
                'money_title' => 'Food Business Control Panel cash 2 · Leo Duarte Yarrowdesk · Yarrowdesk',
                'paid_amount' => 2936.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-17',
                'late_fee' => 2936.00,
                'money_note' => 'Food Business Control Panel cash 2 · Leo Duarte Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2936.00 CLP. It belongs on the Money · Yarrowdesk book and is not reused by another application.'
            ]
        );
        FoodBusinessControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Food Business Control Panel cash 3 · Maya Cunha Yarrowdesk · Yarrowdesk'],
            [
                'money_title' => 'Food Business Control Panel cash 3 · Maya Cunha Yarrowdesk · Yarrowdesk',
                'paid_amount' => 2960.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-18',
                'late_fee' => 2960.00,
                'money_note' => 'Food Business Control Panel cash 3 · Maya Cunha Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2960.00 CLP. It belongs on the Money · Yarrowdesk book and is not reused by another application.'
            ]
        );
        FoodBusinessControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Food Business Control Panel cash 4 · Owen Duarte Yarrowdesk · Yarrowdesk'],
            [
                'money_title' => 'Food Business Control Panel cash 4 · Owen Duarte Yarrowdesk · Yarrowdesk',
                'paid_amount' => 2984.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-19',
                'late_fee' => 2984.00,
                'money_note' => 'Food Business Control Panel cash 4 · Owen Duarte Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2984.00 CLP. It belongs on the Money · Yarrowdesk book and is not reused by another application.'
            ]
        );
        FoodBusinessControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Business Control Panel crew 1 · Mateo Cunha Yarrowdesk · Yarrowdesk'],
            [
                'crew_name' => 'Food Business Control Panel crew 1 · Mateo Cunha Yarrowdesk · Yarrowdesk',
                'active_crew' => true,
                'skill_name' => 'Mateo Cunha Yarrowdesk',
                'overtime_ok' => true,
                'crew_note' => 'Food Business Control Panel crew 1 · Mateo Cunha Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2923.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Mateo Cunha Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Business Control Panel crew 2 · Sofia Duarte Yarrowdesk · Yarrowdesk'],
            [
                'crew_name' => 'Food Business Control Panel crew 2 · Sofia Duarte Yarrowdesk · Yarrowdesk',
                'active_crew' => false,
                'skill_name' => 'Sofia Duarte Yarrowdesk',
                'overtime_ok' => false,
                'crew_note' => 'Food Business Control Panel crew 2 · Sofia Duarte Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2947.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Sofia Duarte Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Business Control Panel crew 3 · Camila Cunha Yarrowdesk · Yarrowdesk'],
            [
                'crew_name' => 'Food Business Control Panel crew 3 · Camila Cunha Yarrowdesk · Yarrowdesk',
                'active_crew' => true,
                'skill_name' => 'Camila Cunha Yarrowdesk',
                'overtime_ok' => true,
                'crew_note' => 'Food Business Control Panel crew 3 · Camila Cunha Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2971.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Camila Cunha Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Food Business Control Panel crew 4 · Andre Duarte Yarrowdesk · Yarrowdesk'],
            [
                'crew_name' => 'Food Business Control Panel crew 4 · Andre Duarte Yarrowdesk · Yarrowdesk',
                'active_crew' => false,
                'skill_name' => 'Andre Duarte Yarrowdesk',
                'overtime_ok' => false,
                'crew_note' => 'Food Business Control Panel crew 4 · Andre Duarte Yarrowdesk · Yarrowdesk is a restaurant row for Yarrowdesk in Santiago, Chile. The amount on this row is 2995.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Andre Duarte Yarrowdesk'
            ]
        );
        FoodBusinessControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Food Business Control Panel supply 1 · Lucia Cunha Yarrowdesk · Yarrowdesk'],
            [
                'item_name' => 'Food Business Control Panel supply 1 · Lucia Cunha Yarrowdesk · Yarrowdesk',
                'sku_code' => 'Santiago Supplier SKU 1',
                'pack_qty' => 62,
                'last_cost' => 2934.00,
                'tax_number' => 'Santiago Tax number 1',
                'currency_code' => 'Santiago Currency 1'
            ]
        );
        FoodBusinessControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Food Business Control Panel supply 2 · Diego Duarte Yarrowdesk · Yarrowdesk'],
            [
                'item_name' => 'Food Business Control Panel supply 2 · Diego Duarte Yarrowdesk · Yarrowdesk',
                'sku_code' => 'Santiago Supplier SKU 2',
                'pack_qty' => 67,
                'last_cost' => 2958.00,
                'tax_number' => 'Santiago Tax number 2',
                'currency_code' => 'Santiago Currency 2'
            ]
        );
        FoodBusinessControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Food Business Control Panel supply 3 · Valentina Cunha Yarrowdesk · Yarrowdesk'],
            [
                'item_name' => 'Food Business Control Panel supply 3 · Valentina Cunha Yarrowdesk · Yarrowdesk',
                'sku_code' => 'Santiago Supplier SKU 3',
                'pack_qty' => 72,
                'last_cost' => 2982.00,
                'tax_number' => 'Santiago Tax number 3',
                'currency_code' => 'Santiago Currency 3'
            ]
        );
        FoodBusinessControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Food Business Control Panel supply 4 · Noah Duarte Yarrowdesk · Yarrowdesk'],
            [
                'item_name' => 'Food Business Control Panel supply 4 · Noah Duarte Yarrowdesk · Yarrowdesk',
                'sku_code' => 'Santiago Supplier SKU 4',
                'pack_qty' => 77,
                'last_cost' => 3006.00,
                'tax_number' => 'Santiago Tax number 4',
                'currency_code' => 'Santiago Currency 4'
            ]
        );
        FoodBusinessControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Food Business Control Panel diary 1 · Isabella Cunha Yarrowdesk · Yarrowdesk'],
            [
                'owner_name' => 'Food Business Control Panel diary 1 · Isabella Cunha Yarrowdesk · Yarrowdesk',
                'witness_name' => 'Isabella Cunha Yarrowdesk',
                'attachment_ref' => 'Santiago File reference 1',
                'minutes_spent' => 62,
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 08:15:00'
            ]
        );
        FoodBusinessControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Food Business Control Panel diary 2 · Leo Duarte Yarrowdesk · Yarrowdesk'],
            [
                'owner_name' => 'Food Business Control Panel diary 2 · Leo Duarte Yarrowdesk · Yarrowdesk',
                'witness_name' => 'Leo Duarte Yarrowdesk',
                'attachment_ref' => 'Santiago File reference 2',
                'minutes_spent' => 67,
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 09:15:00'
            ]
        );
        FoodBusinessControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Food Business Control Panel diary 3 · Maya Cunha Yarrowdesk · Yarrowdesk'],
            [
                'owner_name' => 'Food Business Control Panel diary 3 · Maya Cunha Yarrowdesk · Yarrowdesk',
                'witness_name' => 'Maya Cunha Yarrowdesk',
                'attachment_ref' => 'Santiago File reference 3',
                'minutes_spent' => 72,
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 10:15:00'
            ]
        );
        FoodBusinessControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Food Business Control Panel diary 4 · Owen Duarte Yarrowdesk · Yarrowdesk'],
            [
                'owner_name' => 'Food Business Control Panel diary 4 · Owen Duarte Yarrowdesk · Yarrowdesk',
                'witness_name' => 'Owen Duarte Yarrowdesk',
                'attachment_ref' => 'Santiago File reference 4',
                'minutes_spent' => 77,
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'food-business-control-panel-open'],
            [
                'title' => 'How Yarrowdesk opens Food Business Control Panel',
                'excerpt' => 'Santiago is where Yarrowdesk put Food Business Control Panel. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Yarrowdesk in Santiago runs Food Business Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'food-business-control-panel-monday'],
            [
                'title' => 'Food Business Control Panel Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Food Business Control Panel, then Money · Yarrowdesk, then Diary · Yarrowdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

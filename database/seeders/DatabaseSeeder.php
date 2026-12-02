<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailInventoryManagerRecord;
use App\Models\RetailInventoryManagerParty;
use App\Models\RetailInventoryManagerCash;
use App\Models\RetailInventoryManagerCrew;
use App\Models\RetailInventoryManagerSupply;
use App\Models\RetailInventoryManagerDiary;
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
                'name' => 'Northlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000001',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-inventory-manager.test'],
            [
                'name' => 'Amina Rahman Northlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000000011',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-inventory-manager.test'],
            [
                'name' => 'Yusuf Khan Northlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000000012',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northlane',
            'legal_name' => 'Northlane Retail Inventory Manager',
            'tagline' => 'Retail Inventory Manager in Dhaka',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '101 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000001',
            'company_email' => 'hello@retail-inventory-manager.test',
            'whatsapp' => '88000000001',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'NORT-0001',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailInventoryManagerRecord::query()->updateOrCreate(
            ['sku_code' => 'Retail Inventory Manager record 1 · Amina Rahman · Northlane'],
            [
                'sku_code' => 'Retail Inventory Manager record 1 · Amina Rahman · Northlane',
                'bin_code' => 'Dhaka Bin 1',
                'on_hand' => 3,
                'reorder_at' => 3,
                'unit_cost' => 59.00,
                'expiry_on' => '2026-12-02'
            ]
        );
        RetailInventoryManagerRecord::query()->updateOrCreate(
            ['sku_code' => 'Retail Inventory Manager record 2 · Yusuf Khan · Northlane'],
            [
                'sku_code' => 'Retail Inventory Manager record 2 · Yusuf Khan · Northlane',
                'bin_code' => 'Dhaka Bin 2',
                'on_hand' => 8,
                'reorder_at' => 8,
                'unit_cost' => 83.00,
                'expiry_on' => '2026-12-03'
            ]
        );
        RetailInventoryManagerRecord::query()->updateOrCreate(
            ['sku_code' => 'Retail Inventory Manager record 3 · Noor Rahman · Northlane'],
            [
                'sku_code' => 'Retail Inventory Manager record 3 · Noor Rahman · Northlane',
                'bin_code' => 'Dhaka Bin 3',
                'on_hand' => 13,
                'reorder_at' => 13,
                'unit_cost' => 107.00,
                'expiry_on' => '2026-12-04'
            ]
        );
        RetailInventoryManagerRecord::query()->updateOrCreate(
            ['sku_code' => 'Retail Inventory Manager record 4 · Farid Khan · Northlane'],
            [
                'sku_code' => 'Retail Inventory Manager record 4 · Farid Khan · Northlane',
                'bin_code' => 'Dhaka Bin 4',
                'on_hand' => 18,
                'reorder_at' => 18,
                'unit_cost' => 131.00,
                'expiry_on' => '2026-12-05'
            ]
        );
        RetailInventoryManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Inventory Manager party 1 · Hana Rahman · Northlane'],
            [
                'shopper_name' => 'Retail Inventory Manager party 1 · Hana Rahman · Northlane',
                'loyalty_code' => 'Dhaka Loyalty code 1',
                'visit_count' => 3,
                'lifetime_spend' => 70.00,
                'account_name' => 'Hana Rahman',
                'location_name' => 'Hana Rahman'
            ]
        );
        RetailInventoryManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Inventory Manager party 2 · Imran Khan · Northlane'],
            [
                'shopper_name' => 'Retail Inventory Manager party 2 · Imran Khan · Northlane',
                'loyalty_code' => 'Dhaka Loyalty code 2',
                'visit_count' => 8,
                'lifetime_spend' => 94.00,
                'account_name' => 'Imran Khan',
                'location_name' => 'Imran Khan'
            ]
        );
        RetailInventoryManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Inventory Manager party 3 · Sadia Rahman · Northlane'],
            [
                'shopper_name' => 'Retail Inventory Manager party 3 · Sadia Rahman · Northlane',
                'loyalty_code' => 'Dhaka Loyalty code 3',
                'visit_count' => 13,
                'lifetime_spend' => 118.00,
                'account_name' => 'Sadia Rahman',
                'location_name' => 'Sadia Rahman'
            ]
        );
        RetailInventoryManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Inventory Manager party 4 · Rahim Khan · Northlane'],
            [
                'shopper_name' => 'Retail Inventory Manager party 4 · Rahim Khan · Northlane',
                'loyalty_code' => 'Dhaka Loyalty code 4',
                'visit_count' => 18,
                'lifetime_spend' => 142.00,
                'account_name' => 'Rahim Khan',
                'location_name' => 'Rahim Khan'
            ]
        );
        RetailInventoryManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Inventory Manager cash 1 · Lamia Rahman · Northlane'],
            [
                'money_title' => 'Retail Inventory Manager cash 1 · Lamia Rahman · Northlane',
                'payer_name' => 'Lamia Rahman',
                'issued_on' => '2026-12-02',
                'reference_code' => 'Dhaka Reference 1',
                'currency_code' => 'Dhaka Currency 1',
                'money_note' => 'Retail Inventory Manager cash 1 · Lamia Rahman · Northlane is a retail row for Northlane in Dhaka, Bangladesh. The amount on this row is 81.00 BDT. It belongs on the Money · Northlane book and is not reused by another application.'
            ]
        );
        RetailInventoryManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Inventory Manager cash 2 · Kabir Khan · Northlane'],
            [
                'money_title' => 'Retail Inventory Manager cash 2 · Kabir Khan · Northlane',
                'payer_name' => 'Kabir Khan',
                'issued_on' => '2026-12-03',
                'reference_code' => 'Dhaka Reference 2',
                'currency_code' => 'Dhaka Currency 2',
                'money_note' => 'Retail Inventory Manager cash 2 · Kabir Khan · Northlane is a retail row for Northlane in Dhaka, Bangladesh. The amount on this row is 105.00 BDT. It belongs on the Money · Northlane book and is not reused by another application.'
            ]
        );
        RetailInventoryManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Inventory Manager cash 3 · Nusrat Rahman · Northlane'],
            [
                'money_title' => 'Retail Inventory Manager cash 3 · Nusrat Rahman · Northlane',
                'payer_name' => 'Nusrat Rahman',
                'issued_on' => '2026-12-04',
                'reference_code' => 'Dhaka Reference 3',
                'currency_code' => 'Dhaka Currency 3',
                'money_note' => 'Retail Inventory Manager cash 3 · Nusrat Rahman · Northlane is a retail row for Northlane in Dhaka, Bangladesh. The amount on this row is 129.00 BDT. It belongs on the Money · Northlane book and is not reused by another application.'
            ]
        );
        RetailInventoryManagerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Inventory Manager cash 4 · Tariq Khan · Northlane'],
            [
                'money_title' => 'Retail Inventory Manager cash 4 · Tariq Khan · Northlane',
                'payer_name' => 'Tariq Khan',
                'issued_on' => '2026-12-05',
                'reference_code' => 'Dhaka Reference 4',
                'currency_code' => 'Dhaka Currency 4',
                'money_note' => 'Retail Inventory Manager cash 4 · Tariq Khan · Northlane is a retail row for Northlane in Dhaka, Bangladesh. The amount on this row is 153.00 BDT. It belongs on the Money · Northlane book and is not reused by another application.'
            ]
        );
        RetailInventoryManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Inventory Manager crew 1 · Amina Rahman Northlane · Northlane'],
            [
                'crew_name' => 'Retail Inventory Manager crew 1 · Amina Rahman Northlane · Northlane',
                'role_title' => 'Dhaka Role title 1',
                'hourly_rate' => 92.00,
                'hours_week' => 3,
                'active_crew' => true,
                'language_name' => 'Amina Rahman Northlane'
            ]
        );
        RetailInventoryManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Inventory Manager crew 2 · Yusuf Khan Northlane · Northlane'],
            [
                'crew_name' => 'Retail Inventory Manager crew 2 · Yusuf Khan Northlane · Northlane',
                'role_title' => 'Dhaka Role title 2',
                'hourly_rate' => 116.00,
                'hours_week' => 8,
                'active_crew' => false,
                'language_name' => 'Yusuf Khan Northlane'
            ]
        );
        RetailInventoryManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Inventory Manager crew 3 · Noor Rahman Northlane · Northlane'],
            [
                'crew_name' => 'Retail Inventory Manager crew 3 · Noor Rahman Northlane · Northlane',
                'role_title' => 'Dhaka Role title 3',
                'hourly_rate' => 140.00,
                'hours_week' => 13,
                'active_crew' => true,
                'language_name' => 'Noor Rahman Northlane'
            ]
        );
        RetailInventoryManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Inventory Manager crew 4 · Farid Khan Northlane · Northlane'],
            [
                'crew_name' => 'Retail Inventory Manager crew 4 · Farid Khan Northlane · Northlane',
                'role_title' => 'Dhaka Role title 4',
                'hourly_rate' => 164.00,
                'hours_week' => 18,
                'active_crew' => false,
                'language_name' => 'Farid Khan Northlane'
            ]
        );
        RetailInventoryManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Inventory Manager supply 1 · Hana Rahman Northlane · Northlane'],
            [
                'supplier_name' => 'Retail Inventory Manager supply 1 · Hana Rahman Northlane · Northlane',
                'item_name' => 'Hana Rahman Northlane',
                'last_cost' => 103.00,
                'lead_days' => 3,
                'contact_name' => 'Hana Rahman Northlane',
                'contract_until' => '2026-12-02'
            ]
        );
        RetailInventoryManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Inventory Manager supply 2 · Imran Khan Northlane · Northlane'],
            [
                'supplier_name' => 'Retail Inventory Manager supply 2 · Imran Khan Northlane · Northlane',
                'item_name' => 'Imran Khan Northlane',
                'last_cost' => 127.00,
                'lead_days' => 8,
                'contact_name' => 'Imran Khan Northlane',
                'contract_until' => '2026-12-03'
            ]
        );
        RetailInventoryManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Inventory Manager supply 3 · Sadia Rahman Northlane · Northlane'],
            [
                'supplier_name' => 'Retail Inventory Manager supply 3 · Sadia Rahman Northlane · Northlane',
                'item_name' => 'Sadia Rahman Northlane',
                'last_cost' => 151.00,
                'lead_days' => 13,
                'contact_name' => 'Sadia Rahman Northlane',
                'contract_until' => '2026-12-04'
            ]
        );
        RetailInventoryManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Inventory Manager supply 4 · Rahim Khan Northlane · Northlane'],
            [
                'supplier_name' => 'Retail Inventory Manager supply 4 · Rahim Khan Northlane · Northlane',
                'item_name' => 'Rahim Khan Northlane',
                'last_cost' => 175.00,
                'lead_days' => 18,
                'contact_name' => 'Rahim Khan Northlane',
                'contract_until' => '2026-12-05'
            ]
        );
        RetailInventoryManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Inventory Manager diary 1 · Lamia Rahman Northlane · Northlane'],
            [
                'entry_title' => 'Retail Inventory Manager diary 1 · Lamia Rahman Northlane · Northlane',
                'happened_on' => '2026-12-02',
                'location_name' => 'Lamia Rahman Northlane',
                'attachment_ref' => 'Dhaka File reference 1',
                'cost_impact' => 114.00,
                'public_flag' => true
            ]
        );
        RetailInventoryManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Inventory Manager diary 2 · Kabir Khan Northlane · Northlane'],
            [
                'entry_title' => 'Retail Inventory Manager diary 2 · Kabir Khan Northlane · Northlane',
                'happened_on' => '2026-12-03',
                'location_name' => 'Kabir Khan Northlane',
                'attachment_ref' => 'Dhaka File reference 2',
                'cost_impact' => 138.00,
                'public_flag' => false
            ]
        );
        RetailInventoryManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Inventory Manager diary 3 · Nusrat Rahman Northlane · Northlane'],
            [
                'entry_title' => 'Retail Inventory Manager diary 3 · Nusrat Rahman Northlane · Northlane',
                'happened_on' => '2026-12-04',
                'location_name' => 'Nusrat Rahman Northlane',
                'attachment_ref' => 'Dhaka File reference 3',
                'cost_impact' => 162.00,
                'public_flag' => true
            ]
        );
        RetailInventoryManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Inventory Manager diary 4 · Tariq Khan Northlane · Northlane'],
            [
                'entry_title' => 'Retail Inventory Manager diary 4 · Tariq Khan Northlane · Northlane',
                'happened_on' => '2026-12-05',
                'location_name' => 'Tariq Khan Northlane',
                'attachment_ref' => 'Dhaka File reference 4',
                'cost_impact' => 186.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-inventory-manager-open'],
            [
                'title' => 'How Northlane opens Retail Inventory Manager',
                'excerpt' => 'Retail Inventory Manager is the operating desk Northlane uses in Dhaka for retail work: customers, stock, money, and the people on the shop.',
                'body' => 'Northlane in Dhaka runs Retail Inventory Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-inventory-manager-monday'],
            [
                'title' => 'Retail Inventory Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Inventory Manager, then Money · Northlane, then Diary · Northlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

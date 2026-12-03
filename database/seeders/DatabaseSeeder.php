<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientBillingLawyerRecord;
use App\Models\ClientBillingLawyerParty;
use App\Models\ClientBillingLawyerCash;
use App\Models\ClientBillingLawyerCrew;
use App\Models\ClientBillingLawyerSupply;
use App\Models\ClientBillingLawyerDiary;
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
                'name' => 'Harborgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000602',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-billing-lawyer.test'],
            [
                'name' => 'Amina Hossain Harborgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000006021',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-billing-lawyer.test'],
            [
                'name' => 'Yusuf Sultana Harborgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000006022',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborgate',
            'legal_name' => 'Harborgate Client Billing Lawyer',
            'tagline' => 'Client Billing Lawyer in Kathmandu',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '702 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000602',
            'company_email' => 'hello@client-billing-lawyer.test',
            'whatsapp' => '97700000602',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'HARB-0602',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientBillingLawyerRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Billing Lawyer record 1 · Amina Hossain Harborgate · Harborgate'],
            [
                'matter_code' => 'Client Billing Lawyer record 1 · Amina Hossain Harborgate · Harborgate',
                'client_name' => 'Amina Hossain Harborgate',
                'money_amount' => 1878.00,
                'window_end' => '2026-12-09 08:15:00',
                'tax_amount' => 1878.00,
                'source_name' => 'Amina Hossain Harborgate'
            ]
        );
        ClientBillingLawyerRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Billing Lawyer record 2 · Yusuf Sultana Harborgate · Harborgate'],
            [
                'matter_code' => 'Client Billing Lawyer record 2 · Yusuf Sultana Harborgate · Harborgate',
                'client_name' => 'Yusuf Sultana Harborgate',
                'money_amount' => 1902.00,
                'window_end' => '2026-12-10 09:15:00',
                'tax_amount' => 1902.00,
                'source_name' => 'Yusuf Sultana Harborgate'
            ]
        );
        ClientBillingLawyerRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Billing Lawyer record 3 · Noor Hossain Harborgate · Harborgate'],
            [
                'matter_code' => 'Client Billing Lawyer record 3 · Noor Hossain Harborgate · Harborgate',
                'client_name' => 'Noor Hossain Harborgate',
                'money_amount' => 1926.00,
                'window_end' => '2026-12-11 10:15:00',
                'tax_amount' => 1926.00,
                'source_name' => 'Noor Hossain Harborgate'
            ]
        );
        ClientBillingLawyerRecord::query()->updateOrCreate(
            ['matter_code' => 'Client Billing Lawyer record 4 · Farid Sultana Harborgate · Harborgate'],
            [
                'matter_code' => 'Client Billing Lawyer record 4 · Farid Sultana Harborgate · Harborgate',
                'client_name' => 'Farid Sultana Harborgate',
                'money_amount' => 1950.00,
                'window_end' => '2026-12-12 11:15:00',
                'tax_amount' => 1950.00,
                'source_name' => 'Farid Sultana Harborgate'
            ]
        );
        ClientBillingLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Client Billing Lawyer party 1 · Hana Hossain Harborgate · Harborgate'],
            [
                'account_name' => 'Client Billing Lawyer party 1 · Hana Hossain Harborgate · Harborgate',
                'contact_name' => 'Hana Hossain Harborgate',
                'reference_code' => 'Kathmandu Reference 1',
                'opened_on' => '2026-12-09',
                'handler_name' => 'Hana Hossain Harborgate',
                'sequence_no' => 64
            ]
        );
        ClientBillingLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Client Billing Lawyer party 2 · Imran Sultana Harborgate · Harborgate'],
            [
                'account_name' => 'Client Billing Lawyer party 2 · Imran Sultana Harborgate · Harborgate',
                'contact_name' => 'Imran Sultana Harborgate',
                'reference_code' => 'Kathmandu Reference 2',
                'opened_on' => '2026-12-10',
                'handler_name' => 'Imran Sultana Harborgate',
                'sequence_no' => 69
            ]
        );
        ClientBillingLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Client Billing Lawyer party 3 · Sadia Hossain Harborgate · Harborgate'],
            [
                'account_name' => 'Client Billing Lawyer party 3 · Sadia Hossain Harborgate · Harborgate',
                'contact_name' => 'Sadia Hossain Harborgate',
                'reference_code' => 'Kathmandu Reference 3',
                'opened_on' => '2026-12-11',
                'handler_name' => 'Sadia Hossain Harborgate',
                'sequence_no' => 74
            ]
        );
        ClientBillingLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Client Billing Lawyer party 4 · Rahim Sultana Harborgate · Harborgate'],
            [
                'account_name' => 'Client Billing Lawyer party 4 · Rahim Sultana Harborgate · Harborgate',
                'contact_name' => 'Rahim Sultana Harborgate',
                'reference_code' => 'Kathmandu Reference 4',
                'opened_on' => '2026-12-12',
                'handler_name' => 'Rahim Sultana Harborgate',
                'sequence_no' => 79
            ]
        );
        ClientBillingLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Client Billing Lawyer cash 1 · Lamia Hossain Harborgate · Harborgate'],
            [
                'money_title' => 'Client Billing Lawyer cash 1 · Lamia Hossain Harborgate · Harborgate',
                'net_amount' => 1900.00,
                'money_state' => 'draft',
                'reference_code' => 'Kathmandu Reference 1',
                'chase_on' => '2026-12-09',
                'receipt_sent' => true
            ]
        );
        ClientBillingLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Client Billing Lawyer cash 2 · Kabir Sultana Harborgate · Harborgate'],
            [
                'money_title' => 'Client Billing Lawyer cash 2 · Kabir Sultana Harborgate · Harborgate',
                'net_amount' => 1924.00,
                'money_state' => 'sent',
                'reference_code' => 'Kathmandu Reference 2',
                'chase_on' => '2026-12-10',
                'receipt_sent' => false
            ]
        );
        ClientBillingLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Client Billing Lawyer cash 3 · Nusrat Hossain Harborgate · Harborgate'],
            [
                'money_title' => 'Client Billing Lawyer cash 3 · Nusrat Hossain Harborgate · Harborgate',
                'net_amount' => 1948.00,
                'money_state' => 'partial',
                'reference_code' => 'Kathmandu Reference 3',
                'chase_on' => '2026-12-11',
                'receipt_sent' => true
            ]
        );
        ClientBillingLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Client Billing Lawyer cash 4 · Tariq Sultana Harborgate · Harborgate'],
            [
                'money_title' => 'Client Billing Lawyer cash 4 · Tariq Sultana Harborgate · Harborgate',
                'net_amount' => 1972.00,
                'money_state' => 'paid',
                'reference_code' => 'Kathmandu Reference 4',
                'chase_on' => '2026-12-12',
                'receipt_sent' => false
            ]
        );
        ClientBillingLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Billing Lawyer crew 1 · Amina Hossain Harborgate · Harborgate'],
            [
                'crew_name' => 'Client Billing Lawyer crew 1 · Amina Hossain Harborgate · Harborgate',
                'hired_on' => '2026-12-09',
                'hours_week' => 64,
                'skill_name' => 'Amina Hossain Harborgate',
                'crew_note' => 'Client Billing Lawyer crew 1 · Amina Hossain Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1911.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Amina Hossain Harborgate'
            ]
        );
        ClientBillingLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Billing Lawyer crew 2 · Yusuf Sultana Harborgate · Harborgate'],
            [
                'crew_name' => 'Client Billing Lawyer crew 2 · Yusuf Sultana Harborgate · Harborgate',
                'hired_on' => '2026-12-10',
                'hours_week' => 69,
                'skill_name' => 'Yusuf Sultana Harborgate',
                'crew_note' => 'Client Billing Lawyer crew 2 · Yusuf Sultana Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1935.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Yusuf Sultana Harborgate'
            ]
        );
        ClientBillingLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Billing Lawyer crew 3 · Noor Hossain Harborgate · Harborgate'],
            [
                'crew_name' => 'Client Billing Lawyer crew 3 · Noor Hossain Harborgate · Harborgate',
                'hired_on' => '2026-12-11',
                'hours_week' => 74,
                'skill_name' => 'Noor Hossain Harborgate',
                'crew_note' => 'Client Billing Lawyer crew 3 · Noor Hossain Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1959.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Noor Hossain Harborgate'
            ]
        );
        ClientBillingLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Billing Lawyer crew 4 · Farid Sultana Harborgate · Harborgate'],
            [
                'crew_name' => 'Client Billing Lawyer crew 4 · Farid Sultana Harborgate · Harborgate',
                'hired_on' => '2026-12-12',
                'hours_week' => 79,
                'skill_name' => 'Farid Sultana Harborgate',
                'crew_note' => 'Client Billing Lawyer crew 4 · Farid Sultana Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1983.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.',
                'emergency_name' => 'Farid Sultana Harborgate'
            ]
        );
        ClientBillingLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Billing Lawyer supply 1 · Hana Hossain Harborgate · Harborgate'],
            [
                'supplier_name' => 'Client Billing Lawyer supply 1 · Hana Hossain Harborgate · Harborgate',
                'lead_days' => 64,
                'min_order' => 64,
                'warehouse_name' => 'Hana Hossain Harborgate',
                'supply_note' => 'Client Billing Lawyer supply 1 · Hana Hossain Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1922.00 NPR. It belongs on the Suppliers · Client Billing Lawyer book and is not reused by another application.',
                'currency_code' => 'Kathmandu Currency 1'
            ]
        );
        ClientBillingLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Billing Lawyer supply 2 · Imran Sultana Harborgate · Harborgate'],
            [
                'supplier_name' => 'Client Billing Lawyer supply 2 · Imran Sultana Harborgate · Harborgate',
                'lead_days' => 69,
                'min_order' => 69,
                'warehouse_name' => 'Imran Sultana Harborgate',
                'supply_note' => 'Client Billing Lawyer supply 2 · Imran Sultana Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1946.00 NPR. It belongs on the Suppliers · Client Billing Lawyer book and is not reused by another application.',
                'currency_code' => 'Kathmandu Currency 2'
            ]
        );
        ClientBillingLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Billing Lawyer supply 3 · Sadia Hossain Harborgate · Harborgate'],
            [
                'supplier_name' => 'Client Billing Lawyer supply 3 · Sadia Hossain Harborgate · Harborgate',
                'lead_days' => 74,
                'min_order' => 74,
                'warehouse_name' => 'Sadia Hossain Harborgate',
                'supply_note' => 'Client Billing Lawyer supply 3 · Sadia Hossain Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1970.00 NPR. It belongs on the Suppliers · Client Billing Lawyer book and is not reused by another application.',
                'currency_code' => 'Kathmandu Currency 3'
            ]
        );
        ClientBillingLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Billing Lawyer supply 4 · Rahim Sultana Harborgate · Harborgate'],
            [
                'supplier_name' => 'Client Billing Lawyer supply 4 · Rahim Sultana Harborgate · Harborgate',
                'lead_days' => 79,
                'min_order' => 79,
                'warehouse_name' => 'Rahim Sultana Harborgate',
                'supply_note' => 'Client Billing Lawyer supply 4 · Rahim Sultana Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1994.00 NPR. It belongs on the Suppliers · Client Billing Lawyer book and is not reused by another application.',
                'currency_code' => 'Kathmandu Currency 4'
            ]
        );
        ClientBillingLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Billing Lawyer diary 1 · Lamia Hossain Harborgate · Harborgate'],
            [
                'entry_title' => 'Client Billing Lawyer diary 1 · Lamia Hossain Harborgate · Harborgate',
                'closed_flag' => true,
                'attachment_ref' => 'Kathmandu File reference 1',
                'minutes_spent' => 64,
                'cost_impact' => 1933.00,
                'diary_note' => 'Client Billing Lawyer diary 1 · Lamia Hossain Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1933.00 NPR. It belongs on the Diary · Harborgate book and is not reused by another application.'
            ]
        );
        ClientBillingLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Billing Lawyer diary 2 · Kabir Sultana Harborgate · Harborgate'],
            [
                'entry_title' => 'Client Billing Lawyer diary 2 · Kabir Sultana Harborgate · Harborgate',
                'closed_flag' => false,
                'attachment_ref' => 'Kathmandu File reference 2',
                'minutes_spent' => 69,
                'cost_impact' => 1957.00,
                'diary_note' => 'Client Billing Lawyer diary 2 · Kabir Sultana Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1957.00 NPR. It belongs on the Diary · Harborgate book and is not reused by another application.'
            ]
        );
        ClientBillingLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Billing Lawyer diary 3 · Nusrat Hossain Harborgate · Harborgate'],
            [
                'entry_title' => 'Client Billing Lawyer diary 3 · Nusrat Hossain Harborgate · Harborgate',
                'closed_flag' => true,
                'attachment_ref' => 'Kathmandu File reference 3',
                'minutes_spent' => 74,
                'cost_impact' => 1981.00,
                'diary_note' => 'Client Billing Lawyer diary 3 · Nusrat Hossain Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 1981.00 NPR. It belongs on the Diary · Harborgate book and is not reused by another application.'
            ]
        );
        ClientBillingLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Billing Lawyer diary 4 · Tariq Sultana Harborgate · Harborgate'],
            [
                'entry_title' => 'Client Billing Lawyer diary 4 · Tariq Sultana Harborgate · Harborgate',
                'closed_flag' => false,
                'attachment_ref' => 'Kathmandu File reference 4',
                'minutes_spent' => 79,
                'cost_impact' => 2005.00,
                'diary_note' => 'Client Billing Lawyer diary 4 · Tariq Sultana Harborgate · Harborgate is a professional services row for Harborgate in Kathmandu, Nepal. The amount on this row is 2005.00 NPR. It belongs on the Diary · Harborgate book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-billing-lawyer-open'],
            [
                'title' => 'How Harborgate opens Client Billing Lawyer',
                'excerpt' => 'In Kathmandu, Harborgate runs Client Billing Lawyer as the daily book of the office, from the first quote to the paid invoice.',
                'body' => 'Harborgate in Kathmandu runs Client Billing Lawyer from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-billing-lawyer-monday'],
            [
                'title' => 'Client Billing Lawyer Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Client Billing Lawyer, then Money · Harborgate, then Diary · Harborgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

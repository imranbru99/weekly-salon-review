<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklySalonReviewRecord;
use App\Models\WeeklySalonReviewParty;
use App\Models\WeeklySalonReviewCash;
use App\Models\WeeklySalonReviewCrew;
use App\Models\WeeklySalonReviewSupply;
use App\Models\WeeklySalonReviewDiary;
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
                'name' => 'Northloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000701',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-salon-review.test'],
            [
                'name' => 'Mateo Silva Northloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000007011',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-salon-review.test'],
            [
                'name' => 'Sofia Pereira Northloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000007012',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northloft',
            'legal_name' => 'Northloft Weekly Salon Review',
            'tagline' => 'Weekly Salon Review in Buenos Aires',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '801 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000701',
            'company_email' => 'hello@weekly-salon-review.test',
            'whatsapp' => '5400000701',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'NORT-0701',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklySalonReviewRecord::query()->updateOrCreate(
            ['service_name' => 'Weekly Salon Review record 1 · Mateo Silva Northloft · Northloft'],
            [
                'service_name' => 'Weekly Salon Review record 1 · Mateo Silva Northloft · Northloft',
                'stylist_name' => 'Mateo Silva Northloft',
                'retail_added' => true,
                'opened_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'external_ref' => 'Buenos Aires External reference 1'
            ]
        );
        WeeklySalonReviewRecord::query()->updateOrCreate(
            ['service_name' => 'Weekly Salon Review record 2 · Sofia Pereira Northloft · Northloft'],
            [
                'service_name' => 'Weekly Salon Review record 2 · Sofia Pereira Northloft · Northloft',
                'stylist_name' => 'Sofia Pereira Northloft',
                'retail_added' => false,
                'opened_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'external_ref' => 'Buenos Aires External reference 2'
            ]
        );
        WeeklySalonReviewRecord::query()->updateOrCreate(
            ['service_name' => 'Weekly Salon Review record 3 · Camila Silva Northloft · Northloft'],
            [
                'service_name' => 'Weekly Salon Review record 3 · Camila Silva Northloft · Northloft',
                'stylist_name' => 'Camila Silva Northloft',
                'retail_added' => true,
                'opened_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'external_ref' => 'Buenos Aires External reference 3'
            ]
        );
        WeeklySalonReviewRecord::query()->updateOrCreate(
            ['service_name' => 'Weekly Salon Review record 4 · Andre Pereira Northloft · Northloft'],
            [
                'service_name' => 'Weekly Salon Review record 4 · Andre Pereira Northloft · Northloft',
                'stylist_name' => 'Andre Pereira Northloft',
                'retail_added' => false,
                'opened_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'external_ref' => 'Buenos Aires External reference 4'
            ]
        );
        WeeklySalonReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Salon Review party 1 · Lucia Silva Northloft · Northloft'],
            [
                'account_name' => 'Weekly Salon Review party 1 · Lucia Silva Northloft · Northloft',
                'contact_name' => 'Lucia Silva Northloft',
                'opened_on' => '2026-12-27',
                'priority_band' => 'low',
                'location_name' => 'Lucia Silva Northloft',
                'approved_flag' => true
            ]
        );
        WeeklySalonReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Salon Review party 2 · Diego Pereira Northloft · Northloft'],
            [
                'account_name' => 'Weekly Salon Review party 2 · Diego Pereira Northloft · Northloft',
                'contact_name' => 'Diego Pereira Northloft',
                'opened_on' => '2026-12-01',
                'priority_band' => 'normal',
                'location_name' => 'Diego Pereira Northloft',
                'approved_flag' => false
            ]
        );
        WeeklySalonReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Salon Review party 3 · Valentina Silva Northloft · Northloft'],
            [
                'account_name' => 'Weekly Salon Review party 3 · Valentina Silva Northloft · Northloft',
                'contact_name' => 'Valentina Silva Northloft',
                'opened_on' => '2026-12-02',
                'priority_band' => 'high',
                'location_name' => 'Valentina Silva Northloft',
                'approved_flag' => true
            ]
        );
        WeeklySalonReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Salon Review party 4 · Noah Pereira Northloft · Northloft'],
            [
                'account_name' => 'Weekly Salon Review party 4 · Noah Pereira Northloft · Northloft',
                'contact_name' => 'Noah Pereira Northloft',
                'opened_on' => '2026-12-03',
                'priority_band' => 'urgent',
                'location_name' => 'Noah Pereira Northloft',
                'approved_flag' => false
            ]
        );
        WeeklySalonReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Salon Review cash 1 · Isabella Silva Northloft · Northloft'],
            [
                'payer_name' => 'Weekly Salon Review cash 1 · Isabella Silva Northloft · Northloft',
                'due_on' => '2026-12-27',
                'money_state' => 'draft',
                'reference_code' => 'Buenos Aires Reference 1',
                'currency_code' => 'Buenos Aires Currency 1',
                'money_note' => 'Weekly Salon Review cash 1 · Isabella Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3781.00 ARS. It belongs on the Money · Northloft book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Salon Review cash 2 · Leo Pereira Northloft · Northloft'],
            [
                'payer_name' => 'Weekly Salon Review cash 2 · Leo Pereira Northloft · Northloft',
                'due_on' => '2026-12-01',
                'money_state' => 'sent',
                'reference_code' => 'Buenos Aires Reference 2',
                'currency_code' => 'Buenos Aires Currency 2',
                'money_note' => 'Weekly Salon Review cash 2 · Leo Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3805.00 ARS. It belongs on the Money · Northloft book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Salon Review cash 3 · Maya Silva Northloft · Northloft'],
            [
                'payer_name' => 'Weekly Salon Review cash 3 · Maya Silva Northloft · Northloft',
                'due_on' => '2026-12-02',
                'money_state' => 'partial',
                'reference_code' => 'Buenos Aires Reference 3',
                'currency_code' => 'Buenos Aires Currency 3',
                'money_note' => 'Weekly Salon Review cash 3 · Maya Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3829.00 ARS. It belongs on the Money · Northloft book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewCash::query()->updateOrCreate(
            ['payer_name' => 'Weekly Salon Review cash 4 · Owen Pereira Northloft · Northloft'],
            [
                'payer_name' => 'Weekly Salon Review cash 4 · Owen Pereira Northloft · Northloft',
                'due_on' => '2026-12-03',
                'money_state' => 'paid',
                'reference_code' => 'Buenos Aires Reference 4',
                'currency_code' => 'Buenos Aires Currency 4',
                'money_note' => 'Weekly Salon Review cash 4 · Owen Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3853.00 ARS. It belongs on the Money · Northloft book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Salon Review crew 1 · Mateo Silva Northloft · Northloft'],
            [
                'role_title' => 'Weekly Salon Review crew 1 · Mateo Silva Northloft · Northloft',
                'phone_no' => 'Buenos Aires Phone 1',
                'hired_on' => '2026-12-27',
                'station_name' => 'Mateo Silva Northloft',
                'review_on' => '2026-12-27',
                'crew_note' => 'Weekly Salon Review crew 1 · Mateo Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3792.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Salon Review crew 2 · Sofia Pereira Northloft · Northloft'],
            [
                'role_title' => 'Weekly Salon Review crew 2 · Sofia Pereira Northloft · Northloft',
                'phone_no' => 'Buenos Aires Phone 2',
                'hired_on' => '2026-12-01',
                'station_name' => 'Sofia Pereira Northloft',
                'review_on' => '2026-12-01',
                'crew_note' => 'Weekly Salon Review crew 2 · Sofia Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3816.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Salon Review crew 3 · Camila Silva Northloft · Northloft'],
            [
                'role_title' => 'Weekly Salon Review crew 3 · Camila Silva Northloft · Northloft',
                'phone_no' => 'Buenos Aires Phone 3',
                'hired_on' => '2026-12-02',
                'station_name' => 'Camila Silva Northloft',
                'review_on' => '2026-12-02',
                'crew_note' => 'Weekly Salon Review crew 3 · Camila Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3840.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewCrew::query()->updateOrCreate(
            ['role_title' => 'Weekly Salon Review crew 4 · Andre Pereira Northloft · Northloft'],
            [
                'role_title' => 'Weekly Salon Review crew 4 · Andre Pereira Northloft · Northloft',
                'phone_no' => 'Buenos Aires Phone 4',
                'hired_on' => '2026-12-03',
                'station_name' => 'Andre Pereira Northloft',
                'review_on' => '2026-12-03',
                'crew_note' => 'Weekly Salon Review crew 4 · Andre Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3864.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Salon Review supply 1 · Lucia Silva Northloft · Northloft'],
            [
                'item_name' => 'Weekly Salon Review supply 1 · Lucia Silva Northloft · Northloft',
                'last_cost' => 3803.00,
                'next_delivery' => '2026-12-27',
                'supply_note' => 'Weekly Salon Review supply 1 · Lucia Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3803.00 ARS. It belongs on the Suppliers · Weekly Salon Review book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 1',
                'currency_code' => 'Buenos Aires Currency 1'
            ]
        );
        WeeklySalonReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Salon Review supply 2 · Diego Pereira Northloft · Northloft'],
            [
                'item_name' => 'Weekly Salon Review supply 2 · Diego Pereira Northloft · Northloft',
                'last_cost' => 3827.00,
                'next_delivery' => '2026-12-01',
                'supply_note' => 'Weekly Salon Review supply 2 · Diego Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3827.00 ARS. It belongs on the Suppliers · Weekly Salon Review book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 2',
                'currency_code' => 'Buenos Aires Currency 2'
            ]
        );
        WeeklySalonReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Salon Review supply 3 · Valentina Silva Northloft · Northloft'],
            [
                'item_name' => 'Weekly Salon Review supply 3 · Valentina Silva Northloft · Northloft',
                'last_cost' => 3851.00,
                'next_delivery' => '2026-12-02',
                'supply_note' => 'Weekly Salon Review supply 3 · Valentina Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3851.00 ARS. It belongs on the Suppliers · Weekly Salon Review book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 3',
                'currency_code' => 'Buenos Aires Currency 3'
            ]
        );
        WeeklySalonReviewSupply::query()->updateOrCreate(
            ['item_name' => 'Weekly Salon Review supply 4 · Noah Pereira Northloft · Northloft'],
            [
                'item_name' => 'Weekly Salon Review supply 4 · Noah Pereira Northloft · Northloft',
                'last_cost' => 3875.00,
                'next_delivery' => '2026-12-03',
                'supply_note' => 'Weekly Salon Review supply 4 · Noah Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3875.00 ARS. It belongs on the Suppliers · Weekly Salon Review book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 4',
                'currency_code' => 'Buenos Aires Currency 4'
            ]
        );
        WeeklySalonReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Salon Review diary 1 · Isabella Silva Northloft · Northloft'],
            [
                'witness_name' => 'Weekly Salon Review diary 1 · Isabella Silva Northloft · Northloft',
                'next_step' => 'Buenos Aires Next step 1',
                'happened_on' => '2026-12-27',
                'follow_up_on' => '2026-12-27',
                'closed_flag' => true,
                'entry_body' => 'Weekly Salon Review diary 1 · Isabella Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3814.00 ARS. It belongs on the Diary · Northloft book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Salon Review diary 2 · Leo Pereira Northloft · Northloft'],
            [
                'witness_name' => 'Weekly Salon Review diary 2 · Leo Pereira Northloft · Northloft',
                'next_step' => 'Buenos Aires Next step 2',
                'happened_on' => '2026-12-01',
                'follow_up_on' => '2026-12-01',
                'closed_flag' => false,
                'entry_body' => 'Weekly Salon Review diary 2 · Leo Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3838.00 ARS. It belongs on the Diary · Northloft book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Salon Review diary 3 · Maya Silva Northloft · Northloft'],
            [
                'witness_name' => 'Weekly Salon Review diary 3 · Maya Silva Northloft · Northloft',
                'next_step' => 'Buenos Aires Next step 3',
                'happened_on' => '2026-12-02',
                'follow_up_on' => '2026-12-02',
                'closed_flag' => true,
                'entry_body' => 'Weekly Salon Review diary 3 · Maya Silva Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3862.00 ARS. It belongs on the Diary · Northloft book and is not reused by another application.'
            ]
        );
        WeeklySalonReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Salon Review diary 4 · Owen Pereira Northloft · Northloft'],
            [
                'witness_name' => 'Weekly Salon Review diary 4 · Owen Pereira Northloft · Northloft',
                'next_step' => 'Buenos Aires Next step 4',
                'happened_on' => '2026-12-03',
                'follow_up_on' => '2026-12-03',
                'closed_flag' => false,
                'entry_body' => 'Weekly Salon Review diary 4 · Owen Pereira Northloft · Northloft is a salon and wellness row for Northloft in Buenos Aires, Argentina. The amount on this row is 3886.00 ARS. It belongs on the Diary · Northloft book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-salon-review-open'],
            [
                'title' => 'How Northloft opens Weekly Salon Review',
                'excerpt' => 'Open Northloft when the salon in Buenos Aires needs Weekly Salon Review handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Northloft in Buenos Aires runs Weekly Salon Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-salon-review-monday'],
            [
                'title' => 'Weekly Salon Review Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Weekly Salon Review, then Money · Northloft, then Diary · Northloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

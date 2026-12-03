<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicWhiteLabelRecord;
use App\Models\ClinicWhiteLabelParty;
use App\Models\ClinicWhiteLabelCash;
use App\Models\ClinicWhiteLabelCrew;
use App\Models\ClinicWhiteLabelSupply;
use App\Models\ClinicWhiteLabelDiary;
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
                'name' => 'Beaconandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000328',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-white-label.test'],
            [
                'name' => 'Mateo Fernandes Beaconandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000003281',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-white-label.test'],
            [
                'name' => 'Sofia Ibarra Beaconandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000003282',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beaconandco',
            'legal_name' => 'Beaconandco Clinic White Label',
            'tagline' => 'Clinic White Label in Austin',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '428 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000328',
            'company_email' => 'hello@clinic-white-label.test',
            'whatsapp' => '100000328',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'BEAC-0328',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicWhiteLabelRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic White Label record 1 · Mateo Fernandes Beaconandco · Beaconandco'],
            [
                'chart_no' => 'Clinic White Label record 1 · Mateo Fernandes Beaconandco · Beaconandco',
                'clinician_name' => 'Mateo Fernandes Beaconandco',
                'fee_amount' => 1472.00,
                'priority_band' => 'low',
                'location_name' => 'Mateo Fernandes Beaconandco',
                'renewal_on' => '2026-12-05'
            ]
        );
        ClinicWhiteLabelRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic White Label record 2 · Sofia Ibarra Beaconandco · Beaconandco'],
            [
                'chart_no' => 'Clinic White Label record 2 · Sofia Ibarra Beaconandco · Beaconandco',
                'clinician_name' => 'Sofia Ibarra Beaconandco',
                'fee_amount' => 1496.00,
                'priority_band' => 'normal',
                'location_name' => 'Sofia Ibarra Beaconandco',
                'renewal_on' => '2026-12-06'
            ]
        );
        ClinicWhiteLabelRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic White Label record 3 · Camila Fernandes Beaconandco · Beaconandco'],
            [
                'chart_no' => 'Clinic White Label record 3 · Camila Fernandes Beaconandco · Beaconandco',
                'clinician_name' => 'Camila Fernandes Beaconandco',
                'fee_amount' => 1520.00,
                'priority_band' => 'high',
                'location_name' => 'Camila Fernandes Beaconandco',
                'renewal_on' => '2026-12-07'
            ]
        );
        ClinicWhiteLabelRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic White Label record 4 · Andre Ibarra Beaconandco · Beaconandco'],
            [
                'chart_no' => 'Clinic White Label record 4 · Andre Ibarra Beaconandco · Beaconandco',
                'clinician_name' => 'Andre Ibarra Beaconandco',
                'fee_amount' => 1544.00,
                'priority_band' => 'urgent',
                'location_name' => 'Andre Ibarra Beaconandco',
                'renewal_on' => '2026-12-08'
            ]
        );
        ClinicWhiteLabelParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic White Label party 1 · Lucia Fernandes Beaconandco · Beaconandco'],
            [
                'patient_name' => 'Clinic White Label party 1 · Lucia Fernandes Beaconandco · Beaconandco',
                'chart_no' => 'Austin Chart 1',
                'visit_count' => 60,
                'next_visit' => '2026-12-05',
                'due_on' => '2026-12-05',
                'approved_flag' => true
            ]
        );
        ClinicWhiteLabelParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic White Label party 2 · Diego Ibarra Beaconandco · Beaconandco'],
            [
                'patient_name' => 'Clinic White Label party 2 · Diego Ibarra Beaconandco · Beaconandco',
                'chart_no' => 'Austin Chart 2',
                'visit_count' => 65,
                'next_visit' => '2026-12-06',
                'due_on' => '2026-12-06',
                'approved_flag' => false
            ]
        );
        ClinicWhiteLabelParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic White Label party 3 · Valentina Fernandes Beaconandco · Beaconandco'],
            [
                'patient_name' => 'Clinic White Label party 3 · Valentina Fernandes Beaconandco · Beaconandco',
                'chart_no' => 'Austin Chart 3',
                'visit_count' => 70,
                'next_visit' => '2026-12-07',
                'due_on' => '2026-12-07',
                'approved_flag' => true
            ]
        );
        ClinicWhiteLabelParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic White Label party 4 · Noah Ibarra Beaconandco · Beaconandco'],
            [
                'patient_name' => 'Clinic White Label party 4 · Noah Ibarra Beaconandco · Beaconandco',
                'chart_no' => 'Austin Chart 4',
                'visit_count' => 75,
                'next_visit' => '2026-12-08',
                'due_on' => '2026-12-08',
                'approved_flag' => false
            ]
        );
        ClinicWhiteLabelCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic White Label cash 1 · Isabella Fernandes Beaconandco · Beaconandco'],
            [
                'currency_code' => 'Clinic White Label cash 1 · Isabella Fernandes Beaconandco · Beaconandco',
                'late_fee' => 1494.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-05',
                'net_amount' => 1494.00,
                'chase_on' => '2026-12-05'
            ]
        );
        ClinicWhiteLabelCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic White Label cash 2 · Leo Ibarra Beaconandco · Beaconandco'],
            [
                'currency_code' => 'Clinic White Label cash 2 · Leo Ibarra Beaconandco · Beaconandco',
                'late_fee' => 1518.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-06',
                'net_amount' => 1518.00,
                'chase_on' => '2026-12-06'
            ]
        );
        ClinicWhiteLabelCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic White Label cash 3 · Maya Fernandes Beaconandco · Beaconandco'],
            [
                'currency_code' => 'Clinic White Label cash 3 · Maya Fernandes Beaconandco · Beaconandco',
                'late_fee' => 1542.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-07',
                'net_amount' => 1542.00,
                'chase_on' => '2026-12-07'
            ]
        );
        ClinicWhiteLabelCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic White Label cash 4 · Owen Ibarra Beaconandco · Beaconandco'],
            [
                'currency_code' => 'Clinic White Label cash 4 · Owen Ibarra Beaconandco · Beaconandco',
                'late_fee' => 1566.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-08',
                'net_amount' => 1566.00,
                'chase_on' => '2026-12-08'
            ]
        );
        ClinicWhiteLabelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic White Label crew 1 · Mateo Fernandes Beaconandco · Beaconandco'],
            [
                'emergency_name' => 'Clinic White Label crew 1 · Mateo Fernandes Beaconandco · Beaconandco',
                'shift_name' => 'open',
                'hired_on' => '2026-12-05',
                'active_crew' => true,
                'review_on' => '2026-12-05',
                'overtime_ok' => true
            ]
        );
        ClinicWhiteLabelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic White Label crew 2 · Sofia Ibarra Beaconandco · Beaconandco'],
            [
                'emergency_name' => 'Clinic White Label crew 2 · Sofia Ibarra Beaconandco · Beaconandco',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-06',
                'active_crew' => false,
                'review_on' => '2026-12-06',
                'overtime_ok' => false
            ]
        );
        ClinicWhiteLabelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic White Label crew 3 · Camila Fernandes Beaconandco · Beaconandco'],
            [
                'emergency_name' => 'Clinic White Label crew 3 · Camila Fernandes Beaconandco · Beaconandco',
                'shift_name' => 'close',
                'hired_on' => '2026-12-07',
                'active_crew' => true,
                'review_on' => '2026-12-07',
                'overtime_ok' => true
            ]
        );
        ClinicWhiteLabelCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic White Label crew 4 · Andre Ibarra Beaconandco · Beaconandco'],
            [
                'emergency_name' => 'Clinic White Label crew 4 · Andre Ibarra Beaconandco · Beaconandco',
                'shift_name' => 'night',
                'hired_on' => '2026-12-08',
                'active_crew' => false,
                'review_on' => '2026-12-08',
                'overtime_ok' => false
            ]
        );
        ClinicWhiteLabelSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic White Label supply 1 · Lucia Fernandes Beaconandco · Beaconandco'],
            [
                'sku_code' => 'Clinic White Label supply 1 · Lucia Fernandes Beaconandco · Beaconandco',
                'next_delivery' => '2026-12-05',
                'preferred' => true,
                'contract_until' => '2026-12-05',
                'supply_note' => 'Clinic White Label supply 1 · Lucia Fernandes Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1516.00 USD. It belongs on the Suppliers · Clinic White Label book and is not reused by another application.',
                'tax_number' => 'Austin Tax number 1'
            ]
        );
        ClinicWhiteLabelSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic White Label supply 2 · Diego Ibarra Beaconandco · Beaconandco'],
            [
                'sku_code' => 'Clinic White Label supply 2 · Diego Ibarra Beaconandco · Beaconandco',
                'next_delivery' => '2026-12-06',
                'preferred' => false,
                'contract_until' => '2026-12-06',
                'supply_note' => 'Clinic White Label supply 2 · Diego Ibarra Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1540.00 USD. It belongs on the Suppliers · Clinic White Label book and is not reused by another application.',
                'tax_number' => 'Austin Tax number 2'
            ]
        );
        ClinicWhiteLabelSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic White Label supply 3 · Valentina Fernandes Beaconandco · Beaconandco'],
            [
                'sku_code' => 'Clinic White Label supply 3 · Valentina Fernandes Beaconandco · Beaconandco',
                'next_delivery' => '2026-12-07',
                'preferred' => true,
                'contract_until' => '2026-12-07',
                'supply_note' => 'Clinic White Label supply 3 · Valentina Fernandes Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1564.00 USD. It belongs on the Suppliers · Clinic White Label book and is not reused by another application.',
                'tax_number' => 'Austin Tax number 3'
            ]
        );
        ClinicWhiteLabelSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic White Label supply 4 · Noah Ibarra Beaconandco · Beaconandco'],
            [
                'sku_code' => 'Clinic White Label supply 4 · Noah Ibarra Beaconandco · Beaconandco',
                'next_delivery' => '2026-12-08',
                'preferred' => false,
                'contract_until' => '2026-12-08',
                'supply_note' => 'Clinic White Label supply 4 · Noah Ibarra Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1588.00 USD. It belongs on the Suppliers · Clinic White Label book and is not reused by another application.',
                'tax_number' => 'Austin Tax number 4'
            ]
        );
        ClinicWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic White Label diary 1 · Isabella Fernandes Beaconandco · Beaconandco'],
            [
                'witness_name' => 'Clinic White Label diary 1 · Isabella Fernandes Beaconandco · Beaconandco',
                'minutes_spent' => 60,
                'public_flag' => true,
                'next_step' => 'Austin Next step 1',
                'happened_at' => '2026-12-05 08:15:00',
                'entry_body' => 'Clinic White Label diary 1 · Isabella Fernandes Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1527.00 USD. It belongs on the Diary · Beaconandco book and is not reused by another application.'
            ]
        );
        ClinicWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic White Label diary 2 · Leo Ibarra Beaconandco · Beaconandco'],
            [
                'witness_name' => 'Clinic White Label diary 2 · Leo Ibarra Beaconandco · Beaconandco',
                'minutes_spent' => 65,
                'public_flag' => false,
                'next_step' => 'Austin Next step 2',
                'happened_at' => '2026-12-06 09:15:00',
                'entry_body' => 'Clinic White Label diary 2 · Leo Ibarra Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1551.00 USD. It belongs on the Diary · Beaconandco book and is not reused by another application.'
            ]
        );
        ClinicWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic White Label diary 3 · Maya Fernandes Beaconandco · Beaconandco'],
            [
                'witness_name' => 'Clinic White Label diary 3 · Maya Fernandes Beaconandco · Beaconandco',
                'minutes_spent' => 70,
                'public_flag' => true,
                'next_step' => 'Austin Next step 3',
                'happened_at' => '2026-12-07 10:15:00',
                'entry_body' => 'Clinic White Label diary 3 · Maya Fernandes Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1575.00 USD. It belongs on the Diary · Beaconandco book and is not reused by another application.'
            ]
        );
        ClinicWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic White Label diary 4 · Owen Ibarra Beaconandco · Beaconandco'],
            [
                'witness_name' => 'Clinic White Label diary 4 · Owen Ibarra Beaconandco · Beaconandco',
                'minutes_spent' => 75,
                'public_flag' => false,
                'next_step' => 'Austin Next step 4',
                'happened_at' => '2026-12-08 11:15:00',
                'entry_body' => 'Clinic White Label diary 4 · Owen Ibarra Beaconandco · Beaconandco is a healthcare row for Beaconandco in Austin, United States. The amount on this row is 1599.00 USD. It belongs on the Diary · Beaconandco book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-white-label-open'],
            [
                'title' => 'How Beaconandco opens Clinic White Label',
                'excerpt' => 'Beaconandco in Austin: For healthcare in Austin, Beaconandco uses Clinic White Label instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Beaconandco in Austin runs Clinic White Label from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-white-label-monday'],
            [
                'title' => 'Clinic White Label Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic White Label, then Money · Beaconandco, then Diary · Beaconandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

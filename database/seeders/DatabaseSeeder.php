<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffSchedulerSalonRecord;
use App\Models\StaffSchedulerSalonParty;
use App\Models\StaffSchedulerSalonCash;
use App\Models\StaffSchedulerSalonCrew;
use App\Models\StaffSchedulerSalonSupply;
use App\Models\StaffSchedulerSalonDiary;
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
                'name' => 'Hearthfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000684',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-scheduler-salon.test'],
            [
                'name' => 'Hana Chen Hearthfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000006841',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-scheduler-salon.test'],
            [
                'name' => 'Kenji Wong Hearthfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000006842',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthfield',
            'legal_name' => 'Hearthfield Staff Scheduler Salon',
            'tagline' => 'Staff Scheduler Salon in Penang',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '784 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000684',
            'company_email' => 'hello@staff-scheduler-salon.test',
            'whatsapp' => '6000000684',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'HEAR-0684',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffSchedulerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Staff Scheduler Salon record 1 · Hana Chen Hearthfield · Hearthfield'],
            [
                'service_name' => 'Staff Scheduler Salon record 1 · Hana Chen Hearthfield · Hearthfield',
                'stylist_name' => 'Hana Chen Hearthfield',
                'retail_added' => true,
                'reference_code' => 'Penang Reference 1',
                'due_on' => '2026-12-10',
                'external_ref' => 'Penang External reference 1'
            ]
        );
        StaffSchedulerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Staff Scheduler Salon record 2 · Kenji Wong Hearthfield · Hearthfield'],
            [
                'service_name' => 'Staff Scheduler Salon record 2 · Kenji Wong Hearthfield · Hearthfield',
                'stylist_name' => 'Kenji Wong Hearthfield',
                'retail_added' => false,
                'reference_code' => 'Penang Reference 2',
                'due_on' => '2026-12-11',
                'external_ref' => 'Penang External reference 2'
            ]
        );
        StaffSchedulerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Staff Scheduler Salon record 3 · Mei Chen Hearthfield · Hearthfield'],
            [
                'service_name' => 'Staff Scheduler Salon record 3 · Mei Chen Hearthfield · Hearthfield',
                'stylist_name' => 'Mei Chen Hearthfield',
                'retail_added' => true,
                'reference_code' => 'Penang Reference 3',
                'due_on' => '2026-12-12',
                'external_ref' => 'Penang External reference 3'
            ]
        );
        StaffSchedulerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Staff Scheduler Salon record 4 · Sora Wong Hearthfield · Hearthfield'],
            [
                'service_name' => 'Staff Scheduler Salon record 4 · Sora Wong Hearthfield · Hearthfield',
                'stylist_name' => 'Sora Wong Hearthfield',
                'retail_added' => false,
                'reference_code' => 'Penang Reference 4',
                'due_on' => '2026-12-13',
                'external_ref' => 'Penang External reference 4'
            ]
        );
        StaffSchedulerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Staff Scheduler Salon party 1 · Minh Chen Hearthfield · Hearthfield'],
            [
                'account_name' => 'Staff Scheduler Salon party 1 · Minh Chen Hearthfield · Hearthfield',
                'contact_name' => 'Minh Chen Hearthfield',
                'owner_name' => 'Minh Chen Hearthfield',
                'handler_name' => 'Minh Chen Hearthfield',
                'tax_amount' => 3447.00,
                'balance_due' => 3447.00
            ]
        );
        StaffSchedulerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Staff Scheduler Salon party 2 · Aya Wong Hearthfield · Hearthfield'],
            [
                'account_name' => 'Staff Scheduler Salon party 2 · Aya Wong Hearthfield · Hearthfield',
                'contact_name' => 'Aya Wong Hearthfield',
                'owner_name' => 'Aya Wong Hearthfield',
                'handler_name' => 'Aya Wong Hearthfield',
                'tax_amount' => 3471.00,
                'balance_due' => 3471.00
            ]
        );
        StaffSchedulerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Staff Scheduler Salon party 3 · Wei Chen Hearthfield · Hearthfield'],
            [
                'account_name' => 'Staff Scheduler Salon party 3 · Wei Chen Hearthfield · Hearthfield',
                'contact_name' => 'Wei Chen Hearthfield',
                'owner_name' => 'Wei Chen Hearthfield',
                'handler_name' => 'Wei Chen Hearthfield',
                'tax_amount' => 3495.00,
                'balance_due' => 3495.00
            ]
        );
        StaffSchedulerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Staff Scheduler Salon party 4 · Haruto Wong Hearthfield · Hearthfield'],
            [
                'account_name' => 'Staff Scheduler Salon party 4 · Haruto Wong Hearthfield · Hearthfield',
                'contact_name' => 'Haruto Wong Hearthfield',
                'owner_name' => 'Haruto Wong Hearthfield',
                'handler_name' => 'Haruto Wong Hearthfield',
                'tax_amount' => 3519.00,
                'balance_due' => 3519.00
            ]
        );
        StaffSchedulerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Scheduler Salon cash 1 · Linh Chen Hearthfield · Hearthfield'],
            [
                'payer_name' => 'Staff Scheduler Salon cash 1 · Linh Chen Hearthfield · Hearthfield',
                'due_on' => '2026-12-10',
                'net_amount' => 3458.00,
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        StaffSchedulerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Scheduler Salon cash 2 · Jiwoo Wong Hearthfield · Hearthfield'],
            [
                'payer_name' => 'Staff Scheduler Salon cash 2 · Jiwoo Wong Hearthfield · Hearthfield',
                'due_on' => '2026-12-11',
                'net_amount' => 3482.00,
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        StaffSchedulerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Scheduler Salon cash 3 · An Chen Hearthfield · Hearthfield'],
            [
                'payer_name' => 'Staff Scheduler Salon cash 3 · An Chen Hearthfield · Hearthfield',
                'due_on' => '2026-12-12',
                'net_amount' => 3506.00,
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        StaffSchedulerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Scheduler Salon cash 4 · Riku Wong Hearthfield · Hearthfield'],
            [
                'payer_name' => 'Staff Scheduler Salon cash 4 · Riku Wong Hearthfield · Hearthfield',
                'due_on' => '2026-12-13',
                'net_amount' => 3530.00,
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        StaffSchedulerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Scheduler Salon crew 1 · Hana Chen Hearthfield · Hearthfield'],
            [
                'role_title' => 'Staff Scheduler Salon crew 1 · Hana Chen Hearthfield · Hearthfield',
                'hourly_rate' => 3469.00,
                'hired_on' => '2026-12-10',
                'overtime_ok' => true,
                'crew_note' => 'Staff Scheduler Salon crew 1 · Hana Chen Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3469.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Hana Chen Hearthfield'
            ]
        );
        StaffSchedulerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Scheduler Salon crew 2 · Kenji Wong Hearthfield · Hearthfield'],
            [
                'role_title' => 'Staff Scheduler Salon crew 2 · Kenji Wong Hearthfield · Hearthfield',
                'hourly_rate' => 3493.00,
                'hired_on' => '2026-12-11',
                'overtime_ok' => false,
                'crew_note' => 'Staff Scheduler Salon crew 2 · Kenji Wong Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3493.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Kenji Wong Hearthfield'
            ]
        );
        StaffSchedulerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Scheduler Salon crew 3 · Mei Chen Hearthfield · Hearthfield'],
            [
                'role_title' => 'Staff Scheduler Salon crew 3 · Mei Chen Hearthfield · Hearthfield',
                'hourly_rate' => 3517.00,
                'hired_on' => '2026-12-12',
                'overtime_ok' => true,
                'crew_note' => 'Staff Scheduler Salon crew 3 · Mei Chen Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3517.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Mei Chen Hearthfield'
            ]
        );
        StaffSchedulerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Scheduler Salon crew 4 · Sora Wong Hearthfield · Hearthfield'],
            [
                'role_title' => 'Staff Scheduler Salon crew 4 · Sora Wong Hearthfield · Hearthfield',
                'hourly_rate' => 3541.00,
                'hired_on' => '2026-12-13',
                'overtime_ok' => false,
                'crew_note' => 'Staff Scheduler Salon crew 4 · Sora Wong Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3541.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'emergency_name' => 'Sora Wong Hearthfield'
            ]
        );
        StaffSchedulerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Scheduler Salon supply 1 · Minh Chen Hearthfield · Hearthfield'],
            [
                'item_name' => 'Staff Scheduler Salon supply 1 · Minh Chen Hearthfield · Hearthfield',
                'pack_qty' => 56,
                'preferred' => true,
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Minh Chen Hearthfield',
                'supply_note' => 'Staff Scheduler Salon supply 1 · Minh Chen Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3480.00 MYR. It belongs on the Suppliers · Staff Scheduler Salon book and is not reused by another application.'
            ]
        );
        StaffSchedulerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Scheduler Salon supply 2 · Aya Wong Hearthfield · Hearthfield'],
            [
                'item_name' => 'Staff Scheduler Salon supply 2 · Aya Wong Hearthfield · Hearthfield',
                'pack_qty' => 61,
                'preferred' => false,
                'contract_until' => '2026-12-11',
                'warehouse_name' => 'Aya Wong Hearthfield',
                'supply_note' => 'Staff Scheduler Salon supply 2 · Aya Wong Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3504.00 MYR. It belongs on the Suppliers · Staff Scheduler Salon book and is not reused by another application.'
            ]
        );
        StaffSchedulerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Scheduler Salon supply 3 · Wei Chen Hearthfield · Hearthfield'],
            [
                'item_name' => 'Staff Scheduler Salon supply 3 · Wei Chen Hearthfield · Hearthfield',
                'pack_qty' => 66,
                'preferred' => true,
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Wei Chen Hearthfield',
                'supply_note' => 'Staff Scheduler Salon supply 3 · Wei Chen Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3528.00 MYR. It belongs on the Suppliers · Staff Scheduler Salon book and is not reused by another application.'
            ]
        );
        StaffSchedulerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Scheduler Salon supply 4 · Haruto Wong Hearthfield · Hearthfield'],
            [
                'item_name' => 'Staff Scheduler Salon supply 4 · Haruto Wong Hearthfield · Hearthfield',
                'pack_qty' => 71,
                'preferred' => false,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Haruto Wong Hearthfield',
                'supply_note' => 'Staff Scheduler Salon supply 4 · Haruto Wong Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3552.00 MYR. It belongs on the Suppliers · Staff Scheduler Salon book and is not reused by another application.'
            ]
        );
        StaffSchedulerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Salon diary 1 · Linh Chen Hearthfield · Hearthfield'],
            [
                'location_name' => 'Staff Scheduler Salon diary 1 · Linh Chen Hearthfield · Hearthfield',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Staff Scheduler Salon diary 1 · Linh Chen Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3491.00 MYR. It belongs on the Diary · Hearthfield book and is not reused by another application.',
                'witness_name' => 'Linh Chen Hearthfield',
                'cost_impact' => 3491.00,
                'happened_on' => '2026-12-10'
            ]
        );
        StaffSchedulerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Salon diary 2 · Jiwoo Wong Hearthfield · Hearthfield'],
            [
                'location_name' => 'Staff Scheduler Salon diary 2 · Jiwoo Wong Hearthfield · Hearthfield',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Staff Scheduler Salon diary 2 · Jiwoo Wong Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3515.00 MYR. It belongs on the Diary · Hearthfield book and is not reused by another application.',
                'witness_name' => 'Jiwoo Wong Hearthfield',
                'cost_impact' => 3515.00,
                'happened_on' => '2026-12-11'
            ]
        );
        StaffSchedulerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Salon diary 3 · An Chen Hearthfield · Hearthfield'],
            [
                'location_name' => 'Staff Scheduler Salon diary 3 · An Chen Hearthfield · Hearthfield',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'Staff Scheduler Salon diary 3 · An Chen Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3539.00 MYR. It belongs on the Diary · Hearthfield book and is not reused by another application.',
                'witness_name' => 'An Chen Hearthfield',
                'cost_impact' => 3539.00,
                'happened_on' => '2026-12-12'
            ]
        );
        StaffSchedulerSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Staff Scheduler Salon diary 4 · Riku Wong Hearthfield · Hearthfield'],
            [
                'location_name' => 'Staff Scheduler Salon diary 4 · Riku Wong Hearthfield · Hearthfield',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'Staff Scheduler Salon diary 4 · Riku Wong Hearthfield · Hearthfield is a salon and wellness row for Hearthfield in Penang, Malaysia. The amount on this row is 3563.00 MYR. It belongs on the Diary · Hearthfield book and is not reused by another application.',
                'witness_name' => 'Riku Wong Hearthfield',
                'cost_impact' => 3563.00,
                'happened_on' => '2026-12-13'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-scheduler-salon-open'],
            [
                'title' => 'How Hearthfield opens Staff Scheduler Salon',
                'excerpt' => 'Staff Scheduler Salon at Hearthfield is how a Penang salon opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Hearthfield in Penang runs Staff Scheduler Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-scheduler-salon-monday'],
            [
                'title' => 'Staff Scheduler Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Staff Scheduler Salon, then Money · Hearthfield, then Diary · Hearthfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

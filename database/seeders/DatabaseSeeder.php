<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lead;
use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@crm.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $sales1 = User::factory()->create([
            'name' => 'Ranajit Hazra',
            'email' => 'ranajit@crm.com',
            'role' => 'sales',
            'password' => Hash::make('password'),
        ]);

        $sales2 = User::factory()->create([
            'name' => 'Sarah Jenkins',
            'email' => 'sarah@crm.com',
            'role' => 'sales',
            'password' => Hash::make('password'),
        ]);

        $ranajitLeads = [
            [
                'name' => 'Acme Innovations',
                'email' => 'contact@acme.com',
                'phone' => '+1 555-0101',
                'company' => 'Acme Corp',
                'status' => 'contacted',
                'source' => 'Website Form',
                'follow_ups' => [
                    ['notes' => 'Overdue: Send revised pricing structure.', 'date' => Carbon::now()->subDays(2), 'status' => 'pending'],
                    ['notes' => 'Due Today: Perform technical live demo.', 'date' => Carbon::now()->addHours(2), 'status' => 'pending'],
                    ['notes' => 'Upcoming: Contract review call.', 'date' => Carbon::now()->addDays(5), 'status' => 'pending'],
                    ['notes' => 'Initial introductory call completed.', 'date' => Carbon::now()->subDays(5), 'status' => 'completed'],
                ]
            ],
            [
                'name' => 'Starlight Media',
                'email' => 'hello@starlight.io',
                'phone' => '+1 555-0102',
                'company' => 'Starlight LLC',
                'status' => 'new',
                'source' => 'LinkedIn Lead Gen',
                'follow_ups' => [
                    ['notes' => 'Due Today: Send intro email & deck.', 'date' => Carbon::now()->addHours(4), 'status' => 'pending'],
                ]
            ],
            [
                'name' => 'Nexus Software',
                'email' => 'info@nexussoft.com',
                'phone' => '+1 555-0103',
                'company' => 'Nexus Inc',
                'status' => 'qualified',
                'source' => 'Cold Outreach',
                'follow_ups' => [
                    ['notes' => 'Overdue: Security review clearance.', 'date' => Carbon::now()->subDays(1), 'status' => 'pending'],
                ]
            ],
            [
                'name' => 'Legacy Retailers',
                'email' => 'buy@legacyretail.com',
                'phone' => '+1 555-0104',
                'company' => 'Legacy Group',
                'status' => 'lost',
                'source' => 'Trade Show',
                'follow_ups' => [
                    ['notes' => 'Budget canceled for Q3.', 'date' => Carbon::now()->subDays(10), 'status' => 'completed'],
                ]
            ],
        ];

        foreach ($ranajitLeads as $leadData) {
            $followUps = $leadData['follow_ups'];
            unset($leadData['follow_ups']);
            $leadData['user_id'] = $sales1->id;
            $lead = Lead::create($leadData);

            foreach ($followUps as $item) {
                FollowUp::create([
                    'lead_id' => $lead->id,
                    'user_id' => $sales1->id,
                    'notes' => $item['notes'],
                    'follow_up_date' => $item['date'],
                    'status' => $item['status'],
                ]);
            }
        }

        $sarahLead = Lead::create([
            'user_id' => $sales2->id,
            'name' => 'Apex Global',
            'email' => 'sales@apexglobal.org',
            'phone' => '+1 555-0201',
            'company' => 'Apex Systems',
            'status' => 'qualified',
            'source' => 'Referral',
        ]);

        FollowUp::create([
            'lead_id' => $sarahLead->id,
            'user_id' => $sales2->id,
            'notes' => 'Sarah\'s private follow-up task (Ranajit must NOT see this).',
            'follow_up_date' => Carbon::now()->addDays(1),
            'status' => 'pending',
        ]);

        Lead::create([
            'user_id' => null,
            'name' => 'Unassigned Enterprise Lead',
            'email' => 'enterprise@bigcorp.com',
            'phone' => '+1 555-0900',
            'company' => 'BigCorp Enterprise',
            'status' => 'new',
            'source' => 'Inbound Phone',
        ]);
    }
}

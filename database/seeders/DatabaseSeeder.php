<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Activity;
use App\Models\ActivityLog;
use Carbon\Carbon;

// Clear old logs and activities first
ActivityLog::truncate();
Activity::truncate();

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users
        $admin = User::firstOrCreate(
    ['email' => 'francis@npontu.com'],
    [
        'name'     => 'Francis Antwi',
        'password' => Hash::make('password'),
        'role'     => 'admin',
        'phone'    => '+233 55 000 0001',
    ]
);

$user1 = User::firstOrCreate(
    ['email' => 'ama@npontu.com'],
    [
        'name'     => 'Ama Owusu',
        'password' => Hash::make('password'),
        'role'     => 'support',
        'phone'    => '+233 55 000 0002',
    ]
);

$user2 = User::firstOrCreate(
    ['email' => 'kofi@npontu.com'],
    [
        'name'     => 'Kofi Mensah',
        'password' => Hash::make('password'),
        'role'     => 'support',
        'phone'    => '+233 55 000 0003',
    ]
);

        // Create activities
        $activities = [
            ['title' => 'Daily SMS Count vs Log Count',       'category' => 'SMS',      'description' => 'Compare daily SMS count against count from system logs to identify discrepancies.'],
            ['title' => 'Network Uptime Check',               'category' => 'Network',  'description' => 'Verify all network nodes are up and response times are within SLA.'],
            ['title' => 'Database Backup Verification',       'category' => 'Database', 'description' => 'Confirm that scheduled database backups completed successfully.'],
            ['title' => 'Application Error Log Review',       'category' => 'Logs',     'description' => 'Review application error logs and flag any critical exceptions.'],
            ['title' => 'API Gateway Health Check',           'category' => 'API',      'description' => 'Ping all registered API endpoints and confirm healthy responses.'],
            ['title' => 'Failed Transaction Report',          'category' => 'Finance',  'description' => 'Pull and review all failed transactions from the payment gateway.'],
            ['title' => 'Server Disk Usage Monitor',          'category' => 'Server',   'description' => 'Check disk usage across all servers and alert if above 80%.'],
            ['title' => 'Pending Support Ticket Review',      'category' => 'Support',  'description' => 'Review all open support tickets and update statuses accordingly.'],
        ];

        foreach ($activities as $data) {
            Activity::create(array_merge($data, ['is_active' => true]));
        }

        // Seed logs for last 5 days
        $allActivities = Activity::all();
        $users = [$admin, $user1, $user2];
        $statuses = ['done', 'done', 'done', 'pending'];
        $remarks = [
            'Completed without issues.',
            'All checks passed.',
            'Minor discrepancy noted, escalated to lead.',
            'Pending — awaiting response from vendor.',
            'Done. Report shared on Slack.',
            'No anomalies detected.',
            'Flagged 2 failed transactions for review.',
            'Disk at 74%, within safe range.',
        ];

        for ($i = 4; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            foreach ($allActivities as $index => $activity) {
                $user = $users[$index % count($users)];
                ActivityLog::create([
                    'activity_id' => $activity->id,
                    'user_id'     => $user->id,
                    'status'      => $statuses[$index % count($statuses)],
                    'remark'      => $remarks[$index % count($remarks)],
                    'log_date'    => $date,
                    'created_at'  => Carbon::parse($date)->setHour(rand(8, 17)),
                    'updated_at'  => Carbon::parse($date)->setHour(rand(8, 17)),
                ]);
            }
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@ironforge.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Membership Plans
        $plans = [
            [
                'name'          => 'Monthly',
                'slug'          => 'monthly',
                'description'   => 'Perfect for those starting their fitness journey.',
                'price'         => 49.99,
                'duration_days' => 30,
                'features'      => ['Full gym access', 'Locker room', 'Group classes', 'Fitness assessment'],
                'is_active'     => true,
            ],
            [
                'name'          => '3 Months',
                'slug'          => '3-months',
                'description'   => 'Commit to 3 months and see real results.',
                'price'         => 119.99,
                'duration_days' => 90,
                'features'      => ['Full gym access', 'Locker room', 'Group classes', 'Fitness assessment', 'Personal trainer session (1x)'],
                'is_active'     => true,
            ],
            [
                'name'          => 'Yearly',
                'slug'          => 'yearly',
                'description'   => 'Best value — train all year, save big.',
                'price'         => 399.99,
                'duration_days' => 365,
                'features'      => ['Full gym access', 'Locker room', 'Group classes', 'Fitness assessment', 'Personal trainer sessions (12x)', 'Nutrition consultation', 'Priority booking'],
                'is_active'     => true,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::create($plan);
        }

        // Sample Members
        $membersData = [
            ['name' => 'Marcus Johnson', 'email' => 'marcus@example.com', 'phone' => '+1-555-0101', 'age' => 28, 'gender' => 'male',   'weight' => 85.0,  'plan' => 1],
            ['name' => 'Sarah Williams', 'email' => 'sarah@example.com',  'phone' => '+1-555-0102', 'age' => 32, 'gender' => 'female', 'weight' => 62.5,  'plan' => 3],
            ['name' => 'James Chen',     'email' => 'james@example.com',  'phone' => '+1-555-0103', 'age' => 25, 'gender' => 'male',   'weight' => 78.0,  'plan' => 2],
            ['name' => 'Emily Davis',    'email' => 'emily@example.com',  'phone' => '+1-555-0104', 'age' => 29, 'gender' => 'female', 'weight' => 58.0,  'plan' => 1],
            ['name' => 'Michael Torres', 'email' => 'mike@example.com',   'phone' => '+1-555-0105', 'age' => 35, 'gender' => 'male',   'weight' => 92.0,  'plan' => 3],
            ['name' => 'Aisha Patel',    'email' => 'aisha@example.com',  'phone' => '+1-555-0106', 'age' => 27, 'gender' => 'female', 'weight' => 65.0,  'plan' => 2],
            ['name' => 'Chris Anderson', 'email' => 'chris@example.com',  'phone' => '+1-555-0107', 'age' => 31, 'gender' => 'male',   'weight' => 80.5,  'plan' => 1],
            ['name' => 'Lisa Martinez',  'email' => 'lisa@example.com',   'phone' => '+1-555-0108', 'age' => 26, 'gender' => 'female', 'weight' => 55.0,  'plan' => 3],
        ];

        $plans_obj = MembershipPlan::all();

        foreach ($membersData as $i => $md) {
            $member = Member::create([
                'full_name' => $md['name'],
                'email'     => $md['email'],
                'phone'     => $md['phone'],
                'age'       => $md['age'],
                'gender'    => $md['gender'],
                'weight'    => $md['weight'],
            ]);

            $plan      = $plans_obj->where('id', $md['plan'])->first();
            $startDate = Carbon::now()->subDays(rand(0, 60));
            $endDate   = $startDate->copy()->addDays($plan->duration_days);
            $isExpired = $endDate->isPast();

            $subscription = Subscription::create([
                'member_id'          => $member->id,
                'membership_plan_id' => $plan->id,
                'start_date'         => $startDate->toDateString(),
                'end_date'           => $endDate->toDateString(),
                'status'             => $isExpired ? 'expired' : 'active',
            ]);

            Payment::create([
                'member_id'       => $member->id,
                'subscription_id' => $subscription->id,
                'amount'          => $plan->price,
                'status'          => $i % 5 === 0 ? 'pending' : 'paid',
                'payment_method'  => ['cash', 'card', 'bank transfer'][rand(0, 2)],
                'payment_date'    => $startDate->toDateString(),
            ]);

        }
    }
}

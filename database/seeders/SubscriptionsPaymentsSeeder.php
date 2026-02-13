<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Subscription;
use App\Models\Payment;

class SubscriptionsPaymentsSeeder extends Seeder
{
    public function run(): void
    {
        Student::with('groups')->get()->each(function ($student) {
            foreach ($student->groups as $group) {
                $subscription = Subscription::factory()->create([
                    'student_id' => $student->id,
                    'group_id' => $group->id,
                ]);

                Payment::factory()->create([
                    'student_id' => $student->id,
                    'group_id' => $group->id,
                    'subscription_id' => $subscription->id,
                    'amount' => $subscription->price,
                ]);
            }
        });
    }
}
<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Student;
use App\Models\Subscription;
use Symfony\Component\Clock\now;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition()
    {
        return [
            'student_id' => Student::factory(),
            'group_id' => Group::factory(),
            'price' => $this->faker->randomFloat(2, 50, 200),
            'start_date' => now(),
            'end_date' => now()->addMonths(3),
            'status' => 1,
        ];
    }
}

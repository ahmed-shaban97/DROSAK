<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition()
    {
        $status = 1;

        return [
            'subscription_id' => Subscription::factory(),
            'student_id'      => Student::factory(),
            'group_id'        => Group::factory(),
            'amount'          => $this->faker->randomFloat(2, 50, 200),
            'payment_date'    => now(),
            'status'          => $status,

            // لينك إيصال (سترنج) لو مدفوع بس
            'receipt_path' => $status === 1
                ? 'https://drive.google.com/uc?export=view&id=' . $this->faker->unique()->numberBetween(100000, 999999)
                : null,

            // Notes
            'notes' => $status === 1
                ? $this->faker->sentence(5)
                : null,
        ];
    }
}

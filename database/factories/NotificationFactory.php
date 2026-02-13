<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Notification;
use App\Enums\NotificationTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            // المستخدم صاحب النوتيفيكيشن
            'user_id' => User::factory(),

            // Enum (هيتخزن كـ int تلقائي)
            'type' => $this->faker->randomElement(
                NotificationTypeEnum::cases()
            ),

            'title' => $this->faker->sentence(),
            'message' => $this->faker->paragraph(),

            // polymorphic (مفيش ربط افتراضي)
            'notifiable_type' => null,
            'notifiable_id'   => null,

            'is_read' => false,
            'read_at' => null,

            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Notification مقروءة
     */
    public function read(): static
    {
        return $this->state(fn () => [
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupFactory extends Factory
{
    protected $model = Group::class;

    public function definition(): array
    {
        return [
            'name' => 'Group ' . $this->faker->randomLetter() . ' - ' . $this->faker->numberBetween(1, 30),
            'teacher_id' => Teacher::factory(),
        ];
    }
}
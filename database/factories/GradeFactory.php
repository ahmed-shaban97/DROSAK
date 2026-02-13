<?php

namespace Database\Factories;

use App\Models\Grade;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition(): array
    {
        return [
            'score' => $this->faker->numberBetween(0, 10),
            'student_id' => null,
            'group_id' => null,
            'content_id' => null,
            'recorded_by' => null,
        ];
    }
}
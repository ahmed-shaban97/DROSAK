<?php

namespace Database\Factories;

use App\Models\Schedule;
use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        $start = $this->faker->time('H:i');

        return [
            'day' => $this->faker->randomElement(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday']),
            'start_at' => $start,
            'end_at' => date('H:i', strtotime($start . ' +2 hours')),
        ];
    }
}
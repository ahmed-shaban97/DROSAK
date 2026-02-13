<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Group;
use App\Models\Assistant;
use App\Enums\AttendanceStatusEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition()
    {
        return [
            'student_id' => Student::factory(),
            'group_id' => Group::factory(),
            'date' => $this->faker->date(),
            'status' => $this->faker->randomElement([AttendanceStatusEnum::present, AttendanceStatusEnum::absent]),
            'recorded_by' => Assistant::factory(),
        ];
    }
}

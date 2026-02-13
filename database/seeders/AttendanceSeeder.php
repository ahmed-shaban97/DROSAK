<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Attendance;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        Student::with('groups')->get()->each(function ($student) {
            foreach ($student->groups as $group) {
                Attendance::factory()->count(5)->create([
                    'student_id' => $student->id,
                    'group_id' => $group->id,
                ]);
            }
        });
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Content;
use App\Models\Student;
use App\Models\AssignmentSubmission;

class AssignmentsSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = Content::factory()
            ->count(5)
            ->create(['type' => 'assignment']);

        Student::all()->each(function ($student) use ($assignments) {
            AssignmentSubmission::factory()
                ->count(rand(1, 3))
                ->create([
                    'student_id' => $student->id,
                    'content_id' => $assignments->random()->id,
                ]);
        });
    }
}
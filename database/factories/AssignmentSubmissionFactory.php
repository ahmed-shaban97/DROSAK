<?php

namespace Database\Factories;

use App\Models\AssignmentSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentSubmissionFactory extends Factory
{
    protected $model = AssignmentSubmission::class;

    public function definition(): array
    {
        return [
            'content_id' => null, // هيتحدد في Seeder
            'student_id' => null, // هيتحدد في Seeder
            'file_path' => 'https://drive.google.com/file/d/' . $this->faker->regexify('[A-Za-z0-9_-]{25,35}') . '/view',
            'submitted_at' => now(),
        ];
    }
}
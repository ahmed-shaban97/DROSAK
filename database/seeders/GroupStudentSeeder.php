<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Student;
use Illuminate\Database\Seeder;

class GroupStudentSeeder extends Seeder
{
    public function run(): void
    {
        $groups = Group::all();

        foreach ($groups as $group) {
            $studentIds = Student::inRandomOrder()
                ->take(10)
                ->pluck('id');

                $group->students()->sync($studentIds);
        }
    }
}

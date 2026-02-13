<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Group;

class ParentsStudentsSeeder extends Seeder
{
    public function run(): void
    {
        $groups = Group::all();

        ParentModel::all()->each(function ($parent) use ($groups) {
            Student::factory()->count(3)->create([
                'parent_id' => $parent->id
            ])->each(function ($student) use ($groups) {
                $student->groups()->attach(
                    $groups->random(rand(1, 2))->pluck('id')->toArray()
                );
            });
        });
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\Group;
use App\Models\Assistant;

class GroupsSeeder extends Seeder
{
    public function run(): void
    {
        Teacher::all()->each(function ($teacher) {
            Group::factory()->count(2)->create([
                'teacher_id' => $teacher->id
            ]);

            Assistant::factory()->count(2)->create([
                'teacher_id' => $teacher->id
            ]);
        });
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Group;
use App\Models\Content;
use App\Models\Assistant;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $assistants = Assistant::all();

        Group::all()->each(function ($group) use ($assistants) {
            Content::factory()->count(3)->create([
                'group_id' => $group->id,
                'uploaded_by' => $assistants->random()->id,
                'type' => 'video'
            ]);
        });
    }
}

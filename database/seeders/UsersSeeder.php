<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\ParentModel;
use App\Enums\UserRoleEnum;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admins
        User::factory()->count(2)->create([
            'role' => UserRoleEnum::ADMIN->value
        ])->each(fn ($user) =>
            Admin::factory()->create(['user_id' => $user->id])
        );

        // Teachers
        User::factory()->count(3)->create([
            'role' => UserRoleEnum::TEACHER->value
        ])->each(fn ($user) =>
            Teacher::factory()->create(['user_id' => $user->id])
        );

        // Parents
        User::factory()->count(5)->create([
            'role' => UserRoleEnum::PARENT->value
        ])->each(fn ($user) =>
            ParentModel::factory()->create(['user_id' => $user->id])
        );
    }
}

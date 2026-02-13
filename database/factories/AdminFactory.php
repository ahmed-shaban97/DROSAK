<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Admin;
use App\Models\User;
use App\Enums\UserRoleEnum;
use Illuminate\Support\Str;

class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition()
    {
        $user = User::factory()->create([
            'role' => UserRoleEnum::ADMIN
        ]);

        return [
            'user_id' => $user->id,
        ];
    }
}
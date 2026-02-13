<?php
namespace Database\Factories;
use App\Models\User;
use App\Enums\UserRoleEnum;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
protected $model = User::class;

public function definition(): array
{
return [
'name' => $this->faker->name(),
'email' => $this->faker->unique()->safeEmail(),
'phone' => '+20' . $this->faker->randomElement(['10', '11', '12', '15']) . $this->faker->numerify('#######'),
'email_verified_at' => now(),
'password' => Hash::make('password'),
'role' => UserRoleEnum::STUDENT,
];
}

public function student()
{
return $this->state(fn () => ['role' => UserRoleEnum::STUDENT]);
}

public function teacher()
{
return $this->state(fn () => ['role' => UserRoleEnum::TEACHER]);
}

public function assistant()
{
return $this->state(fn () => ['role' => UserRoleEnum::ASSISTANT]);
}

public function parent()
{
return $this->state(fn () => ['role' => UserRoleEnum::PARENT]);
}

public function admin()
{
return $this->state(fn () => ['role' => UserRoleEnum::ADMIN]);
}
}

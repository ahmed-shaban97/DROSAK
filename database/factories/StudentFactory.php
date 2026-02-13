<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Student;
use App\Models\ParentModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'parent_id' => ParentModel::factory(),
        ];
    }
}
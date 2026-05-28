<?php

namespace App\Services;

use App\Models\User;
use App\Models\Student;
use App\Models\Group;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserRoleEnum;

class StudentService
{
    public function createOrRestoreStudent(array $data, array $groupIds)
{
    $user = User::withTrashed()
        ->where('email', $data['email'])
        ->first();

    if ($user) {
        $user->restore();
        $user->update([
            'name'  => $data['name'],
            'phone' => $data['phone'],
        ]);
    } else {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => UserRoleEnum::STUDENT->value,
        ]);
    }

    $student = Student::withTrashed()
        ->where('user_id', $user->id)
        ->first();

    if ($student) {
        $student->restore();
    } else {
        $student = Student::create([
            'user_id' => $user->id,
        ]);
    }

    $student->groups()->syncWithoutDetaching($groupIds);

    return $student;
}
}
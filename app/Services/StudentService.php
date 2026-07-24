<?php

namespace App\Services;

use App\Enums\UserRoleEnum;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentService
{
    public function createOrRestoreStudent(array $data, array $groupIds): Student
    {
        return DB::transaction(function () use ($data, $groupIds) {

            $user = User::withTrashed()
                ->where('email', $data['email'])
                ->where('role', UserRoleEnum::STUDENT->value)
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
        });
    }
}

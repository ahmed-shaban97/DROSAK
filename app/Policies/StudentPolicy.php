<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function view(User $user, Student $student): bool
    {
        return $this->ownsStudent($user, $student);
    }

    public function update(User $user, Student $student): bool
    {
        return $this->ownsStudent($user, $student);
    }

    public function delete(User $user, Student $student): bool
    {
        return $this->ownsStudent($user, $student);
    }

    private function ownsStudent(User $user, Student $student): bool
    {
        // Teacher
        if ($user->teacher) {
            return $student->groups()
                ->where('teacher_id', $user->teacher->id)
                ->exists();
        }

        // Assistant
        if ($user->assistant) {
            return $student->groups()
                ->where('teacher_id', $user->assistant->teacher_id)
                ->exists();
        }

        return false;
    }
}

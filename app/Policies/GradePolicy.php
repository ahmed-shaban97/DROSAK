<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\User;

class GradePolicy
{
    public function view(User $user, Grade $grade): bool
    {
        return $this->ownsGrade($user, $grade);
    }

    public function update(User $user, Grade $grade): bool
    {
        return $this->ownsGrade($user, $grade);
    }

    public function delete(User $user, Grade $grade): bool
    {
        return $this->ownsGrade($user, $grade);
    }

    private function ownsGrade(User $user, Grade $grade): bool
    {
        // Teacher
        if ($user->teacher) {
            return $grade->group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $grade->group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;

class AttendancePolicy
{
    public function view(User $user, Attendance $attendance): bool
    {
        return $this->ownsAttendance($user, $attendance);
    }

    public function update(User $user, Attendance $attendance): bool
    {
        return $this->ownsAttendance($user, $attendance);
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return $this->ownsAttendance($user, $attendance);
    }

    private function ownsAttendance(User $user, Attendance $attendance): bool
    {
        // Teacher
        if ($user->teacher) {
            return $attendance->group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $attendance->group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
}

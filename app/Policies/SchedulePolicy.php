<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Schedule;

class SchedulePolicy
{
    public function view(User $user, Schedule $schedule): bool
    {
        return $this->ownsSchedule($user, $schedule);
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $this->ownsSchedule($user, $schedule);
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $this->ownsSchedule($user, $schedule);
    }

    private function ownsSchedule(User $user, Schedule $schedule): bool
    {
        // Teacher
        if ($user->teacher) {
            return $schedule->group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $schedule->group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
}

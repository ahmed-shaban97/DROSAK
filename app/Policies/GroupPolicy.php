<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    public function view(User $user, Group $group): bool
    {
        return $this->ownsGroup($user, $group);
    }

    public function update(User $user, Group $group): bool
    {
        return $this->ownsGroup($user, $group);
    }

    public function delete(User $user, Group $group): bool
    {
        return $this->ownsGroup($user, $group);
    }

    private function ownsGroup(User $user, Group $group): bool
    {
        // Teacher
        if ($user->teacher) {
            return $group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
}
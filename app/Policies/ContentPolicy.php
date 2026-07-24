<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Content;

class ContentPolicy
{
    public function view(User $user, Content $content): bool
    {
        return $this->ownsContent($user, $content);
    }

    public function update(User $user, Content $content): bool
    {
        return $this->ownsContent($user, $content);
    }

    public function delete(User $user, Content $content): bool
    {
        return $this->ownsContent($user, $content);
    }

    private function ownsContent(User $user, Content $content): bool
    {
        // Teacher
        if ($user->teacher) {
            return $content->group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $content->group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
}

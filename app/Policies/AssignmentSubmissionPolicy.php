<?php

namespace App\Policies;

use App\Models\AssignmentSubmission;
use App\Models\User;

class AssignmentSubmissionPolicy
{
    public function view(User $user, AssignmentSubmission $submission): bool
    {
        return $this->ownsSubmission($user, $submission);
    }

    public function update(User $user, AssignmentSubmission $submission): bool
    {
        return $this->ownsSubmission($user, $submission);
    }

    public function delete(User $user, AssignmentSubmission $submission): bool
    {
        return $this->ownsSubmission($user, $submission);
    }

    private function ownsSubmission(User $user, AssignmentSubmission $submission): bool
    {
        // Teacher
        if ($user->teacher) {
            return $submission->content->group->teacher_id === $user->teacher->id;
        }

        // Assistant
        if ($user->assistant) {
            return $submission->content->group->teacher_id === $user->assistant->teacher_id;
        }

        return false;
    }
}

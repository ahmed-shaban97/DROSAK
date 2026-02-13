<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Assistant;

class AssistantPolicy
{
    /**
     * View any assistants (list)
     */
    public function viewAny(User $user): bool
    {
        return $user->role->value === \App\Enums\UserRoleEnum::TEACHER->value;
    }

    /**
     * View single assistant
     */
    public function view(User $user, Assistant $assistant): bool
    {
        return $user->teacher
            && $assistant->teacher_id === $user->teacher->id;
    }

    /**
     * Create assistant
     */
    public function create(User $user): bool
    {
        return $user->teacher !== null;
    }

    /**
     * Update assistant
     */
    public function update(User $user, Assistant $assistant): bool
    {
        return $user->teacher
            && $assistant->teacher_id === $user->teacher->id;
    }

    /**
     * Delete assistant
     */
    public function delete(User $user, Assistant $assistant): bool
    {
        return $user->teacher
            && $assistant->teacher_id === $user->teacher->id;
    }
}

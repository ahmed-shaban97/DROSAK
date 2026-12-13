<?php

namespace App\Policies;

use App\Models\ParentModel;
use App\Models\User;

class ParentPolicy
{
    public function view(User $user, ParentModel $parent): bool
    {
        $teacherId = $this->teacherId($user);

        if (! $teacherId) {
            return false;
        }

        return ! $parent->students()->exists()
            || $parent->students()
                ->whereHas('groups', fn ($q) => $q->where('teacher_id', $teacherId))
                ->exists();
    }

    public function delete(User $user, ParentModel $parent): bool
    {
        $teacherId = $this->teacherId($user);

        if (! $teacherId || ! $parent->students()->exists()) {
            return false;
        }

        return ! $parent->students()
            ->whereDoesntHave('groups', fn ($q) => $q->where('teacher_id', $teacherId))
            ->exists();
    }

    private function teacherId(User $user): ?int
    {
        return $user->teacher?->id ?? $user->assistant?->teacher_id;
    }
}

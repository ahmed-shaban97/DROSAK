<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use App\Models\Group;
use App\Models\Content;
trait HasTeacherContext
{
    protected function getTeacherId(): int
    {
        $user = Auth::user();

        // Teacher
        if ($user->teacher) {
            return $user->teacher->id;
        }

        // Assistant
        if ($user->assistant && $user->assistant->teacher_id) {
            return $user->assistant->teacher_id;
        }

        abort(403, 'Unauthorized');
    }

    protected function isTeacher(): bool
    {
        return Auth::user()->teacher !== null;
    }

    protected function isAssistant(): bool
    {
        return Auth::user()->assistant !== null;
    }

    protected function getTeacher()
    {
        $user = Auth::user();

        if ($user->teacher) {
            return $user->teacher;
        }

        if ($user->assistant) {
            return $user->assistant->teacher;
        }

        abort(403);
    }

    protected function getPanelPrefix(): string
    {
        return $this->isTeacher()
            ? 'teacher'
            : 'assistant';
    }


}

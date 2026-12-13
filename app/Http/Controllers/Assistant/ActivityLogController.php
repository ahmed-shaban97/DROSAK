<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Models\Assistant;
use App\Models\Teacher;
use App\Models\User;
use App\Support\ActivityChanges;
use App\Traits\HasTeacherContext;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    use HasTeacherContext;

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search'    => 'nullable|string|max:100',
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date|after_or_equal:date_from',
        ]);

        $query = Activity::query()->latest();

        if (auth()->user()->role !== UserRoleEnum::ADMIN) {
            $this->scopeToCurrentUser($query);
        }

        $activities = $query
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                        ->orWhere('subject_type', 'like', "%{$search}%")
                        ->orWhereHasMorph('causer', [User::class], function ($sub) use ($search) {
                            $sub->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['date_from'] ?? null, fn($q, $date) =>
            $q->where('created_at', '>=', Carbon::parse($date)->startOfDay()))
            ->when($filters['date_to'] ?? null, fn($q, $date) =>
            $q->where('created_at', '<=', Carbon::parse($date)->endOfDay()))
            ->with('causer', 'subject')
            ->paginate(15)
            ->withQueryString();
$changes = new ActivityChanges($activities->items());

return view('assistant.activity-logs.index', compact('activities', 'changes'));
    }

    private function scopeToCurrentUser(Builder $query): void
    {
        // Assistant: own actions only
        if (! $this->isTeacher()) {
            $query->where('causer_type', User::class)
                ->where('causer_id', auth()->id());

            return;
        }

        // Teacher: team actions + students' submissions in own groups
        $teacherId = $this->getTeacherId();

        $query->where(function ($q) use ($teacherId) {
            $q->where(function ($q) use ($teacherId) {
                $q->where('causer_type', User::class)
                    ->whereIn('causer_id', $this->teamUserIds($teacherId));
            })->orWhere(function ($q) use ($teacherId) {
                $q->where('subject_type', AssignmentSubmission::class)
                    ->whereIn('subject_id', $this->mySubmissionIds($teacherId));
            });
        });
    }

    private function teamUserIds(int $teacherId): array
    {
        return Assistant::where('teacher_id', $teacherId)
            ->pluck('user_id')
            ->push(Teacher::whereKey($teacherId)->value('user_id'))
            ->filter()
            ->values()
            ->all();
    }

    private function mySubmissionIds(int $teacherId)
    {
        return AssignmentSubmission::withTrashed()
            ->whereHas('content.group', fn($q) => $q->where('teacher_id', $teacherId))
            ->select('id');
    }
}

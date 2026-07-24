<?php

namespace App\Http\Controllers\Assistant;

use App\Enums\NotificationTypeEnum;
use App\Models\Group;
use App\Models\Schedule;
use App\Services\NotificationService;
use App\Http\Requests\ScheduleRequest;
use App\Http\Controllers\Controller;
use App\Traits\HasTeacherContext;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    use HasTeacherContext;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(Group $group)
    {
        $this->authorize('view', $group);

        $schedules = $group->schedules;

        return view('assistant.groups.schedules.index', compact('group', 'schedules'));
    }

    public function create(Group $group)
    {
        $this->authorize('view', $group);

        $groups = $this->getTeacher()->groups()->get();

        return view('assistant.groups.schedules.create', compact('group', 'groups'));
    }

    public function store(ScheduleRequest $request, Group $group)
    {
        $this->authorize('view', $group);

        $schedule = $group->schedules()->create([
            'day'      => $request->day,
            'start_at' => $request->start_at,
            'end_at'   => $request->end_at,
        ]);

        $students = $group->studentUsers()->filter();

        $this->notificationService->send(
            $students,
            NotificationTypeEnum::schedule,
            'New Schedule Added',
            "A new session has been added to {$group->name} on {$schedule->day} from {$schedule->start_at->format('H:i')} to {$schedule->end_at->format('H:i')}.",
            $schedule
        );

        return redirect()
            ->route('assistant.groups.index')
            ->with('success', 'Schedule added successfully');
    }

    public function edit(Group $group, Schedule $schedule)
    {
        $this->authorize('update', $schedule);

        return view('assistant.groups.schedules.edit', compact('group', 'schedule'));
    }

    public function update(ScheduleRequest $request, Group $group, Schedule $schedule)
    {
        $this->authorize('update', $schedule);

        $schedule->update([
            'day'      => $request->day,
            'start_at' => $request->start_at,
            'end_at'   => $request->end_at,
        ]);

        $students = $group->studentUsers()->filter();

        $this->notificationService->send(
            $students,
            NotificationTypeEnum::schedule,
            'Schedule Updated',
            "The schedule for {$group->name} has been updated: {$schedule->day} from {$schedule->start_at->format('H:i')} to {$schedule->end_at->format('H:i')}.",
            $schedule
        );

        return redirect()
            ->route('assistant.groups.schedules.index', $group)
            ->with('success', 'Schedule updated successfully');
    }

    public function destroy(Group $group, Schedule $schedule)
    {
        $this->authorize('delete', $schedule);

        $students = $group->studentUsers()->filter();

        $this->notificationService->send(
            $students,
            NotificationTypeEnum::schedule,
            'Schedule Removed',
            "A session on {$schedule->day} has been removed from {$group->name}.",
            $schedule
        );

        $schedule->delete();

        return back()->with('success', 'Schedule deleted successfully');
    }

    public function allSchedules()
    {
        $teacherId = $this->getTeacherId();

        $weekOrder = [
            'Saturday',
            'Sunday',
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday'
        ];

        $schedules = Schedule::whereHas('group', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->get()
            ->sortBy(fn($s) => array_search($s->day, $weekOrder));

        $activeGroups = Schedule::whereHas('group', fn($q) => $q->where('teacher_id', $teacherId))
            ->distinct('group_id')
            ->count('group_id');

        $differentDays = Schedule::whereHas('group', fn($q) => $q->where('teacher_id', $teacherId))
            ->distinct('day')
            ->count('day');

        return view('assistant.groups.schedules.all', compact(
            'schedules',
            'activeGroups',
            'differentDays'
        ));
    }

    public function todaysSchedules()
    {
        $teacherId = $this->getTeacherId();

        $today = Carbon::now()->format('l');

        $groups = Group::with([
                'schedules' => function ($q) use ($today) {
                    $q->where('day', $today);
                }
            ])
            ->where('teacher_id', $teacherId)
            ->get()
            ->filter(fn($g) => $g->schedules->isNotEmpty());

        return view('assistant.groups.schedules.today', compact('groups', 'today'));
    }
}
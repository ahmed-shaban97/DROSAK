<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Group;
use App\Enums\AttendanceStatusEnum;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use App\Services\NotificationService;
use App\Enums\NotificationTypeEnum;
use App\Traits\HasTeacherContext;

class AttendanceController extends Controller
{
    use HasTeacherContext;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    // Show attendance form
    public function create(Group $group)
    {
        $this->authorize('view', $group);

        $date = now()->toDateString();

        $group->load('students.user');

        $attendances = Attendance::where('group_id', $group->id)
            ->where('date', $date)
            ->pluck('status', 'student_id');

        return view('assistant.groups.attendance.create', compact(
            'group',
            'attendances',
            'date'
        ));
    }

    // Store or update attendance
    public function store(StoreAttendanceRequest $request, Group $group)
    {
        $this->authorize('view', $group);

        $teacherId = $this->getTeacherId();
        $date = now()->toDateString();

        foreach ($request->attendances as $student_id => $status) {

            $attendance = Attendance::updateOrCreate(
                [
                    'student_id' => $student_id,
                    'group_id'   => $group->id,
                    'date'       => $date,
                ],
                [
                    'status'      => (int) $status,
                    'recorded_by' => $teacherId,
                ]
            );

            $attendance->load([
                'student.user',
                'student.parent.user',
            ]);

            $statusText = $status == AttendanceStatusEnum::present->value
                ? 'present'
                : 'absent';

            // Send notification to student
            $studentUser = $attendance->student?->user;

            if ($studentUser) {
                $this->notificationService->send(
                    $studentUser,
                    NotificationTypeEnum::attendance,
                    'Attendance Recorded',
                    "Your attendance for {$group->name} on {$date} has been marked as {$statusText}.",
                    $attendance
                );
            }

            // Send notification to parent
            $parentUser = $attendance->student?->parent?->user;

            if ($parentUser) {
                $this->notificationService->send(
                    $parentUser,
                    NotificationTypeEnum::attendance,
                    'Student Attendance Recorded',
                    "{$attendance->student->user->name} has been marked as {$statusText} in {$group->name} on {$date}.",
                    $attendance
                );
            }
        }

        return redirect()
            ->route('assistant.groups.index')
            ->with('success', 'Attendance saved successfully.');
    }

    // Edit attendance
    public function edit(Group $group, Attendance $attendance)
    {
        $this->authorize('view', $group);
        $this->authorize('view', $attendance);

        return view('assistant.groups.attendance.edit', compact('attendance', 'group'));
    }

    // Update attendance
    public function update(UpdateAttendanceRequest $request, Group $group, Attendance $attendance)
    {
        $this->authorize('view', $group);
        $this->authorize('update', $attendance);

        $teacherId = $this->getTeacherId();

        $attendance->update([
            'status'      => (int) $request->status,
            'recorded_by' => $teacherId,
        ]);

        $attendance->load([
            'student.user',
            'student.parent.user',
        ]);

        $statusText = $attendance->status == AttendanceStatusEnum::present->value
            ? 'present'
            : 'absent';

        // Send notification to student
        $studentUser = $attendance->student?->user;

        if ($studentUser) {
            $this->notificationService->send(
                $studentUser,
                NotificationTypeEnum::attendance,
                'Attendance Updated',
                "Your attendance for {$group->name} on {$attendance->date} has been updated to {$statusText}.",
                $attendance
            );
        }

        // Send notification to parent
        $parentUser = $attendance->student?->parent?->user;

        if ($parentUser) {
            $this->notificationService->send(
                $parentUser,
                NotificationTypeEnum::attendance,
                'Student Attendance Updated',
                "{$attendance->student->user->name}'s attendance for {$group->name} on {$attendance->date} has been updated to {$statusText}.",
                $attendance
            );
        }

        return redirect()
            ->route('assistant.students.attendance', $attendance->student->id)
            ->with('success', 'Attendance updated successfully.');
    }
}

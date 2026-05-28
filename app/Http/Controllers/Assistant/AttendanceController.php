<?php
namespace App\Http\Controllers\Assistant;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Group;
use App\Enums\AttendanceStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;
use App\Enums\NotificationTypeEnum;
use App\Traits\HasTeacherContext;

class AttendanceController extends Controller
{
    use HasTeacherContext;
    // Show attendance form
    public function create(Group $group)
    {
        $teacherId = $this->getTeacherId();
        $date = now()->toDateString();
        if ($group->teacher_id !== $teacherId) {
            abort(403);
        }
        // Load students with their user info
        $group->load('students.user');

        // Get attendance statuses for today
        $attendances = Attendance::where('group_id', $group->id)
            ->where('date', $date)
            ->pluck('status', 'student_id'); // already enum values

        return view('assistant.groups.attendance.create', compact('group', 'attendances', 'date'));
    }

    // Store or update attendance
    public function store(Request $request, Group $group)
    {
        $teacherId = $this->getTeacherId();
        $date = now()->toDateString();
        if ($group->teacher_id !== $teacherId) {
            abort(403);
        }
        $notificationService = new NotificationService();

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

            // Send notification to student
            $studentUser = optional($attendance->student)->user;
            if ($studentUser) {
                $statusText = $status == AttendanceStatusEnum::present->value ? 'present' : 'absent';
                $notificationService->send(
                    $studentUser,
                    NotificationTypeEnum::attendance,
                    'Attendance Recorded',
                    "Your attendance for {$group->name} on {$date} has been marked as {$statusText}.",
                    ['attendance_id' => $attendance->id, 'group_id' => $group->id]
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
        $teacherId = $this->getTeacherId();

        if ($attendance->group->teacher_id !== $teacherId) {
            abort(403);
        }

        return view('assistant.groups.attendance.edit', compact('attendance', 'group'));
    }

    // Update attendance
    public function update(Request $request, Group $group, Attendance $attendance)
    {
        $teacherId = $this->getTeacherId();

        if ($attendance->group->teacher_id !== $teacherId) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:0,1'
        ]);

        $attendance->update([
            'status'      => (int)$request->status,
            'recorded_by' => $teacherId,
        ]);

        // Send notification to student
        $studentUser = optional($attendance->student)->user;
        if ($studentUser) {
            $statusText = $attendance->status == AttendanceStatusEnum::present->value ? 'present' : 'absent';
            $notificationService = new NotificationService();
            $notificationService->send(
                $studentUser,
                NotificationTypeEnum::attendance,
                'Attendance Updated',
                "Your attendance for {$group->name} on {$attendance->date} has been updated to {$statusText}.",
                ['attendance_id' => $attendance->id, 'group_id' => $group->id]
            );
        }

        return redirect()
            ->route('assistant.students.attendance', $attendance->student->id)
            ->with('success', 'Attendance updated successfully.');
    }
}

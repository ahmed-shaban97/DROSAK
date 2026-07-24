<?php

namespace App\Http\Controllers\Student;

use App\Models\Grade;
use App\Models\Content;
use App\Models\Student;
use App\Models\Attendance;
use App\Enums\ContentTypeEnum;
use App\Enums\AttendanceStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // ================================================
        // 1) Figure out WHO we are looking at.
        //    - If the logged in user IS a student  -> himself only.
        //    - If the logged in user IS a parent    -> one of his children
        //      (selectable via ?student_id=.. when he has more than one).
        // ================================================
        $students        = collect();
        $isParent        = false;
        $selectedStudent = null;

        if ($user->student) {
            $selectedStudent = $user->student;
            $students        = collect([$selectedStudent]);
        } elseif ($user->parent) {
            $isParent = true;
            $students = $user->parent->students()->with('user')->get();

            if ($students->isNotEmpty()) {
                $selectedStudentId = $request->input('student_id', $students->first()->id);
                $selectedStudent   = $students->firstWhere('id', $selectedStudentId);
                if (!$selectedStudent) {
                    abort(403);
                }
                session(['selected_student_id' => $selectedStudent->id]);

            }
        } else {
            abort(403);
        }

        // No student to show (parent with no linked children yet)
        if (!$selectedStudent) {
            return view('student.dashboard', $this->emptyData($students, $isParent));
        }

        // ================================================
        // 2) Compute the stats — same logic for both roles.
        // ================================================
        $groupIds = $selectedStudent->groups()->pluck('groups.id');

        if ($groupIds->isEmpty()) {
            return view('student.dashboard', array_merge(
                $this->emptyData($students, $isParent),
                [
                    'student'         => $selectedStudent,
                    'selectedStudent' => $selectedStudent,
                ]
            ));
        }

        // ===== GROUPS =====
        $groupsCount = $groupIds->count();

        // ===== ATTENDANCE =====
        $presentCount = Attendance::where('student_id', $selectedStudent->id)
            ->whereIn('group_id', $groupIds)
            ->where('status', AttendanceStatusEnum::present->value)
            ->count();

        $absentCount = Attendance::where('student_id', $selectedStudent->id)
            ->whereIn('group_id', $groupIds)
            ->where('status', AttendanceStatusEnum::absent->value)
            ->count();

        $totalDays         = $presentCount + $absentCount;
        $attendancePercent = $totalDays > 0
            ? min(100, round(($presentCount / $totalDays) * 100))
            : 0;

        // ===== AVERAGE SCORE =====
        $averageScore = Grade::where('student_id', $selectedStudent->id)
            ->whereIn('group_id', $groupIds)
            ->avg('score');
        $averageScore = $averageScore ? round($averageScore, 1) : 0;

        // ===== RECENT GRADES =====
        $recentGrades = Grade::where('student_id', $selectedStudent->id)
            ->whereIn('group_id', $groupIds)
            ->with('content:id,title')
            ->latest()
            ->take(5)
            ->get();

        // ===== RECENT LESSONS & ASSIGNMENTS =====
        $recentContents = Content::whereIn('group_id', $groupIds)
            ->latest()
            ->take(5)
            ->get();

        // ===== ASSIGNMENTS =====
        $assignmentsCount = Content::whereIn('group_id', $groupIds)
            ->where('type', ContentTypeEnum::Assignment->value)
            ->count();

        $completedAssignments = AssignmentSubmission::where('student_id', $selectedStudent->id)
            ->whereHas('content', function ($query) use ($groupIds) {
                $query->whereIn('group_id', $groupIds)
                    ->where('type', ContentTypeEnum::Assignment->value);
            })->distinct('content_id')
            ->count('content_id');

        $completionPercent = $assignmentsCount > 0
            ? min(100, round(($completedAssignments / $assignmentsCount) * 100))
            : 0;

        // ===== OVERALL EVALUATION =====
        $overallEvaluation = min(
            100,
            round(($completionPercent * 0.6) + ($attendancePercent * 0.4))
        );

        if ($overallEvaluation >= 85) {
            $evaluationLabel = 'Excellent';
            $evaluationColor = 'success';
        } elseif ($overallEvaluation >= 70) {
            $evaluationLabel = 'Very Good';
            $evaluationColor = 'primary';
        } elseif ($overallEvaluation >= 50) {
            $evaluationLabel = 'Good';
            $evaluationColor = 'warning';
        } else {
            $evaluationLabel = 'Needs Improvement';
            $evaluationColor = 'danger';
        }

        return view('student.dashboard', [
            'students'              => $students,
            'isParent'              => $isParent,
            'student'               => $selectedStudent,
            'selectedStudent'       => $selectedStudent,
            'groupsCount'           => $groupsCount,
            'presentCount'          => $presentCount,
            'absentCount'           => $absentCount,
            'attendancePercent'     => $attendancePercent,
            'averageScore'          => $averageScore,
            'recentGrades'          => $recentGrades,
            'recentContents'        => $recentContents,
            'assignmentsCount'      => $assignmentsCount,
            'completedAssignments'  => $completedAssignments,
            'completionPercent'     => $completionPercent,
            'overallEvaluation'     => $overallEvaluation,
            'evaluationLabel'       => $evaluationLabel,
            'evaluationColor'       => $evaluationColor,
        ]);
    }

    /**
     * Default zeroed-out payload used when there is nothing to show yet
     * (no linked children for a parent, for example).
     */
    private function emptyData($students, bool $isParent): array
    {
        return [
            'students'              => $students,
            'isParent'              => $isParent,
            'student'               => null,
            'selectedStudent'       => null,
            'groupsCount'           => 0,
            'presentCount'          => 0,
            'absentCount'           => 0,
            'attendancePercent'     => 0,
            'averageScore'          => 0,
            'recentGrades'          => collect([]),
            'recentContents'        => collect([]),
            'assignmentsCount'      => 0,
            'completedAssignments'  => 0,
            'completionPercent'     => 0,
            'overallEvaluation'     => 0,
            'evaluationLabel'       => 'No Data',
            'evaluationColor'       => 'secondary',
        ];
    }
}
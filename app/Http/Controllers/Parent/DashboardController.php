<?php

namespace App\Http\Controllers\Parent;

use App\Models\Grade;
use App\Models\Content;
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
        $parent   = Auth::user()->parent;
        $students = $parent->students()->with('user')->get();

        if ($students->isEmpty()) {
            return view('parent.dashboard', [
                'students'          => $students,
                'selectedStudent'   => null,
                'groupsCount'       => 0,
                'presentCount'      => 0,
                'absentCount'       => 0,
                'attendancePercent' => 0,
                'averageScore'      => 0,
                'recentGrades'      => collect([]),
                'subscriptions'     => collect([]),
                'overallEvaluation' => 0,
                'evaluationLabel'   => 'No Students',
                'evaluationColor'   => 'secondary',
            ]);
        }

        $selectedStudentId = $request->input('student_id', $students->first()->id);
        $selectedStudent   = $students->firstWhere('id', $selectedStudentId);

        if (!$selectedStudent) {
            abort(403);
        }

        $groupIds = $selectedStudent->groups()->pluck('groups.id');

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

        // ===== SUBSCRIPTIONS =====
        $subscriptions = $selectedStudent->subscriptions()
            ->with('group')
            ->latest('end_date')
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

        return view('parent.dashboard', compact(
            'students',
            'selectedStudent',
            'groupsCount',
            'presentCount',
            'absentCount',
            'attendancePercent',
            'averageScore',
            'recentGrades',
            'subscriptions',
            'overallEvaluation',
            'evaluationLabel',
            'evaluationColor',
        ));
    }
}
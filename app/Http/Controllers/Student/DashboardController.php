<?php

namespace App\Http\Controllers\Student;

use App\Models\Grade;
use App\Models\Content;
use App\Models\Attendance;
use App\Enums\ContentTypeEnum;
use App\Enums\AttendanceStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $groupIds = $student->groups()->pluck('groups.id');

        if ($groupIds->isEmpty()) {
            return view('student.dashboard', [
                'student'             => $student,
                'groupsCount'         => 0,
                'assignmentsCount'    => 0,
                'completedAssignments' => 0,
                'completionPercent'   => 0,
                'averageScore'        => 0,
                'presentCount'        => 0,
                'absentCount'         => 0,
                'attendancePercent'   => 0,
                'overallEvaluation'   => 0,
                'evaluationLabel'     => 'Not Enrolled',
                'evaluationColor'     => 'secondary',
                'recentContents'      => collect([]),
                'recentGrades'        => collect([]),
            ]);
        }

        // ===== BASIC COUNTS =====
        $groupsCount = $groupIds->count();

        $assignmentsCount = Content::whereIn('group_id', $groupIds)
            ->where('type', ContentTypeEnum::Assignment->value)
            ->count();

        // ===== COMPLETED ASSIGNMENTS =====
        $completedAssignments = AssignmentSubmission::where('student_id', $student->id)
            ->whereHas('content', function ($query) use ($groupIds) {
                $query->whereIn('group_id', $groupIds)
                    ->where('type', ContentTypeEnum::Assignment->value);
            })->distinct('content_id')
            ->count('content_id');

        $completionPercent = $assignmentsCount > 0
            ? min(100, round(($completedAssignments / $assignmentsCount) * 100))
            : 0;

        // ===== ATTENDANCE =====
        $presentCount = Attendance::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->where('status', AttendanceStatusEnum::present->value)
            ->count();

        $absentCount = Attendance::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->where('status', AttendanceStatusEnum::absent->value)
            ->count();

        $totalDays = $presentCount + $absentCount;
        $attendancePercent = $totalDays > 0
            ? min(100, round(($presentCount / $totalDays) * 100))
            : 0;

        // ===== AVERAGE SCORE =====
        $averageScore = Grade::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds)
            ->avg('score');
        $averageScore = $averageScore ? round($averageScore, 1) : 0;

        // ===== RECENT CONTENT =====
        $recentContents = Content::whereIn('group_id', $groupIds)
            ->latest()
            ->take(5)
            ->get();

        // ===== RECENT GRADES =====
        $recentGrades = Grade::where('student_id', $student->id)
            ->whereIn('group_id', $groupIds) 
            ->with('content:id,title')
            ->latest()
            ->take(5)
            ->get();

        // ===== OVERALL EVALUATION =====
        $overallEvaluation = min(
            100,
            round(($completionPercent * 0.6) + ($attendancePercent * 0.4))
        );

        // Label & Color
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

        return view('student.dashboard', compact(
            'student',
            'groupsCount',
            'assignmentsCount',
            'completedAssignments',
            'completionPercent',
            'averageScore',
            'presentCount',
            'absentCount',
            'attendancePercent',
            'overallEvaluation',
            'evaluationLabel',
            'evaluationColor',
            'recentContents',
            'recentGrades'
        ));
    }
}

<?php

namespace App\Http\Controllers\Assistant;

use App\Models\Grade;
use App\Models\Content;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Enums\AttendanceStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
public function index()
{
    $assistant = Auth::user()->assistant;
    $teacher = $assistant->teacher;

    $groupIds = $teacher->groups()->pluck('id');

    // ===== BASIC COUNTS =====
    $groupsCount = $groupIds->count();
    $studentsCount = Student::whereHas('groups', function($q) use ($teacher) {
        $q->where('teacher_id', $teacher->id);
    })
    ->distinct('id')
    ->count();

    $contentsCount = Content::whereIn('group_id', $groupIds)->count();

    // ===== ATTENDANCE TODAY =====
    $presentToday = Attendance::where('date', now()->toDateString())
        ->whereIn('group_id', $groupIds)
        ->where('status', AttendanceStatusEnum::present->value)
        ->count();

    $absentToday = Attendance::where('date', now()->toDateString())
        ->whereIn('group_id', $groupIds)
        ->where('status', AttendanceStatusEnum::absent->value)
        ->count();

    // ===== CONTENT BREAKDOWN =====
    $contentStats = Content::whereIn('group_id', $groupIds)
        ->selectRaw('type, COUNT(*) as total')
        ->groupBy('type')
        ->pluck('total', 'type');

    // ===== RECENT SUBMISSIONS =====
    $recentSubmissions = AssignmentSubmission::whereHas('content', function ($q) use ($groupIds) {
            $q->whereIn('group_id', $groupIds);
        })
        ->with([
            'student.user:id,name',
            'content:id,title'
        ])
        ->latest()
        ->take(5)
        ->get();

    // ===== RECENT GRADES =====
    $recentGrades = Grade::whereIn('group_id', $groupIds)
        ->with([
            'student.user:id,name',
            'content:id,title'     // ← eager loading محسن
        ])
        ->latest()
        ->take(5)
        ->get();

    // ===== RECENT PAYMENTS  =====
    $recentPayments = Payment::whereIn('group_id', $groupIds)
        ->with([
            'student.user:id,name',
            'subscription:id,price',
        ])
        ->latest()
        ->take(5)
        ->get();

    return view('assistant.dashboard', compact(
        'groupsCount',
        'studentsCount',
        'contentsCount',
        'presentToday',
        'absentToday',
        'contentStats',
        'recentSubmissions',
        'recentGrades',
        'recentPayments'
    ));
}

}

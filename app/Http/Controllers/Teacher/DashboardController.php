<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Grade;
use App\Models\Content;
use App\Models\Payment;
use Illuminate\View\View;
use App\Models\Attendance;
use App\Models\Subscription;
use App\Enums\AttendanceStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'You are not authorized to access teacher dashboard.');
        }

        $groupIds = $teacher->groups()->pluck('id');

        // Basic counts
        $groupsCount     = $groupIds->count();
        $studentsCount   = $teacher->groups()->withCount('students')->get()->sum('students_count');
        $assistantsCount = $teacher->assistants()->count();

        // Today's attendance (across all teacher's groups)
        $presentToday = Attendance::where('date', now()->toDateString())
            ->whereIn('group_id', $groupIds)
            ->where('status', AttendanceStatusEnum::present->value)
            ->count();

        $absentToday = Attendance::where('date', now()->toDateString())
            ->whereIn('group_id', $groupIds)
            ->where('status', AttendanceStatusEnum::absent->value)
            ->count();

        // Content stats by type
        $contentStats = Content::whereIn('group_id', $groupIds)
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        // Recent records (limited)
        $recentGrades = Grade::whereIn('group_id', $groupIds)
            ->with([
                'student.user:id,name',
                'content:id,title',
                'recordedBy.user:id,name',
            ])
            ->latest()
            ->take(6)
            ->get();

        $recentSubmissions = AssignmentSubmission::whereHas('content', fn($q) => $q->whereIn('group_id', $groupIds))
            ->with([
                'student.user:id,name',
                'content:id,title',
            ])
            ->latest()
            ->take(6)
            ->get();

        $recentPayments = Payment::whereIn('group_id', $groupIds)
            ->with([
                'student.user:id,name',
                'subscription:id,price',
            ])
            ->latest()
            ->take(6)
            ->get();

        // Revenue This Month (paid payments only)
        $revenueThisMonth = Payment::whereIn('group_id', $groupIds)
            ->where('status', 1)           // Only paid
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        // Total Revenue (all time paid)
        $totalRevenue = Payment::whereIn('group_id', $groupIds)
            ->where('status', 1)
            ->sum('amount');

        // Active Subscriptions
        $activeSubscriptions = Subscription::whereIn('group_id', $groupIds)
            ->where('status', 1)           // Only active
            ->count();
        return view('teacher.dashboard', compact(
            'groupsCount',
            'studentsCount',
            'assistantsCount',
            'presentToday',
            'absentToday',
            'contentStats',
            'recentGrades',
            'recentSubmissions',
            'recentPayments',
            'revenueThisMonth',
            'totalRevenue',
            'activeSubscriptions',
        ));
    }
}

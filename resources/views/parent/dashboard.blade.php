@extends('front.layouts.master')

@section('title', 'Parent Dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/assistantDashboard.css?v=' . time()) }}">
@endsection

@section('content')

    @if($students->isEmpty())

        <div class="pagetitle mb-5">
            <h1 class="fw-bold">Welcome</h1>
            <p class="text-muted fs-5">No students linked to your account yet</p>
        </div>

    @else

        @php
            $activeSubscriptions = $subscriptions->filter(function ($sub) {
                $daysLeft = now()->diffInDays($sub->end_date, false);
                return $daysLeft > 0 && $sub->status->value == 1;
            })->count();
        @endphp

        <!-- Page Title -->
        <div class="pagetitle mb-5">
            <h1 class="fw-bold">Welcome</h1>
            <p class="text-muted fs-5">Here’s a quick overview of {{ $selectedStudent->user->name ?? 'your child' }}'s progress</p>
        </div>

        {{-- Student Switcher --}}
        @if($students->count() > 1)
            <div class="d-flex flex-wrap gap-2 mb-4">
                @foreach($students as $student)
                    <a href="{{ route('parent.dashboard', ['student_id' => $student->id]) }}"
                       class="btn btn-sm {{ $selectedStudent && $selectedStudent->id == $student->id ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ $student->user->name }}
                    </a>
                @endforeach
            </div>
        @endif

        <section class="section dashboard">
            <div class="row g-4">

                <!-- My Groups -->
                <div class="col-md-3">
                    <div class="card stat-card shadow border-0 h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-3">My Groups</h6>
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-primary text-white">
                                    <i class="bi bi-collection"></i>
                                </div>
                                <div class="ms-4">
                                    <h3 class="fw-bold mb-0">{{ $groupsCount }}</h3>
                                    <small class="text-muted">Enrolled Groups</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overall Evaluation -->
                <div class="col-md-3">
                    <div class="card stat-card shadow border-0 h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-3">Overall Evaluation</h6>

                            <div class="d-flex align-items-center mb-2">
                                <div class="icon-box bg-{{ $evaluationColor }} text-white">
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <div class="ms-4">
                                    <h3 class="fw-bold mb-0">{{ $overallEvaluation }}%</h3>
                                    <small class="text-muted">{{ $evaluationLabel }}</small>
                                </div>
                            </div>

                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-{{ $evaluationColor }}" style="width: {{ $overallEvaluation }}%">
                                </div>
                            </div>

                            <small class="text-muted d-block mt-2">
                                Based on attendance & assignment completion
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Active Subscriptions -->
                <div class="col-md-3">
                    <div class="card stat-card shadow border-0 h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-3">Active Subscriptions</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-success text-white">
                                    <i class="bi bi-check2-square"></i>
                                </div>
                                <div class="ms-4">
                                    <h3 class="fw-bold mb-0">{{ $activeSubscriptions }} / {{ $subscriptions->count() }}</h3>
                                    <small class="text-muted">Active Groups Subscriptions</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Average Score -->
                <div class="col-md-3">
                    <div class="card stat-card shadow border-0 h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-3">Average Score</h6>
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-info text-white">
                                    <i class="bi bi-award"></i>
                                </div>
                                <div class="ms-4">
                                    <h3 class="fw-bold mb-0">{{ $averageScore }}</h3>
                                    <small class="text-muted">Overall Performance</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Progress -->
                <div class="col-12">
                    <div class="card shadow border-0 attendance-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-semibold mb-0">
                                    <i class="bi bi-bar-chart-line me-2 text-primary"></i>
                                    Attendance Progress
                                </h5>
                                <span class="fw-bold text-primary">
                                    {{ $attendancePercent }}%
                                </span>
                            </div>

                            <div class="progress" style="height: 14px;">
                                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                                    style="width: {{ $attendancePercent }}%">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-3 small text-muted">
                                <span>Present: {{ $presentCount }}</span>
                                <span>Absent: {{ $absentCount }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subscriptions -->
                <div class="col-lg-6">
                    <div class="card shadow border-0 h-100">
                        <div class="card-header bg-gradient-primary text-white border-0 py-3 px-4">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-journal-text me-2"></i>
                                Subscriptions
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            @forelse($subscriptions as $subscription)
                                @php
                                    $daysLeft = now()->diffInDays($subscription->end_date, false);
                                    $isActive = $daysLeft > 0 && $subscription->status->value == 1;
                                @endphp

                                <div
                                    class="d-flex justify-content-between align-items-center p-3 mb-3 rounded-3 bg-light shadow-sm">
                                    <div>
                                        <strong class="d-block">{{ $subscription->group->name ?? 'N/A' }}</strong>
                                        <small class="text-muted">
                                            {{ $isActive ? 'Until ' . $subscription->end_date->format('d M, Y') : 'Expired' }}
                                        </small>
                                    </div>
                                    <span class="badge bg-{{ $isActive ? ($daysLeft > 7 ? 'success' : 'warning') : 'danger' }} px-3 py-2">
                                        {{ $isActive ? floor($daysLeft) . ' days left' : 'Expired' }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5">
                                    No subscriptions yet
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Recent Grades -->
                <div class="col-lg-6">
                    <div class="card shadow border-0 h-100">
                        <div class="card-header bg-success text-white border-0 py-3 px-4">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-award me-2"></i>
                                Recent Grades
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            @forelse($recentGrades as $grade)
                                @php
                                    $score = $grade->score;
                                    $color =
                                        $score >= 7
                                            ? 'success'
                                            : ($score >= 5
                                                ? 'primary'
                                                : ($score >= 3
                                                    ? 'warning'
                                                    : 'danger'));
                                @endphp

                                <div
                                    class="d-flex justify-content-between align-items-center p-3 mb-3 rounded-3 bg-light shadow-sm">
                                    <div>
                                        <strong class="d-block">{{ $grade->content?->title ?? 'Exam' }}</strong>
                                        <small class="text-muted">Latest result</small>
                                    </div>
                                    <span class="badge bg-{{ $color }} fs-6 px-3 py-2">
                                        {{ $score }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5">
                                    No grades yet
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </section>

    @endif

@endsection

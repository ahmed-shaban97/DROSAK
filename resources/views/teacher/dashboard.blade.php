@extends('front.layouts.master')

@section('title', 'Teacher Dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/assistantDashboard.css?v=' . time()) }}">
@endsection


@section('content')
    <!-- Page Title -->
    <div class="pagetitle mb-5">
        <h1 class="fw-bold">Welcome back</h1>
        <p class="text-muted fs-5 mb-2">Here's what's happening with your groups today</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row g-4 flex-column-reverse flex-lg-row">

            <!-- Main Content - Left Side -->
            <div class="col-lg-8">

                <!-- Stat Cards - Two Rows Layout -->
                <div class="row g-4 mb-5 stat-cards-row">

                    <!-- Row 1: Core Stats -->
                    <div class="col-12">
                        <div class="row g-4">
                            <div class="col-6 col-md-4 col-lg-4">
                                <div class="card stat-card shadow border-0 h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-3">Groups</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-primary text-white">
                                                <i class="bi bi-collection-play"></i>
                                            </div>
                                            <div class="ms-4">
                                                <h3 class="fw-bold mb-0">{{ $groupsCount }}</h3>
                                                <small class="text-muted">Total</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4">
                                <div class="card stat-card shadow border-0 h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-3">Students</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-success text-white">
                                                <i class="bi bi-people-fill"></i>
                                            </div>
                                            <div class="ms-4">
                                                <h3 class="fw-bold mb-0">{{ $studentsCount }}</h3>
                                                <small class="text-muted">Total</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4">
                                <div class="card stat-card shadow border-0 h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-3">Assistants</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-info text-white">
                                                <i class="bi bi-person-badge-fill"></i>
                                            </div>
                                            <div class="ms-4">
                                                <h3 class="fw-bold mb-0">{{ $assistantsCount }}</h3>
                                                <small class="text-muted">Total</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Row 3: Financial Overview -->
                    <div class="col-12 mt-3">
                        <div class="row g-4">
                            <div class="col-6 col-md-4 col-lg-4">
                                <div class="card stat-card shadow border-0 h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-3">Revenue This Month</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-success text-white">
                                                <i class="bi bi-graph-up-arrow"></i>
                                            </div>
                                            <div class="ms-4">
                                                <h3 class="fw-bold mb-0">{{ number_format($revenueThisMonth ?? 0, 2) }}</h3>
                                                <small class="text-muted">EGP</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4">
                                <div class="card stat-card shadow border-0 h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-3">Total Revenue</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-primary text-white">
                                                <i class="bi bi-wallet2"></i>
                                            </div>
                                            <div class="ms-4">
                                                <h3 class="fw-bold mb-0">{{ number_format($totalRevenue ?? 0, 2) }}</h3>
                                                <small class="text-muted">EGP</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4">
                                <div class="card stat-card shadow border-0 h-100">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-3">Active Subscriptions</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-box bg-info text-white">
                                                <i class="bi bi-check-circle-fill"></i>
                                            </div>
                                            <div class="ms-4">
                                                <h3 class="fw-bold mb-0">{{ $activeSubscriptions ?? 0 }}</h3>
                                                <small class="text-muted">Active</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Recent Activity Card -->
                <div class="card shadow border-0 overflow-hidden recent-activity-card">
                    <div
                        class="card-header bg-gradient-primary text-white border-0 py-4 px-4 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0 fw-semibold fs-5">Recent Activity</h5>
                        <small class="opacity-75">Last 7 days</small>
                    </div>
                    <div class="card-body p-4">
                        <ul class="nav nav-tabs nav-fill border-bottom-0 mb-4 custom-tabs">
                            <li class="nav-item">
                                <a class="nav-link active fw-medium py-3" data-bs-toggle="tab" href="#grades">
                                    <i class="bi bi-check-circle-fill me-2"></i> Grades
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-medium py-3" data-bs-toggle="tab" href="#submissions">
                                    <i class="bi bi-file-earmark-arrow-up me-2"></i> Submissions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-medium py-3" data-bs-toggle="tab" href="#payments">
                                    <i class="bi bi-currency-dollar me-2"></i> Payments
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Grades -->
                            <div class="tab-pane fade show active" id="grades">
                                <div class="timeline-container">
                                    @forelse($recentGrades as $grade)
                                        <div class="timeline-item">
                                            <div class="timeline-dot bg-success"></div>
                                            <div class="timeline-content ps-4">
                                                <div class="d-flex justify-content-between align-items-baseline mb-1">
                                                    <strong
                                                        class="text-dark">{{ $grade->student->user->name ?? 'Student' }}</strong>
                                                    <small
                                                        class="text-muted">{{ $grade->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-0 text-muted-emphasis">
                                                    Grade recorded
                                                    @if ($grade->content)
                                                        for <strong>{{ $grade->content->title }}</strong>
                                                    @endif
                                                    @if ($grade->recordedBy)
                                                        by
                                                        <strong>{{ $grade->recorded_by == auth()->id() ? 'You' : $grade->recordedBy->name }}</strong>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-muted">
                                            <i class="bi bi-journal-check fs-1 opacity-50 d-block mb-3"></i>
                                            No recent grades yet
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Submissions -->
                            <div class="tab-pane fade" id="submissions">
                                <div class="timeline-container">
                                    @forelse($recentSubmissions as $submission)
                                        <div class="timeline-item">
                                            <div class="timeline-dot bg-primary"></div>
                                            <div class="timeline-content ps-4">
                                                <div class="d-flex justify-content-between align-items-baseline mb-1">
                                                    <strong
                                                        class="text-dark">{{ $submission->student->user->name ?? 'Student' }}</strong>
                                                    <small
                                                        class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-0 text-muted-emphasis">
                                                    Submitted
                                                    <strong>{{ $submission->content->title ?? 'Assignment' }}</strong>
                                                </p>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-muted">
                                            <i class="bi bi-file-earmark-arrow-up fs-1 opacity-50 d-block mb-3"></i>
                                            No recent submissions yet
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Payments -->
                            <div class="tab-pane fade" id="payments">
                                <div class="timeline-container">
                                    @forelse($recentPayments as $payment)
                                        <div class="timeline-item">
                                            <div class="timeline-dot bg-warning"></div>
                                            <div class="timeline-content ps-4">
                                                <div class="d-flex justify-content-between align-items-baseline mb-1">
                                                    <strong
                                                        class="text-dark">{{ $payment->student->user->name ?? 'Student' }}</strong>
                                                    <small
                                                        class="text-muted">{{ $payment->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-0 text-muted-emphasis">
                                                    Paid <strong>{{ number_format($payment->amount, 2) }}</strong>
                                                    @if ($payment->subscription)
                                                        <span class="badge bg-warning-subtle text-warning ms-1">
                                                            Sub #{{ $payment->subscription->id }}
                                                        </span>
                                                    @endif
                                                </p>
                                                <small class="text-muted d-block mt-1">
                                                    Status:
                                                    <span class="badge bg-{{ $payment->status->color() ?? 'secondary' }}">
                                                        {{ $payment->status->label() ?? 'Unknown' }}
                                                    </span>
                                                </small>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-muted">
                                            <i class="bi bi-currency-dollar fs-1 opacity-50 d-block mb-3"></i>
                                            No recent payments
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Charts - Right Side -->
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">

                    <div class="card shadow border-0 overflow-hidden chart-card">
                        <div class="card-body">
                            <h5 class="card-title mb-4 fw-semibold">Attendance Today</h5>
                            <div class="position-relative chart-container" style="height: 280px;">
                                <canvas id="attendanceChart"></canvas>
                                <div id="attendanceCenter"
                                    class="position-absolute top-50 start-50 translate-middle text-center">
                                    <div class="fw-bold fs-3 text-dark" id="presentPercent">0%</div>
                                    <small class="text-muted">Present</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow border-0 overflow-hidden chart-card">
                        <div class="card-body">
                            <h5 class="card-title mb-4 fw-semibold">Content Breakdown</h5>
                            <div class="chart-container" style="height: 280px;">
                                <canvas id="contentChart"></canvas>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
@endsection

@section('scripts')
    <script>
        window.attendanceData = {
            present: {{ $presentToday ?? 0 }},
            absent: {{ $absentToday ?? 0 }}
        };

        window.contentStats = [
            {{ $contentStats['Lesson'] ?? 0 }},
            {{ $contentStats['Assignment'] ?? 0 }},
            {{ $contentStats['Exam'] ?? 0 }}
        ];
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/assistantDashboard.js?v=' . time()) }}"></script>
@endsection

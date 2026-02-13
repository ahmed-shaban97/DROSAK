@extends('front.layouts.master')

@section('title', $group->name )

@section('styles')
    <style>
        /* Card style */
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Tabs badges */
        .nav-tabs .nav-link {
            position: relative;
            font-weight: 500;
        }

        .nav-tabs .nav-link .badge {
            margin-left: 8px;
        }

        /* List group hover */
        .list-group-item:hover {
            background-color: #f8f9fa;
            transform: translateX(2px);
            transition: 0.2s;
        }

        /* List item icon */
        .content-icon {
            margin-right: 8px;
        }

        /* Attendance progress */
        .progress {
            height: 12px;
            border-radius: 8px;
            overflow: hidden;
        }

        .progress-bar {
            transition: width 0.5s;
        }

        .attendance-table th,
        .attendance-table td {
            vertical-align: middle;
        }
    </style>
@endsection

@section('content')

    <div class="pagetitle mb-4">
        <h1 class="fw-bold">{{ $group->name }}</h1>
        <p class="text-muted">Teacher: {{ $group->teacher->user->name }}</p>
    </div>

    <section class="section">

        {{-- Contents Card --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Contents</h5>

                {{-- Tabs --}}
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#lessons">
                            Lessons
                            <span class="badge bg-primary">{{ $group->contents->where('type', 'Lesson')->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#assignments">
                            Assignments
                            <span
                                class="badge bg-success">{{ $group->contents->where('type', 'Assignment')->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#exams">
                            Exams
                            <span class="badge bg-danger">{{ $group->contents->where('type', 'Exam')->count() }}</span>
                        </button>
                    </li>
                </ul>

                {{-- Tabs Content --}}
                <div class="tab-content">

                    {{-- Lessons --}}
                    <div class="tab-pane fade show active" id="lessons">
                        <ul class="list-group">
                            @forelse($group->contents->where('type', 'Lesson') as $content)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-book content-icon"></i>{{ $content->title }}</span>
                                    <a href="{{ route('student.groups.contents.show', [$group->id, $content->id]) }}"
                                        class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View Lesson">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">No lessons yet</li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- Assignments --}}
                    <div class="tab-pane fade" id="assignments">
                        <ul class="list-group">
                            @forelse($group->contents->where('type', 'Assignment') as $content)
                                @php
                                    $score = $grades[$content->id] ?? null;
                                @endphp
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-pencil-square content-icon"></i>{{ $content->title }}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($score !== null)
                                            <span class="badge bg-success">{{ $score }}</span>
                                        @else
                                            <span class="badge bg-secondary">--</span>
                                        @endif
                                        <a href="{{ route('student.groups.contents.show', [$group->id, $content->id]) }}"
                                            class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip"
                                            title="View Assignment">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">No assignments yet</li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- Exams --}}
                    <div class="tab-pane fade" id="exams">
                        <ul class="list-group">
                            @forelse($group->contents->where('type', 'Exam') as $content)
                                @php
                                    $score = $grades[$content->id] ?? null;
                                @endphp
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-journal-text content-icon"></i>{{ $content->title }}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($score !== null)
                                            <span class="badge bg-danger">{{ $score }}</span>
                                        @else
                                            <span class="badge bg-secondary">--</span>
                                        @endif
                                        <a href="{{ route('student.groups.contents.show', [$group->id, $content->id]) }}"
                                            class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="View Exam">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">No exams yet</li>
                            @endforelse
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        {{-- Attendance Card --}}
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3 d-flex justify-content-between align-items-center">
                    Attendance
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#attendanceTable">
                        View Attendance
                    </button>
                </h5>

                @php
                    use App\Enums\AttendanceStatusEnum;

                    $total = $group->attendances->count();
                    $present = $group->attendances
                        ->where('status', AttendanceStatusEnum::present->value)
                        ->count();
                    $percent = $total ? round($present / $total * 100) : 0;
                @endphp

                <p>
                    Days Present: <strong>{{ $present }}</strong> / {{ $total }}
                    <span class="badge bg-success">{{ $percent }}%</span>
                </p>
                <div class="progress mb-3">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percent }}%"
                        aria-valuenow="{{ $present }}" aria-valuemin="0" aria-valuemax="{{ $total }}">
                    </div>
                </div>

                {{-- Collapsible attendance table --}}
                <div class="collapse" id="attendanceTable">
                    <div class="table-responsive">
                        <table class="table table-sm attendance-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($group->attendances as $attendance)
                                    <tr>
                                        <td>{{ $attendance->date->format('d M Y') }}</td>
                                        <td>
                                            @if($attendance->status->value === AttendanceStatusEnum::present->value)
                                                <span class="badge bg-success">Present</span>
                                            @else
                                                <span class="badge bg-danger">Absent</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </section>

@endsection

@section('scripts')
    <script>
        // Enable tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
@endsection

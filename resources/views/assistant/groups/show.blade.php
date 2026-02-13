@extends('front.layouts.master')

@section('title', 'Group Details')

@section('content')

    <div class="pagetitle d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1>Group Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('assistant.groups.index') }}">Groups</a></li>
                    <li class="breadcrumb-item active">{{ $group->name }}</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('assistant.groups.schedules.create', $group->id) }}" class="btn btn-success">
                <i class="bi bi-calendar-plus me-1"></i> Add Schedule
            </a>

            <a href="{{ route('assistant.groups.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <section class="section">
        <div class="row">

            {{-- Group Info --}}
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold">
                        <i class="bi bi-info-circle me-1"></i> Group Information
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>Name:</strong> {{ $group->name }}
                            </li>
                            <li class="list-group-item">
                                <strong>Teacher:</strong> {{ $group->teacher->user->name }}
                            </li>
                            <li class="list-group-item">
                                <strong>Students Count:</strong>
                                <span class="badge bg-primary">{{ $group->students->count() }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Students --}}
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-people me-1"></i> Students</span>
                        <span class="badge bg-success">{{ $group->students->count() }}</span>
                    </div>

                    <div class="card-body" style="max-height: 260px; overflow-y: auto;">
                        @forelse($group->students as $student)
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-person-circle me-2 text-primary"></i>
                                {{ $student->user->name ?? 'N/A' }}
                            </div>
                        @empty
                            <div class="text-center text-muted">
                                <i class="bi bi-exclamation-circle fs-4 d-block mb-1"></i>
                                No students in this group yet
                            </div>
                        @endforelse
                    </div>

                    <div class="card-footer text-center">
                        <a href="{{ route('assistant.groups.students.create', $group->id) }}" class="btn btn-success">
                            <i class="bi bi-person-plus me-1"></i> Add Student
                        </a>
                    </div>
                </div>
            </div>

            {{-- Schedules --}}
            <div class="col-lg-12 mt-3">
                <div class="card shadow-sm">
                    <div class="card-header fw-semibold">
                        <i class="bi bi-clock-history me-1"></i> Schedules
                    </div>

                    <div class="card-body">
                        @if($group->schedules->count())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Day</th>
                                            <th>Start</th>
                                            <th>End</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($group->schedules as $schedule)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $schedule->day }}</td>
                                                <td><i class="bi bi-clock me-1"></i>{{ $schedule->start_at }}</td>
                                                <td><i class="bi bi-clock me-1"></i>{{ $schedule->end_at }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted">
                                <i class="bi bi-calendar-x fs-4 d-block mb-1"></i>
                                No schedules added yet
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection

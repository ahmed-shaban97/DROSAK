@extends('front.layouts.master')

@section('title', 'Schedules - ' . $group->name)

@section('content')

    <!-- Page Title + Actions -->
    <div class="pagetitle d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Schedules</h1>
            <h6 class="text-muted mb-0">Group: {{ $group->name }}</h6>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('assistant.groups.index') }}">Groups</a></li>
                    <li class="breadcrumb-item active">{{ $group->name }}</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('assistant.groups.schedules.create', $group->id) }}" class="btn btn-success">
                <i class="bi bi-calendar-plus me-1"></i> Add New Schedule
            </a>
            <a href="{{ route('assistant.groups.show', $group->id) }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i> Back to Group
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <section class="section">
        <div class="row">
            <div class="col-12">

                <div class="card shadow-sm border-0">
                    <div
                        class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-event me-2"></i>
                            All Schedules for {{ $group->name }}
                        </h5>
                        <span class="badge bg-light text-primary">
                            {{ $schedules->count() }} Schedule{{ $schedules->count() != 1 ? 's' : '' }}
                        </span>
                    </div>

                    <div class="card-body p-0">
                        @if ($schedules->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 6%;">#</th>
                                            <th style="width: 20%;">Day</th>
                                            <th style="width: 20%;">Start Time</th>
                                            <th style="width: 20%;">End Time</th>
                                            <th class="text-center" style="width: 34%;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($schedules->sortBy('start_at') as $schedule)
                                            <tr>
                                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                                <td class="fw-bold">{{ $schedule->day }}</td>
                                                <td>
                                                    {{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') : 'N/A' }}
                                                </td>
                                                <td>
                                                    {{ $schedule->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') : 'N/A' }}
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="{{ route('assistant.groups.schedules.edit', [$group->id, $schedule->id]) }}"
                                                            class="btn btn-warning" title="Edit Schedule">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        <form method="POST"
                                                            action="{{ route('assistant.groups.schedules.destroy', [$group->id, $schedule->id]) }}"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Are you sure you want to delete this schedule?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger"
                                                                title="Delete Schedule">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x display-4 d-block mb-4 opacity-50"></i>
                                <h5 class="mb-3">No Schedules Yet</h5>
                                <p class="mb-4">This group has no scheduled classes at the moment.</p>
                                <a href="{{ route('assistant.groups.schedules.create', $group->id) }}"
                                    class="btn btn-success btn-lg">
                                    <i class="bi bi-calendar-plus me-2"></i> Add First Schedule
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

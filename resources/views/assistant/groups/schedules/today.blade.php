@extends('front.layouts.master')

@section('title', "Today's Schedules")

@section('content')

    <div class="pagetitle d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Today's Schedules</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Schedules</li>
                </ol>
            </nav>
        </div>
        <div class="text-end">
            <small class="text-muted d-block">Today</small>
            <h5 class="mb-0">{{ now()->format('D, d M Y') }}</h5>
        </div>
    </div>

    <section class="section">
        <div class="row g-4">

            @forelse($groups->sortBy(function($group) {
                return $group->schedules->min('start_at');
            }) as $group)
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-people-fill me-2"></i>
                                    {{ $group->name }}
                                </h5>
                                <small>{{ $group->students->count() }} Student{{ $group->students->count() != 1 ? 's' : '' }}</small>
                            </div>
                            <a href="{{ route('assistant.groups.attendance.create', $group->id) }}"
                               class="btn btn-light btn-sm">
                                <i class="bi bi-check-circle-fill me-1"></i> Take Attendance
                            </a>
                        </div>

                        <div class="card-body p-0">
                            @if($group->schedules->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 8%;">#</th>
                                                <th style="width: 25%;">Day / Time</th>
                                                <th>Start</th>
                                                <th>End</th>
                                                <th style="width: 15%;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $todaySchedules = $group->schedules->sortBy('start_at');
                                            @endphp
                                            @foreach($todaySchedules as $schedule)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>
                                                        <strong>{{ $schedule->day }}</strong>
                                                    </td>
                                                    <td>
                                                        {{ $schedule->start_at ? \Carbon\Carbon::parse($schedule->start_at)->format('h:i A') : 'N/A' }}
                                                    </td>
                                                    <td>
                                                        {{ $schedule->end_at ? \Carbon\Carbon::parse($schedule->end_at)->format('h:i A') : 'N/A' }}
                                                    </td>
                                                    <td>
                                                        @php
                                                            $start = $schedule->start_at ? \Carbon\Carbon::parse($schedule->start_at) : null;
                                                            $end = $schedule->end_at ? \Carbon\Carbon::parse($schedule->end_at) : null;
                                                            $now = now();
                                                        @endphp

                                                        @if($start && $now->lt($start))
                                                            <span class="badge bg-info">Upcoming</span>
                                                        @elseif($start && $end && $now->between($start, $end))
                                                            <span class="badge bg-success">In Progress</span>
                                                        @elseif($end && $now->gt($end))
                                                            <span class="badge bg-secondary">Ended</span>
                                                        @else
                                                            <span class="badge bg-warning">No Time</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x display-4 d-block mb-3 opacity-50"></i>
                                    <p>No schedules for today in <strong>{{ $group->name }}</strong>.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center shadow-sm py-5">
                        <i class="bi bi-calendar-event display-4 d-block mb-3"></i>
                        <h5>No schedules found for today</h5>
                        <p class="mb-0">Check back tomorrow or add new schedules to your groups.</p>
                    </div>
                </div>
            @endforelse

        </div>
    </section>

@endsection

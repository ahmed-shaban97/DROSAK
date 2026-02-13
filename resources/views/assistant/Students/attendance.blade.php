@extends('front.layouts.master')

@section('title', 'Attendance - ' . $student->user->name)

@section('content')

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h1 class="h3 fw-semibold mb-1">{{ $student->user->name }}</h1>
                <h6 class="text-muted mb-0">Attendance Report</h6>
            </div>

            <a href="{{ route('assistant.students.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-2"></i> Back to Students
            </a>
        </div>

    @if($attendances->isNotEmpty())
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm text-center p-4">
                    <h6 class="text-muted mb-2">Total Records</h6>
                    <h3 class="fw-bold mb-0">{{ $attendances->count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm text-center p-4">
                    <h6 class="text-muted mb-2">Present</h6>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $attendances->filter(fn($att) => $att->status->value === 1)->count() }}
                    </h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm text-center p-4">
                    <h6 class="text-muted mb-2">Attendance Rate</h6>
                    @php
                        $present = $attendances->filter(fn($att) => $att->status->value === 1)->count();
                        $total = $attendances->count();
                        $rate = $total > 0 ? ($present / $total) * 100 : 0;
                    @endphp
                    <h3
                        class="fw-bold {{ $rate >= 70 ? 'text-success' : ($rate >= 50 ? 'text-warning' : 'text-danger') }} mb-0">
                        {{ number_format($rate, 1) }}%
                    </h3>
                </div>
            </div>
        </div>
    @endif

        <div class="card stat-card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-0">

                @if($attendances->isEmpty())
                    <div class="text-center py-5 my-5 text-muted">
                        <i class="bi bi-calendar-x display-4 opacity-50 mb-4 d-block"></i>
                        <h5 class="mb-2">No attendance records found</h5>
                        <p class="mb-0 small">
                            This student has no attendance records in your teacher's groups yet.
                        </p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 60px">#</th>
                                    <th>Group</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width: 100px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances as $attendance)
                                    <tr>
                                        <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $attendance->group?->name ?? '—' }}</td>
                                        <td class="text-muted">
                                            {{ $attendance->date?->format('d M Y') ?? '—' }}
                                        </td>
                                        <td>
                                            @if($attendance->status->value === 1)
                                                <span class="badge bg-success px-3 py-2">Present</span>
                                            @else
                                                <span class="badge bg-danger px-3 py-2">Absent</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('assistant.groups.attendance.edit', [$attendance->group_id, $attendance->id]) }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit Attendance">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-4 py-3 bg-light border-top text-end small text-muted">
                        Showing {{ $attendances->count() }} record{{ $attendances->count() !== 1 ? 's' : '' }}
                    </div>
                @endif

            </div>
        </div>

@endsection

@extends('front.layouts.master')

@section('title', 'Take Attendance')

@section('content')

<div class="pagetitle mb-3">
    <h1>Take Attendance</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('assistant.groups.index') }}">Groups</a></li>
            <li class="breadcrumb-item active">{{ $group->name }}</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-people me-1"></i>
                        <strong>{{ $group->name }}</strong>
                        <span class="badge bg-primary ms-2">{{ $date }}</span>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')">
                            <i class="bi bi-check-all"></i> All Present
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="markAll('absent')">
                            <i class="bi bi-x-circle"></i> All Absent
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('assistant.groups.attendance.store', $group->id) }}">
                        @csrf

                        @if($group->students->count())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Student</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($group->students as $student)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <i class="bi bi-person-circle me-1 text-primary"></i>
                                                    {{ $student->user->name }}
                                                </td>
                                                <td>
                                                    <select name="attendances[{{ $student->id }}]"
                                                        class="form-select attendance-select">
                                                        <option value="{{ \App\Enums\AttendanceStatusEnum::present->value }}"
                                                            {{ isset($attendances[$student->id]) && $attendances[$student->id] === \App\Enums\AttendanceStatusEnum::present ? 'selected' : '' }}>
                                                            Present
                                                        </option>
                                                        <option value="{{ \App\Enums\AttendanceStatusEnum::absent->value }}"
                                                            {{ isset($attendances[$student->id]) && $attendances[$student->id] === \App\Enums\AttendanceStatusEnum::absent ? 'selected' : '' }}>
                                                            Absent
                                                        </option>
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-exclamation-circle fs-3 d-block mb-2"></i>
                                No students in this group
                            </div>
                        @endif

                        <div class="text-end mt-3">
                            <button class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i> Save Attendance
                            </button>
                            <a href="{{ route('assistant.groups.index') }}" class="btn btn-secondary ms-2">
                                Back
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- Quick JS --}}
<script>
    function markAll(status) {
        document.querySelectorAll('.attendance-select').forEach(select => {
            select.value = status === 'present' ? 1 : 0;
        });
    }
</script>

@endsection

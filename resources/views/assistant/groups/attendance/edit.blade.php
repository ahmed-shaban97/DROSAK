@extends('front.layouts.master')

@section('title', 'Edit Attendance')

@section('content')

<div class="pagetitle">
    <h1>Edit Attendance</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('assistant.groups.attendance.create', $group->id) }}">Attendance</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">

            <h5 class="card-title">Student: {{ $attendance->student->user->name }} ({{ $attendance->group->name }})</h5>

            <form action="{{ route('assistant.groups.attendance.update', [$group->id, $attendance->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="{{ \App\Enums\AttendanceStatusEnum::present->value }}"
                            {{ $attendance->status === \App\Enums\AttendanceStatusEnum::present ? 'selected' : '' }}>
                            Present
                        </option>
                        <option value="{{ \App\Enums\AttendanceStatusEnum::absent->value }}"
                            {{ $attendance->status === \App\Enums\AttendanceStatusEnum::absent ? 'selected' : '' }}>
                            Absent
                        </option>
                    </select>
                </div>

                <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Update Attendance</button>
                <a href="{{ route('assistant.students.attendance',$attendance->student->id) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
            </form>

        </div>
    </div>
</section>

@endsection

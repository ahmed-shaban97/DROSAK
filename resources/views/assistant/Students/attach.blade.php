@extends('front.layouts.master')

@section('title', 'Attach Existing Student')

@section('content')

    <div class="pagetitle">
        <h1>Attach Student to Groups</h1>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">

                        <form method="POST" action="{{ route('assistant.students.attach.store') }}">
                            @csrf

                            <!-- Teacher Name (readonly) -->
                            <div class="mb-3">
                                <label class="form-label">Teacher</label>
                                <input type="text" class="form-control" value="{{ $teacherName }}" readonly>
                                <input type="hidden" name="teacher_id" value="{{ Auth::user()->assistant->teacher_id }}">
                            </div>

                            <!-- Student -->
                            <div class="mb-3">
                                <label class="form-label">Select Student</label>
                                <select name="student_id" class="form-select @error('student_id') is-invalid @enderror"
                                    required>
                                    <option value="">-- choose student --</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->user->name }} ({{ $student->user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Groups -->
                            <div class="mb-3">
                                <label class="form-label">Select Groups</label>
                                <select name="group_ids[]" class="form-select @error('group_ids') is-invalid @enderror"
                                    multiple required>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}" {{ collect(old('group_ids'))->contains($group->id) ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl (or Cmd) to select multiple groups</small>
                                @error('group_ids')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button class="btn btn-primary">
                                <i class="bi bi-link"></i> Attach Student
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

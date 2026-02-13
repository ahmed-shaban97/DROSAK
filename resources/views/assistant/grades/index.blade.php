@extends('front.layouts.master')

@section('title',  'Content Grades')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">{{ $content->title }}</h1>
            <h6 class="text-muted">Enter / Edit Grades</h6>
        </div>

        <a href="{{ route('assistant.groups.contents.show', [$group->id, $content->id]) }}"
            class="btn btn-outline-secondary px-4">
            <i class="bi bi-arrow-left me-2"></i> Back to Content
        </a>
    </div>

    <div class="card stat-card border-0 shadow-sm">
        <div class="card-body p-4 p-lg-5">

            <form method="POST" action="{{ route('assistant.grades.store', [$group->id, $content->id]) }}">
                @csrf

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-light">
                                <th class="text-center" style="width: 60px">#</th>
                                <th>Student Name</th>
                                <th class="text-center">Submission</th>
                                <th class="text-center" style="width: 160px">Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($group->students as $student)
                                @php
                                    $submission = $submissions[$student->id] ?? null;
                                    $currentScore = $grades[$student->id]->score ?? null;
                                @endphp
                                <tr>
                                    <td class="text-center text-muted fw-medium">{{ $loop->iteration }}</td>
                                    <td class="fw-medium">{{ $student->user->name }}</td>

                                    <td class="text-center">
                                        @if($submission)
                                            <a href="{{ $submission->file_path }}" target="_blank"
                                                class="btn btn-sm btn-outline-info px-3 py-1">
                                                <i class="bi bi-eye me-1"></i> View
                                            </a>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                                                Not Submitted
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="input-group input-group-sm justify-content-center">
                                            <input type="number" name="scores[{{ $student->id }}]"
                                                class="form-control text-center @error("scores.{$student->id}") is-invalid @enderror"
                                                value="{{ old("scores.{$student->id}", $currentScore) }}" min="0" step="0.25"
                                                placeholder="–" style="max-width: 100px;">
                                            @error("scores.{$student->id}")
                                                <div class="invalid-feedback d-block text-center mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-people display-4 d-block mb-3 opacity-50"></i>
                                        No students in this group yet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($group->students->isNotEmpty())
                    <div class="d-flex flex-wrap gap-3 mt-5 pt-4 border-top">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-save me-2"></i>
                            Save All Grades
                        </button>

                        <a href="{{ route('assistant.groups.contents.show', [$group->id, $content->id]) }}"
                            class="btn btn-outline-secondary px-5">
                            Cancel
                        </a>
                    </div>
                @endif

            </form>

        </div>
    </div>

@endsection

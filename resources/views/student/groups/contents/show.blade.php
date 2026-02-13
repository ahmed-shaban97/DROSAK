@extends('front.layouts.master')

@section('title', $content->title)

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">{{ $content->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small text-muted">
                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">{{ $content->group->name }}</li>
                </ol>
            </nav>
        </div>

        <a href="{{ route('student.groups.show', $content->group->id) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-medium text-dark">{{ $content->type->value }}</h5>
                <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                    {{ $content->group->name }}
                </span>
            </div>
        </div>

        <div class="card-body p-4">
            <!-- Deadline -->
            @if ($content->deadline && $content->type->value !== 'Lesson')
                <div class="mb-4 p-3 bg-light rounded border">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-clock-history text-muted fs-4"></i>
                        <div>
                            <strong class="d-block mb-1">Deadline</strong>
                            <span class="text-dark fw-medium">
                                {{ $content->deadline->format('d M Y • h:i A') }}
                            </span>
                            @if ($content->isExpired())
                                <span class="badge bg-danger ms-2">Expired</span>
                            @else
                                <span class="badge bg-warning ms-2">Active</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Open Content  -->
            @if ($content->file_path)
                <div class="mb-5 text-center">
                    <a href="{{ $content->file_path }}" target="_blank"
                        class="btn btn-outline-primary px-5 py-3 fs-5 fw-medium">
                        <i class="bi bi-box-arrow-up-right me-2"></i>
                        Open Content
                    </a>
                    <p class="text-muted small mt-2">
                        Click to view the material in a new tab
                    </p>
                </div>
            @else
                <div class="alert alert-light text-center py-4 mb-5 border">
                    No attached file or link for this content.
                </div>
            @endif

            <!-- Submission -->
            @if (in_array($content->type->value, ['Assignment', 'Exam']))
                <h5 class="fw-medium mb-3 border-bottom pb-2">Your Submission</h5>

                @if ($content->isExpired())
                    @if ($submission)
                        <div class="alert alert-warning d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Deadline has passed</strong><br>
                                Submission is locked.
                            </div>
                            <a href="{{ $submission->file_path }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                View Your Submission
                            </a>
                        </div>
                    @else
                        <div class="alert alert-danger text-center py-4">
                            <strong>Deadline passed</strong><br>
                            You did not submit this {{ strtolower($content->type->value) }}.
                        </div>
                    @endif
                @else
                    @if ($submission)
                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Submitted</strong><br>
                                You can still update it before the deadline.
                            </div>
                            <a href="{{ $submission->file_path }}" target="_blank" class="btn btn-sm btn-outline-success">
                                View Submission
                            </a>
                        </div>
                    @else
                        <div class="alert alert-warning text-center py-4">
                            <strong>Not Submitted Yet</strong><br>
                            Please submit before the deadline.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('student.assignment.submission.store', [$content->group, $content]) }}"
                        class="mt-4">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-medium">Submission Link</label>
                            <input type="url" name="file_path" class="form-control @error('file_path') is-invalid @enderror"
                                value="{{ $submission->file_path ?? old('file_path') }}"
                                placeholder="Paste your Google Drive link, file URL, etc." required>
                            @error('file_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-5">
                                {{ $submission ? 'Update Submission' : 'Submit' }}
                            </button>
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>

@endsection

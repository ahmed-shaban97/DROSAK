@extends('front.layouts.master')

@section('title', 'Edit Content')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/assistantDashboard.css?v=' . time()) }}">
@endsection

@section('content')

    <div class="pagetitle d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Edit Content</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('assistant.groups.contents.index', $group->id) }}">Contents</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>

        <a href="{{ route('assistant.groups.contents.index', $group->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm stat-card">
                <div class="card-body">
                    <form method="POST"
                        action="{{ route('assistant.groups.contents.update', [$group->id, $content->id]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $content->title) }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror">
                                @foreach($types as $type)
                                    <option value="{{ $type->value }}" {{ old('type', $content->type->value) === $type->value ? 'selected' : '' }}>
                                        {{ $type->value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File / Link</label>
                            <input type="url" name="file_path" class="form-control @error('file_path') is-invalid @enderror"
                                value="{{ old('file_path', $content->file_path) }}">
                            @error('file_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deadline (Assignments/Exams)</label>
                            <input type="datetime-local" name="deadline"
                                class="form-control @error('deadline') is-invalid @enderror"
                                value="{{ old('deadline', $content->deadline?->format('Y-m-d\TH:i')) }}">
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block">Only for Assignments and Exams. Leave empty for
                                Lessons.</small>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button class="btn btn-primary">
                                <i class="bi bi-check2-circle"></i> Update Content
                            </button>
                            <a href="{{ route('assistant.groups.contents.index', $group->id) }}" class="btn btn-secondary">
                                Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="{{ asset('js/assistantDashboard.js?v=' . time()) }}"></script>
@endsection

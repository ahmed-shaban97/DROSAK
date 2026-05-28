@extends('front.layouts.master')

@section('title', 'Group Contents')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=' . time()) }}">
@endsection

@section('content')

    {{-- Page Title + Back --}}
    <div class="pagetitle d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Contents – {{ $group->name }}</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('assistant.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('assistant.groups.index') }}">Groups</a>
                    </li>
                    <li class="breadcrumb-item active">Contents</li>
                </ol>
            </nav>
        </div>

        <a href="{{ route('assistant.groups.contents.groups_index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Add Content --}}
    <div class="mb-4">
        <a href="{{ route('assistant.groups.contents.create', $group->id) }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Content
        </a>
    </div>

    @php
        $lessons = $contents->where('type', App\Enums\ContentTypeEnum::Lesson);
        $assignments = $contents->where('type', App\Enums\ContentTypeEnum::Assignment);
        $exams = $contents->where('type', App\Enums\ContentTypeEnum::Exam);
    @endphp

    {{-- Main Card --}}
    <div class="card shadow border-0 rounded-4 overflow-hidden">

        {{-- Tabs --}}
        <div class="card-header bg-light border-0 px-4 pt-4">
            <ul class="nav nav-tabs border-0 custom-tabs">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#lessons">
                        <i class="bi bi-play-circle me-2"></i>
                        Lessons
                        <span class="badge bg-primary-subtle text-primary ms-2">
                            {{ $lessons->count() }}
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#assignments">
                        <i class="bi bi-journal-check me-2"></i>
                        Assignments
                        <span class="badge bg-warning-subtle text-warning ms-2">
                            {{ $assignments->count() }}
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#exams">
                        <i class="bi bi-award me-2"></i>
                        Exams
                        <span class="badge bg-success-subtle text-success ms-2">
                            {{ $exams->count() }}
                        </span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Content --}}
        <div class="card-body p-0">
            <div class="tab-content">

                {{-- ================= Lessons ================= --}}
                <div class="tab-pane fade show active" id="lessons">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-muted small text-uppercase">
                                    <th class="ps-4">#</th>
                                    <th>Title</th>
                                    <th>Uploaded By</th>
                                    <th class="text-center pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lessons as $content)
                                    <tr class="content-item">
                                        <td class="ps-4 fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $content->title }}</td>

                                        <td>
                                            {{ $content->uploadedBy->name ?? 'N/A' }}
                                            <span class="badge bg-secondary ms-2">
                                                {{ $content->uploadedBy->role->name ?? 'N/A' }}
                                            </span>
                                        </td>

                                        <td class="text-center pe-4">
                                            <a href="{{ route('assistant.groups.contents.show', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('assistant.groups.contents.edit', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-outline-warning me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form
                                                action="{{ route('assistant.groups.contents.destroy', [$group->id, $content->id]) }}"
                                                method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            No lessons found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ================= Assignments ================= --}}
                <div class="tab-pane fade" id="assignments">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-muted small text-uppercase">
                                    <th class="ps-4">#</th>
                                    <th>Title</th>
                                    <th>Uploaded By</th>
                                    <th class="text-center pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assignments as $content)
                                    <tr class="content-item">
                                        <td class="ps-4 fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $content->title }}</td>

                                        <td>
                                            {{ $content->uploadedBy->name ?? 'N/A' }}
                                            <span class="badge bg-secondary ms-2">
                                                {{ $content->uploadedBy->role->name ?? 'N/A' }}
                                            </span>
                                        </td>

                                        <td class="text-center pe-4">
                                            <a href="{{ route('assistant.grades.index', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-success me-1">
                                                <i class="bi bi-award"></i>
                                            </a>

                                            <a href="{{ route('assistant.groups.contents.show', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('assistant.groups.contents.edit', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-outline-warning me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form
                                                action="{{ route('assistant.groups.contents.destroy', [$group->id, $content->id]) }}"
                                                method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            No assignments found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ================= Exams ================= --}}
                <div class="tab-pane fade" id="exams">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-muted small text-uppercase">
                                    <th class="ps-4">#</th>
                                    <th>Title</th>
                                    <th>Uploaded By</th>
                                    <th class="text-center pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($exams as $content)
                                    <tr class="content-item">
                                        <td class="ps-4 fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $content->title }}</td>

                                        <td>
                                            {{ $content->uploadedBy->name ?? 'N/A' }}
                                            <span class="badge bg-secondary ms-2">
                                                {{ $content->uploadedBy->role->name ?? 'N/A' }}
                                            </span>
                                        </td>

                                        <td class="text-center pe-4">
                                            <a href="{{ route('assistant.grades.index', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-success me-1">
                                                <i class="bi bi-award"></i>
                                            </a>

                                            <a href="{{ route('assistant.groups.contents.show', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('assistant.groups.contents.edit', [$group->id, $content->id]) }}"
                                                class="btn btn-sm btn-outline-warning me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form
                                                action="{{ route('assistant.groups.contents.destroy', [$group->id, $content->id]) }}"
                                                method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            No exams found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@extends('front.layouts.master')

@section('title', 'Student Details')

@section('content')

    <div class="pagetitle mb-4">
        <h1>Student Details</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.students.index') }}">Students</a>
                </li>
                <li class="breadcrumb-item active">Details</li>
            </ol>
        </nav>
    </div>

    <div class="row">

        {{-- Student Info --}}
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Student Information</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted">Name</small>
                        <h6>{{ $student->user->name }}</h6>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <h6>{{ $student->user->email }}</h6>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Phone</small>
                        <h6>{{ $student->user->phone ?? '—' }}</h6>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-2">Groups</small>
                        @forelse ($student->groups as $group)
                            <span class="badge bg-primary me-1">{{ $group->name }}</span>
                        @empty
                            <span class="text-muted">No Groups</span>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>

        {{-- Parent Info --}}
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Parent Information</h5>

                    @if ($student->parent)
                        {{-- Delete Parent Button --}}
                        <form action="{{ route('assistant.parents.destroy', $student->parent->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this parent account?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Parent">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted">Parent Name</small>
                        <h6>{{ $student->parent->user->name ?? '—' }}</h6>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Parent Phone</small>
                        <h6>{{ $student->parent->user->phone ?? '—' }}</h6>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Parent Email</small>
                        <h6>{{ $student->parent->user->email ?? '—' }}</h6>
                    </div>

                </div>
            </div>
        </div>


    </div>

    <div class="mt-3">
        <a href="{{ route('assistant.students.index') }}" class="btn btn-secondary">
            Back to Students
        </a>
    </div>

@endsection

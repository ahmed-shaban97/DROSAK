@extends('front.layouts.master')

@section('title', 'Content Details')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-semibold">{{ $content->title }}</h1>
        <a href="{{ route('assistant.groups.contents.index', $group->id) }}" class="btn btn-outline-secondary btn-sm px-4">
            <i class="bi bi-arrow-left me-2"></i> Back
        </a>
    </div>

    <div class="card stat-card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap gap-3 mb-4">
                <span class="badge bg-primary">{{ ucfirst($content->type->value) }}</span>
                <span class="badge bg-secondary">By {{ $content->uploadedBy->user->name ?? 'N/A' }}</span>
                @if($content->hasDeadline())
                    <span class="badge {{ $content->isExpired() ? 'bg-danger' : 'bg-success' }}">
                        {{ $content->isExpired() ? 'Expired' : 'Active' }}
                    </span>
                @endif
            </div>

            <div class="d-flex gap-3 flex-wrap mb-4">
                <a href="{{ $content->file_path }}" target="_blank" class="btn btn-primary px-4">
                    <i class="bi bi-box-arrow-up-right me-2"></i>
                    Open Content
                </a>
            </div>

            @if($content->hasDeadline())
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <i class="bi bi-clock-history"></i>
                    <span>
                        Deadline: {{ $content->deadline->format('d M Y • h:i A') }}
                    </span>
                </div>
            @endif

        </div>
    </div>

@endsection

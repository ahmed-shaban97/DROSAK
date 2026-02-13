@extends('front.layouts.master')

@section('title', 'Grades Report - ' . $student->user->name)

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">{{ $student->user->name }}</h1>
            <h6 class="text-muted mb-0">Grades Report</h6>
        </div>

        <a href="{{ route('assistant.students.index') }}" class="btn btn-outline-secondary px-4">
            <i class="bi bi-arrow-left me-2"></i> Back to Students
        </a>
    </div>

    <div class="card stat-card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted mb-1">Total Contents</h6>
                        <h4 class="fw-bold mb-0">{{ $grades->count() }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted mb-1">Total Score</h6>
                        <h4 class="fw-bold mb-0">{{ $grades->sum('score') }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <h6 class="text-muted mb-1">Average</h6>
                        <h4 class="fw-bold mb-0">
                            @if($grades->count() > 0)
                                {{ number_format($grades->avg('score'), 1) }}
                            @else
                                —
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card stat-card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Group</th>
                            <th>Content Title</th>
                            <th>Type</th>
                            <th class="text-center" style="width: 120px">Score</th>
                            <th class="text-center" style="width: 140px">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($grades as $grade)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $grade->group->name ?? '—' }}</td>
                                <td>
                                    {{ $grade->content?->title ?? 'Deleted Content' }}
                                    @if(!$grade->content)
                                        <small class="text-muted d-block">(content removed)</small>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $type = $grade->content?->type->value ?? '—';
                                        $typeClass = match (strtolower($type)) {
                                            'lesson' => 'bg-secondary-subtle text-secondary',
                                            'assignment' => 'bg-warning-subtle text-warning',
                                            'exam' => 'bg-danger-subtle text-danger',
                                            default => 'bg-light text-muted',
                                        };
                                    @endphp
                                    <span class="badge {{ $typeClass }} px-3 py-2">
                                        {{ ucfirst($type) }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold">
                                    {{ $grade->score ?? '—' }}
                                </td>
                                <td class="text-center text-muted small">
                                    {{ $grade->created_at?->format('d M Y') ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-check display-4 opacity-50 mb-3 d-block"></i>
                                    <p class="mb-1 fw-medium">No grades recorded yet</p>
                                    <small>This student has no graded contents</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($grades->isNotEmpty())
                <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $grades->count() }} grade{{ $grades->count() !== 1 ? 's' : '' }}
                    </small>
                </div>
            @endif

        </div>
    </div>

@endsection

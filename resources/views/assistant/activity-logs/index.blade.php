@extends('front.layouts.master')

@section('title', 'Activity Logs')

@section('content')

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Activity Logs</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route(Auth::user()->role->label() . '.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Activity Logs</li>
                </ol>
            </nav>
        </div>
        <div class="badge bg-primary-subtle text-primary px-3 py-2 fs-6 fw-medium">
            {{ $activities->total() }} records
        </div>
    </div>

    <!-- Filters - Compact & Cleaner -->
    <div class="card border-0 shadow-sm mb-4 overflow-hidden rounded-3">
        <div class="card-body bg-gradient-light p-3 p-md-4">
            <form method="GET" action="{{ route('activity-logs.index') }}" class="row g-3 align-items-end">

                <!-- Search – made wider -->
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group input-group-md">
                        <span class="input-group-text bg-white border-end-0 px-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 shadow-sm"
                            placeholder="Search by user name, email, action, item..." value="{{ request('search') }}">
                    </div>
                </div>

                <!-- Date Range – slightly wider -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="input-group input-group-md">
                        <span class="input-group-text bg-white border-end-0 px-3">
                            <i class="bi bi-calendar3 text-muted"></i>
                        </span>
                        <input type="date" name="date_from" class="form-control border-end-0 shadow-sm"
                            value="{{ request('date_from') }}" placeholder="From" max="{{ date('Y-m-d') }}" />

                        <span class="input-group-text bg-white px-3">to</span>

                        <input type="date" name="date_to" class="form-control shadow-sm" value="{{ request('date_to') }}"
                            placeholder="To" max="{{ date('Y-m-d') }}" />
                    </div>
                </div>

                <!-- Buttons -->
                <div class="col-12 col-md-auto ms-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>

                    <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary px-4 py-2"
                        title="Clear all filters">
                        <i class="bi bi-x-lg me-1"></i> Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Table / Stream -->
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-gradient-header text-white px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-clock-history"></i>
                Activity Stream
            </h5>
            <span class="badge bg-white text-primary px-3 py-2 fw-medium">
                {{ $activities->total() }} activities
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 activity-table">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-nowrap">When</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Item</th>
                            <th>Changes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                            @php
                                $colors = [
                                    'created' => 'success',
                                    'updated' => 'warning',
                                    'deleted' => 'danger',
                                    'login' => 'info',
                                    'restored' => 'primary',
                                ];
                                $color = $colors[$activity->description] ?? 'secondary';
                            @endphp

                            <tr class="activity-row">
                                <td class="ps-4 text-nowrap">
                                    <div class="fw-medium">{{ $activity->created_at->format('d M Y') }}</div>
                                    <small class="text-muted">
                                        {{ $activity->created_at->format('H:i') }}
                                        <span class="opacity-75">• {{ $activity->created_at->diffForHumans() }}</span>
                                    </small>
                                </td>

                                <td>
                                    @if ($activity->causer)
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-initials rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center"
                                                style="width:32px;height:32px;">
                                                {{ strtoupper(substr($activity->causer->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-medium">{{ $activity->causer->name }}</div>
                                                <small class="text-muted text-truncate"
                                                    style="max-width:180px; display:block;">
                                                    {{ $activity->causer->email }}
                                                </small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="badge bg-secondary">System</span>
                                    @endif
                                </td>

                                <td>
                                    <span
                                        class="badge bg-{{ $color }}-subtle text-{{ $color }} text-uppercase px-3 py-1 fw-medium">
                                        {{ $activity->description }}
                                    </span>
                                </td>

                                <td class="text-nowrap">
                                    <span class="text-muted">{{ class_basename($activity->subject_type ?? '—') }}</span>
                                    <span class="fw-medium">#{{ $activity->subject_id ?? '—' }}</span>
                                </td>

                                <td class="small">
                                    @if ($activity->properties && isset($activity->properties['attributes']))
                                        @php
                                            $changes = $activity->properties['attributes'] ?? [];
                                            $old = $activity->properties['old'] ?? [];
                                            $count = count($changes);
                                        @endphp

                                        @if ($count > 0)
                                            <span class="badge bg-primary-subtle text-primary px-2 py-1 me-2">
                                                {{ $count }} change{{ $count > 1 ? 's' : '' }}
                                            </span>

                                            <a class="text-primary small text-decoration-none cursor-pointer"
                                                data-bs-toggle="collapse" href="#changes-{{ $activity->id }}"
                                                role="button" aria-expanded="false">
                                                <i class="bi bi-plus-square me-1"></i>Details
                                            </a>

                                            <div class="collapse mt-3" id="changes-{{ $activity->id }}">
                                                <div class="bg-light rounded p-3 border">
                                                    <table class="table table-sm mb-0 small">
                                                        <thead>
                                                            <tr class="border-bottom">
                                                                <th>Field</th>
                                                                <th class="text-danger">Old</th>
                                                                <th class="text-success">New</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($changes as $field => $newValue)
                                                                @if (isset($old[$field]) && $old[$field] != $newValue)
                                                                    <tr>
                                                                        <td class="fw-medium text-dark">
                                                                            {{ ucfirst(str_replace('_', ' ', $field)) }}
                                                                        </td>
                                                                        <td class="text-danger">{{ $old[$field] ?? '—' }}
                                                                        </td>
                                                                        <td class="text-success">{{ $newValue ?? '—' }}
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">No changes</span>
                                        @endif
                                    @else
                                        <span class="text-muted fst-italic">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-clock-history display-4 opacity-25 mb-3 d-block"></i>
                                    <h5 class="text-muted mb-2">No activity logs yet</h5>
                                    <p class="small mb-0">Try adjusting your filters</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($activities->hasPages())
                <div class="d-flex justify-content-between align-items-center px-4 py-3 bg-light border-top">
                    <div class="small text-muted">
                        Showing {{ $activities->firstItem() }}–{{ $activities->lastItem() }} of
                        {{ $activities->total() }}
                    </div>
                    <div>
                        {{ $activities->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection

@section('styles')
    <style>
        .bg-gradient-light {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }

        .bg-gradient-header {
            background: linear-gradient(90deg, #4e54c8 0%, #8f94fb 100%);
        }

        .activity-table th {
            font-weight: 600;
            color: #495057;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.4px;
        }

        .activity-row:hover {
            background-color: rgba(78, 84, 200, 0.04);
        }

        .avatar-initials {
            width: 34px;
            height: 34px;
            font-size: 14px;
        }

        .badge.bg-primary-subtle {
            background-color: rgba(78, 84, 200, 0.15) !important;
            color: #4e54c8 !important;
        }

        .badge.bg-success-subtle {
            background-color: rgba(25, 135, 84, 0.15) !important;
            color: #198754 !important;
        }

        .badge.bg-warning-subtle {
            background-color: rgba(255, 193, 7, 0.18) !important;
            color: #ffc107 !important;
        }

        .badge.bg-danger-subtle {
            background-color: rgba(220, 53, 69, 0.15) !important;
            color: #dc3545 !important;
        }

        .badge.bg-info-subtle {
            background-color: rgba(13, 202, 240, 0.15) !important;
            color: #0dcaf0 !important;
        }
    </style>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    const icon = this.querySelector('i.bi');
                    if (icon) {
                        if (this.getAttribute('aria-expanded') === 'true') {
                            icon.classList.remove('bi-dash-square');
                            icon.classList.add('bi-plus-square');
                        } else {
                            icon.classList.remove('bi-plus-square');
                            icon.classList.add('bi-dash-square');
                        }
                    }
                });
            });
        });
    </script>
@endpush

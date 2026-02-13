@extends('front.layouts.master')

@section('title', 'All Schedules')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">All Schedules</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Schedules</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('assistant.groups.schedules.today') }}" class="btn btn-outline-primary px-4">
                <i class="bi bi-calendar-day me-2"></i> Today's View
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-4"></i>
            {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($schedules->isNotEmpty())
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm text-center p-4">
                    <h6 class="text-muted mb-2">Total Schedules</h6>
                    <h3 class="fw-bold mb-0">{{ $schedules->count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm text-center p-4">
                    <h6 class="text-muted mb-2">Active Groups</h6>
                    <h3 class="fw-bold text-primary mb-0">{{ $schedules->pluck('group_id')->unique()->count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm text-center p-4">
                    <h6 class="text-muted mb-2">Different Days</h6>
                    <h3 class="fw-bold text-info mb-0">{{ $schedules->pluck('day')->unique()->count() }}</h3>
                </div>
            </div>
        </div>
    @endif

    <div class="card stat-card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center py-3 px-4">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-calendar-event me-2 text-primary"></i>
                Group Schedules
            </h5>

            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" id="scheduleSearch" class="form-control border-start-0"
                    placeholder="Search group or day...">
            </div>
        </div>

        <div class="card-body p-0">
            @if($schedules->isEmpty())
                <div class="text-center py-5 my-5 text-muted">
                    <i class="bi bi-calendar-x display-4 opacity-50 mb-4 d-block"></i>
                    <h5 class="mb-2">No schedules found</h5>
                    <p class="mb-4 small">There are no scheduled classes across your teacher's groups yet.</p>
                    <a href="{{ route('assistant.groups.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-people me-2"></i> Manage Groups
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="schedulesTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px">#</th>
                                <th>Group</th>
                                <th>Day</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th class="text-center" style="width: 140px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($schedules->sortBy(['group.name', 'day', 'start_at']) as $schedule)
                                <tr class="schedule-row">
                                    <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>
                                    <td class="fw-medium">
                                        <a href="{{ route('assistant.groups.show', $schedule->group->id) }}"
                                            class="text-primary text-decoration-none hover-underline">
                                            {{ $schedule->group->name }}
                                        </a>
                                    </td>
                                    <td class="text-capitalize">{{ $schedule->day }}</td>
                                    <td>
                                        {{ $schedule->start_at ? \Carbon\Carbon::parse($schedule->start_at)->format('h:i A') : '—' }}
                                    </td>
                                    <td>
                                        {{ $schedule->end_at ? \Carbon\Carbon::parse($schedule->end_at)->format('h:i A') : '—' }}
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('assistant.groups.schedules.edit', [$schedule->group->id, $schedule->id]) }}"
                                            class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form method="POST"
                                            action="{{ route('assistant.groups.schedules.destroy', [$schedule->group->id, $schedule->id]) }}"
                                            class="d-inline" onsubmit="return confirm('Delete this schedule entry?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center small text-muted">
                    <div>Showing {{ $schedules->count() }} schedule{{ $schedules->count() !== 1 ? 's' : '' }}</div>
                </div>
            @endif
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('scheduleSearch')?.addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.schedule-row').forEach(row => {
                const group = row.querySelector('a')?.textContent.toLowerCase() || '';
                const day = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
                row.style.display = (group.includes(term) || day.includes(term)) ? '' : 'none';
            });
        });
    </script>
@endsection

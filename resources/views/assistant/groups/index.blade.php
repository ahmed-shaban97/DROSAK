@extends('front.layouts.master')

@section('title', 'Groups')

@section('styles')
    <style>
        .group-dropdown {
            min-width: 240px;
            font-size: 0.95rem;
        }

        .hover-underline:hover {
            text-decoration: underline;
        }
    </style>
@endsection

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Groups</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Groups</li>
                </ol>
            </nav>
        </div>

        <a href="{{ route('assistant.groups.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-lg me-2"></i> Create New Group
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-4"></i>
            {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card stat-card border-0 shadow-sm ">
        <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center py-3 px-4">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-people-fill me-2 text-primary"></i>
                Groups List
            </h5>

            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" id="groupSearch" class="form-control border-start-0"
                    placeholder="Search by name or teacher...">
            </div>
        </div>

        <div class="card-body p-0">
            @if($groups->isEmpty())
                <div class="text-center py-5 my-5 text-muted">
                    <i class="bi bi-people display-4 opacity-50 mb-4 d-block"></i>
                    <h5 class="mb-2">No groups yet</h5>
                    <p class="mb-4 small">Create your first group to get started</p>
                    <a href="{{ route('assistant.groups.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-lg me-2"></i> Create Group
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="groupsTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px">#</th>
                                <th>Group Name</th>
                                <th>Teacher</th>
                                <th class="text-center">Students</th>
                                <th class="text-center" style="width: 80px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($groups as $group)
                                <tr class="group-row">
                                    <td class="ps-4 text-muted fw-medium">{{ $loop->iteration }}</td>

                                    <td class="fw-medium">
                                        <a href="{{ route('assistant.groups.show', $group->id) }}"
                                            class="text-primary text-decoration-none hover-underline">
                                            {{ $group->name }}
                                        </a>
                                    </td>

                                    <td class="text-muted">
                                        {{ $group->teacher?->user?->name ?? '—' }}
                                    </td>

                                    <td class="text-center">
                                        @php
                                            $studentCount = $group->students->count();
                                            $badgeClass = match (true) {
                                                $studentCount === 0 => 'bg-secondary text-white',
                                                $studentCount <= 5 => 'bg-primary-subtle text-primary',
                                                default => 'bg-success-subtle text-success',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} border px-3 py-2">
                                            {{ $studentCount }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-link text-muted p-0" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical fs-5"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 group-dropdown">
                                                <li>
                                                    <a class="dropdown-item py-2"
                                                        href="{{ route('assistant.groups.show', $group->id) }}">
                                                        <i class="bi bi-eye me-2 text-primary"></i> View Group
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-2"
                                                        href="{{ route('assistant.groups.edit', $group->id) }}">
                                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit Group
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-2"
                                                        href="{{ route('assistant.groups.schedules.create', $group->id) }}">
                                                        <i class="bi bi-calendar-plus me-2 text-success"></i> Add Schedule
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-2"
                                                        href="{{ route('assistant.groups.attendance.create', $group->id) }}">
                                                        <i class="bi bi-check2-square me-2 text-info"></i> Take Attendance
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-2"
                                                        href="{{ route('assistant.groups.contents.create', $group->id) }}">
                                                        <i class="bi bi-file-earmark-plus me-2 text-dark"></i> Add Content
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider my-1">
                                                </li>
                                                <li>
                                                    <form method="POST"
                                                        action="{{ route('assistant.groups.destroy', $group->id) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger py-2"
                                                            onclick="return confirm('Delete this group? This action cannot be undone.');">
                                                            <i class="bi bi-trash me-2"></i> Delete Group
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-people display-4 opacity-50 mb-3 d-block"></i>
                                        No groups found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($groups->hasPages())
                    <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center small text-muted">
                        <div>Showing {{ $groups->firstItem() }} – {{ $groups->lastItem() }} of {{ $groups->total() }}</div>
                        {{ $groups->onEachSide(2)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('groupSearch')?.addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.group-row').forEach(row => {
                const name = row.querySelector('a')?.textContent.toLowerCase() || '';
                const teacher = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
                row.style.display = (name.includes(term) || teacher.includes(term)) ? '' : 'none';
            });
        });

        // Fix: Bootstrap dropdowns get clipped inside a scrollable .table-responsive
        // wrapper. Temporarily allow overflow while the dropdown is open.
        const tableResponsive = document.querySelector('.table-responsive');
        if (tableResponsive) {
            document.querySelectorAll('#groupsTable .dropdown').forEach(function (dropdown) {
                dropdown.addEventListener('show.bs.dropdown', function () {
                    tableResponsive.style.overflow = 'visible';
                });
                dropdown.addEventListener('hide.bs.dropdown', function () {
                    tableResponsive.style.overflow = 'auto';
                });
            });
        }
    </script>
@endsection

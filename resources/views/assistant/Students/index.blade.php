@extends('front.layouts.master')

@section('title', 'Students List')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Students</h1>
            <p class="text-muted mb-0">Total: {{ $students->total() }} student{{ $students->total() !== 1 ? 's' : '' }}</p>
        </div>

        <a href="{{ route('assistant.students.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-lg me-2"></i> Add Student
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-4"></i>
            {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card stat-card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center py-3 px-4">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-people-fill me-2 text-primary"></i>
                Students List
            </h5>

            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" id="studentSearch" class="form-control border-start-0"
                    placeholder="Search by name or email...">
            </div>
        </div>

        <div class="card-body p-0">
            @if($students->isEmpty())
                <div class="text-center py-5 my-5 text-muted">
                    <i class="bi bi-people display-4 opacity-50 mb-4 d-block"></i>
                    <h5 class="mb-2">No students yet</h5>
                    <p class="mb-4 small">Add your first student to get started</p>
                    <a href="{{ route('assistant.students.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-lg me-2"></i> Add Student
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="studentsTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px">#</th>
                                <th>Name & Contact</th>
                                <th>Groups</th>
                                <th class="text-center" style="width: 140px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                <tr class="student-row">
                                    <td class="ps-4 text-muted fw-medium">
                                        {{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column">
                                            <strong class="d-block">{{ $student->user->name }}</strong>
                                            @if($student->user->email)
                                                <small class="text-muted">{{ $student->user->email }}</small>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex flex-wrap gap-2">
                                            @forelse ($student->groups as $group)
                                                <span
                                                    class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                                    {{ $group->name }}
                                                </span>
                                            @empty
                                                <span class="text-muted fst-italic small">—</span>
                                            @endforelse
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-link text-muted p-0" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical fs-5"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-1">
                                                <li>
                                                    <a class="dropdown-item py-1"
                                                        href="{{ route('assistant.students.show', $student->id) }}">
                                                        <i class="bi bi-eye me-2 text-primary"></i> View Details
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-1"
                                                        href="{{ route('assistant.students.attendance', $student->id) }}">
                                                        <i class="bi bi-calendar-check me-2 text-info"></i> Attendance
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-1"
                                                        href="{{ route('assistant.students.grades', $student->id) }}">
                                                        <i class="bi bi-bar-chart-line me-2 text-success"></i> Grades
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-1"
                                                        href="{{ route('assistant.students.edit', $student->id) }}">
                                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider my-1">
                                                </li>
                                                <li>
                                                    <form method="POST"
                                                        action="{{ route('assistant.students.destroy', $student->id) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger py-1"
                                                            onclick="return confirm('Delete this student?');">
                                                            <i class="bi bi-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-people display-4 opacity-50 mb-3 d-block"></i>
                                        <p class="mb-1 fw-medium">No students found</p>
                                        <small class="d-block mb-3">Add your first student to get started</small>
                                        <a href="{{ route('assistant.students.create') }}" class="btn btn-outline-primary btn-sm">
                                            Add Student
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($students->hasPages())
                    <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Showing {{ $students->firstItem() }} – {{ $students->lastItem() }} of {{ $students->total() }}
                        </small>
                        {{ $students->onEachSide(2)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('studentSearch')?.addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.student-row').forEach(row => {
                const name = row.querySelector('strong')?.textContent.toLowerCase() || '';
                const email = row.querySelector('small')?.textContent.toLowerCase() || '';
                row.style.display = (name.includes(term) || email.includes(term)) ? '' : 'none';
            });
        });
    </script>
@endsection

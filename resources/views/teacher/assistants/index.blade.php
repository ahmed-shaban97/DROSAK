@extends('front.layouts.master')

@section('title', 'Assistants List')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Assistants</h1>
            <p class="text-muted mb-0">Total: {{ $assistants->total() }}
                assistant{{ $assistants->total() !== 1 ? 's' : '' }}</p>
        </div>

        <a href="{{ route('teacher.assistants.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-lg me-2"></i> Add Assistant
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
                <i class="bi bi-person-badge-fill me-2 text-primary"></i>
                Assistants List
            </h5>

            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" id="assistantSearch" class="form-control border-start-0"
                    placeholder="Search by name or email...">
            </div>
        </div>

        <div class="card-body p-0">
            @if($assistants->isEmpty())
                <div class="text-center py-5 my-5 text-muted">
                    <i class="bi bi-person-badge display-4 opacity-50 mb-4 d-block"></i>
                    <h5 class="mb-2">No assistants yet</h5>
                    <p class="mb-4 small">Add your first assistant to get started</p>
                    <a href="{{ route('teacher.assistants.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-lg me-2"></i> Add Assistant
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="assistantsTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px">#</th>
                                <th>Name & Email</th>
                                <th class="text-center" style="width: 140px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($assistants as $assistant)
                                <tr class="assistant-row">
                                    <td class="ps-4 text-muted fw-medium">
                                        {{ $loop->iteration + ($assistants->currentPage() - 1) * $assistants->perPage() }}
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column">
                                            <strong class="d-block">{{ $assistant->user->name }}</strong>
                                            @if($assistant->user->email)
                                                <small class="text-muted">{{ $assistant->user->email }}</small>
                                            @endif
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
                                                        href="{{ route('teacher.assistants.edit', $assistant->id) }}">
                                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider my-1">
                                                </li>
                                                <li>
                                                    <form method="POST"
                                                        action="{{ route('teacher.assistants.destroy', $assistant->id) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger py-1"
                                                            onclick="return confirm('Delete this assistant?');">
                                                            <i class="bi bi-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($assistants->hasPages())
                    <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Showing {{ $assistants->firstItem() }} – {{ $assistants->lastItem() }} of {{ $assistants->total() }}
                        </small>
                        {{ $assistants->onEachSide(2)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('assistantSearch')?.addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.assistant-row').forEach(row => {
                const name = row.querySelector('strong')?.textContent.toLowerCase() || '';
                const email = row.querySelector('small')?.textContent.toLowerCase() || '';
                row.style.display = (name.includes(term) || email.includes(term)) ? '' : 'none';
            });
        });
    </script>
@endsection

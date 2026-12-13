@extends('front.layouts.master')

@section('title', 'Subscriptions')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Subscriptions</h1>
            <p class="text-muted mb-0">
                Total: {{ $subscriptions->total() }}
                subscription{{ $subscriptions->total() !== 1 ? 's' : '' }}
            </p>
        </div>

        <a href="{{ route('assistant.subscriptions.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-lg me-2"></i> Add Subscription
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-4"></i>
            {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total remaining</small>
                    <div class="fs-4 fw-bold text-warning-emphasis">
                        {{ number_format((float) $totalDue, 2) }} EGP
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Subscriptions with a balance</small>
                    <div class="fs-4 fw-bold">{{ $dueCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="btn-group btn-group-sm mb-3">
        <a href="{{ route('assistant.subscriptions.index') }}"
            class="btn {{ request()->boolean('due') ? 'btn-outline-primary' : 'btn-primary' }}">
            All
        </a>
        <a href="{{ route('assistant.subscriptions.index', ['due' => 1]) }}"
            class="btn {{ request()->boolean('due') ? 'btn-primary' : 'btn-outline-primary' }}">
            Has balance ({{ $dueCount }})
        </a>
    </div>
    <div class="card stat-card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center py-3 px-4">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-receipt-cutoff me-2 text-primary"></i>
                Subscriptions List
            </h5>

            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="subscriptionSearch" class="form-control border-start-0"
                    placeholder="Search by student or group...">
            </div>
        </div>

        <div class="card-body p-0">
            @if ($subscriptions->isEmpty())
                @if (request()->boolean('due'))
                    <div class="text-center py-5 my-5 text-muted">
                        <i class="bi bi-check2-circle display-4 text-success mb-4 d-block"></i>
                        <h5 class="mb-2">No outstanding balances</h5>
                        <p class="mb-0 small">All subscriptions are fully paid.</p>
                    </div>
                @else
                    <div class="text-center py-5 my-5 text-muted">
                        <i class="bi bi-receipt display-4 opacity-50 mb-4 d-block"></i>
                        <h5 class="mb-2">No subscriptions yet</h5>
                        <p class="mb-4 small">Add your first subscription to get started</p>
                        <a href="{{ route('assistant.subscriptions.create') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-lg me-2"></i> Add Subscription
                        </a>
                    </div>
                @endif
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="subscriptionsTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px">#</th>
                                <th>Student</th>
                                <th>Group</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Paid</th>
                                <th class="text-center">Remaining</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">End Date</th>
                                <th class="text-center" style="width: 140px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subscriptions as $sub)
                                @php
                                    $refunded = (float) ($sub->refunds_sum_amount ?? 0);
                                    $paid = (float) ($sub->payments_sum_amount ?? 0) - $refunded;
                                    $remaining = max((float) $sub->price - $paid, 0);
                                @endphp
                                <tr class="subscription-row">

                                    <td class="ps-4 text-muted fw-medium">
                                        {{ $loop->iteration + ($subscriptions->currentPage() - 1) * $subscriptions->perPage() }}
                                    </td>

                                    <td>
                                        <strong>{{ $sub->student->user->name }}</strong>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            {{ $sub->group->name }}
                                        </span>
                                    </td>
                                    <td class="text-center fw-bold">
                                        {{ number_format($sub->price, 2) }} EGP
                                    </td>

                                    <td class="text-center text-success">
                                        {{ number_format($paid, 2) }} EGP
                                        @if ($refunded > 0)
                                            <div class="small text-muted">Refunded {{ number_format($refunded, 2) }}</div>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        @if ($remaining > 0)
                                            <span
                                                class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                {{ number_format($remaining, 2) }} EGP
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success">Fully paid</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($sub->status->value === 1)
                                            <span class="badge bg-success-subtle text-success">
                                                <i class="bi bi-check-circle me-1"></i> Active
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">
                                                <i class="bi bi-x-circle me-1"></i> Expired
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center text-muted">
                                        {{ $sub->end_date->format('d M Y') }}
                                    </td>

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-link text-muted p-0" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical fs-5"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-1">
                                                <li>
                                                    <a class="dropdown-item py-1"
                                                        href="{{ route('assistant.subscriptions.edit', $sub->id) }}">
                                                        <i class="bi bi-pencil me-2 text-warning"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-1"
                                                        href="{{ route('assistant.payments.create', $sub->id) }}">
                                                        <i class="bi bi-cash-coin me-2 text-success"></i> Add Payment
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider my-1">
                                                </li>
                                                <li>
                                                    <form method="POST"
                                                        action="{{ route('assistant.subscriptions.destroy', $sub->id) }}">
                                                        @csrf @method('DELETE')
                                                        <button class="dropdown-item text-danger py-1"
                                                            onclick="return confirm('Delete this subscription?')">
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

                @if ($subscriptions->hasPages())
                    <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Showing {{ $subscriptions->firstItem() }} – {{ $subscriptions->lastItem() }}
                            of {{ $subscriptions->total() }}
                        </small>
                        {{ $subscriptions->onEachSide(2)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('subscriptionSearch')?.addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.subscription-row').forEach(row => {
                const student = row.children[1]?.innerText.toLowerCase() || '';
                const group = row.children[2]?.innerText.toLowerCase() || '';
                row.style.display = (student.includes(term) || group.includes(term)) ? '' : 'none';
            });
        });
    </script>
@endsection

@extends('front.layouts.master')

@section('title', 'Payments')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Payments</h1>
            <p class="text-muted mb-0">
                Total: {{ $payments->total() }}
                payment{{ $payments->total() !== 1 ? 's' : '' }}
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-4"></i>
            {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center py-3 px-4">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-receipt me-2 text-primary"></i>
                Payments List
            </h5>

            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="paymentSearch" class="form-control border-start-0"
                    placeholder="Search by student or group...">
            </div>
        </div>

        <div class="card-body p-0">
            @if($payments->isEmpty())
                <div class="text-center py-5 my-5 text-muted">
                    <i class="bi bi-receipt display-4 opacity-50 mb-4 d-block"></i>
                    <h5 class="mb-2">No payments recorded yet</h5>
                    <p class="mb-4 small">Start recording payments for your subscriptions</p>
                    <a href="{{ route('assistant.payments.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-lg me-2"></i> Record First Payment
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="paymentsTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px">#</th>
                                <th>Student</th>
                                <th>Group</th>
                                <th class="text-center">Amount</th>
                                <th class="text-center">Payment Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 140px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr class="payment-row">
                                    <td class="ps-4 text-muted fw-medium">
                                        {{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}
                                    </td>

                                    <td>
                                        <strong>{{ $payment->student?->user?->name ?? 'N/A' }}</strong>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            {{ $payment->group?->name ?? 'N/A' }}
                                        </span>
                                    </td>

                                    <td class="text-center fw-bold">
                                        {{ number_format($payment->amount, 2) }} EGP
                                    </td>

                                    <td class="text-center text-muted">
                                        {{ $payment->payment_date?->format('d M Y') ?? '—' }}
                                    </td>

                                    <td class="text-center">
                                        @if($payment->status->value === \App\Enums\PaymentStatusEnum::paid->value)
                                            <span class="badge bg-success-subtle text-success px-3 py-2">
                                                <i class="bi bi-check-circle me-1"></i> Paid
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                                <i class="bi bi-x-circle me-1"></i> Unpaid
                                            </span>
                                        @endif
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
                                                        href="{{ route('assistant.payments.show', $payment) }}">
                                                        <i class="bi bi-eye me-2 text-primary"></i> View Details
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($payments->hasPages())
                    <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Showing {{ $payments->firstItem() }} – {{ $payments->lastItem() }}
                            of {{ $payments->total() }}
                        </small>
                        {{ $payments->onEachSide(2)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('paymentSearch')?.addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.payment-row').forEach(row => {
                const student = row.children[1]?.innerText.toLowerCase() || '';
                const group = row.children[2]?.innerText.toLowerCase() || '';
                row.style.display = (student.includes(term) || group.includes(term)) ? '' : 'none';
            });
        });
    </script>
@endsection

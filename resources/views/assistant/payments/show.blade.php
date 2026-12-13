@extends('front.layouts.master')

@section('title', 'Payment #' . $payment->id)

@section('content')

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h1 class="h3 fw-semibold mb-1">Payment #{{ $payment->id }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('assistant.payments.index') }}">Payments</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div>

            <a href="{{ route('assistant.payments.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-2"></i> Back to Payments
            </a>
        </div>

        <div class="card stat-card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-light py-3 px-4">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-receipt me-2 text-primary"></i>
                    Payment Information
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Student -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Student</h6>
                                <h5 class="mb-0 fw-semibold">{{ $payment->student->user->name ?? 'N/A' }}</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Group -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Group</h6>
                                <h5 class="mb-0 fw-semibold">{{ $payment->group->name ?? 'N/A' }}</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-currency-dollar fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Amount</h6>
                                <h5 class="mb-0 fw-bold text-success">${{ number_format($payment->amount, 2) }}</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Date -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-calendar-event fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Payment Date</h6>
                                <h5 class="mb-0 fw-semibold">{{ $payment->payment_date->format('d M Y') }}</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-info-circle fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Status</h6>
                                @if($payment->status === \App\Enums\PaymentStatusEnum::paid)
                                    <span class="badge bg-success fs-6 px-3 py-2">Paid</span>
                                @else
                                    <span class="badge bg-warning fs-6 px-3 py-2">Unpaid</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Subscription ID -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-dark-subtle text-dark rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="bi bi-receipt-cutoff fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Subscription ID</h6>
                                <h5 class="mb-0 fw-semibold">{{ $payment->subscription_id }}</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($payment->notes)
                        <div class="col-12">
                            <div class="alert alert-light border mt-3">
                                <h6 class="mb-2 text-muted">Notes</h6>
                                <p class="mb-0">{{ $payment->notes }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Receipt -->
                    <div class="col-12">
                        <h6 class="mb-2 text-muted">Receipt</h6>
                        @if($payment->receipt_path)
                            <a href="{{ $payment->receipt_path }}" target="_blank" class="d-inline-block">
                                <img src="{{ $payment->receipt_path }}" alt="Payment Receipt" class="img-fluid rounded border"
                                    style="max-height: 300px; object-fit: contain;">
                            </a>
                        @else
                            <p class="text-muted">No receipt uploaded</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @php
        $refundable = $payment->refundable_amount;
    @endphp

    <div class="card stat-card border-0 shadow-sm overflow-hidden mt-4">
        <div class="card-header bg-light py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-arrow-counterclockwise me-2 text-danger"></i>
                Refunds
            </h5>

            @can('refund', $payment)
                @if ($refundable > 0)
                    <a href="{{ route('assistant.payments.refund.create', $payment) }}" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Refund
                    </a>
                @endif
            @endcan
        </div>

        <div class="card-body p-0">
            @if ($payment->refunds->isEmpty())
                <p class="text-muted text-center py-4 mb-0">No refunds for this payment.</p>
            @else
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th class="text-center">Amount</th>
                                <th>Reason</th>
                                <th>By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payment->refunds as $refund)
                                <tr>
                                    <td class="ps-4">{{ $refund->refund_date->format('d M Y') }}</td>
                                    <td class="text-center text-danger fw-bold">
                                        {{ number_format($refund->amount, 2) }} EGP
                                    </td>
                                    <td>{{ $refund->reason }}</td>
                                    <td class="text-muted">{{ $refund->recordedBy->name ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

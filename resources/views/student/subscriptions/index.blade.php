@extends('front.layouts.master')

@section('title', 'Subscriptions')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/assistantDashboard.css?v=' . time()) }}">
@endsection

@section('content')

    @php
        $isParent = auth()->user()->parent !== null;

        $dashboardRoute = $isParent
            ? route('parent.dashboard', ['student_id' => request('student_id')])
            : route('student.dashboard');
    @endphp

    <div class="pagetitle mb-5">
        <h1 class="fw-bold">
            {{ $isParent ? 'Student Subscriptions' : 'My Subscriptions' }}
        </h1>

        <p class="text-muted fs-5">
            {{ $isParent
                ? 'Track your child subscriptions, payments & remaining balance'
                : 'Track your active plans, payments & remaining balance' }}
        </p>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ $dashboardRoute }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Subscriptions</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row g-4 mb-5">

            <!-- Total Paid -->
            <div class="col-md-4">
                <div class="card stat-card shadow border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Total Paid</h6>

                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-success text-white">
                                <i class="bi bi-currency-dollar"></i>
                            </div>

                            <div class="ms-4">
                                <h3 class="fw-bold mb-0">{{ number_format($totalPaid, 2) }}</h3>
                                <small class="text-muted">EGP</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Remaining -->
            <div class="col-md-4">
                <div class="card stat-card shadow border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Remaining</h6>

                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-danger text-white">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>

                            <div class="ms-4">
                                <h3 class="fw-bold mb-0 text-danger">
                                    {{ number_format(max($pendingAmount, 0), 2) }}
                                </h3>

                                <small class="text-muted">EGP to pay</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Plans -->
            <div class="col-md-4">
                <div class="card stat-card shadow border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Active Plans</h6>

                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-info text-white">
                                <i class="bi bi-star-fill"></i>
                            </div>

                            <div class="ms-4">
                                <h3 class="fw-bold mb-0">{{ $activeCount }}</h3>
                                <small class="text-muted">Currently active</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        @if ($preparedSubscriptions->isEmpty())

            <div class="text-center py-5 my-5 text-muted">
                <i class="bi bi-wallet2 fs-1 mb-3 d-block opacity-50"></i>

                <h5 class="fw-bold">No subscriptions found</h5>

                <p class="lead mb-4">
                    {{ $isParent ? "This student hasn't subscribed to any group yet." : "You haven't subscribed to any group yet." }}
                </p>

                @unless ($isParent)
                    <a href="{{ route('student.groups.index') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>
                        Browse & Join Groups
                    </a>
                @endunless
            </div>
        @else
            <div class="row g-4">

                @foreach ($preparedSubscriptions as $sub)
                    <div class="col-md-6 col-lg-4">

                        <div
                            class="card shadow border-0 h-100 subscription-card border-start border-4 border-{{ $sub->border_color }} rounded-3 overflow-hidden">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-start mb-4">

                                    <div>
                                        <h5 class="fw-bold mb-1">{{ $sub->group_name }}</h5>

                                        <div class="small text-muted">
                                            <i class="bi bi-calendar-range me-1"></i>
                                            {{ $sub->start_date }}
                                            →
                                            {{ $sub->end_date }}
                                        </div>
                                    </div>

                                    <span
                                        class="badge bg-{{ $sub->badge_color }} px-3 py-2 d-flex align-items-center gap-1">

                                        @if ($sub->is_active)
                                            <i class="bi bi-check-circle-fill"></i>
                                            Active
                                        @else
                                            <i class="bi bi-x-circle-fill"></i>
                                            Inactive
                                        @endif

                                    </span>

                                </div>

                                <div class="mb-4">

                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span class="text-muted">Progress</span>

                                        <span class="fw-bold text-{{ $sub->remaining > 0 ? 'danger' : 'success' }}">
                                            {{ round($sub->progress) }}% Paid
                                        </span>
                                    </div>

                                    <div class="progress mb-2" style="height:10px;border-radius:5px;">
                                        <div class="progress-bar bg-{{ $sub->border_color }}"
                                            style="width:{{ $sub->progress }}%">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between small">

                                        <span class="text-muted">
                                            Remaining:
                                            <strong>{{ number_format($sub->remaining, 2) }} EGP</strong>
                                            @if ($sub->refunded > 0)
                                                <span class="d-block">Refunded: {{ number_format($sub->refunded, 2) }}
                                                    EGP</span>
                                            @endif
                                        </span>

                                        <span
                                            class="{{ $sub->days_left <= 7 && $sub->days_left > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                                            {{ $sub->days_left > 0 ? $sub->days_left . ' days left' : 'Ended' }}
                                        </span>

                                    </div>

                                </div>

                                <button
                                    class="btn btn-outline-secondary btn-sm w-100 d-flex justify-content-between align-items-center"
                                    data-bs-toggle="collapse" data-bs-target="#payments-{{ $sub->id }}">

                                    <span>
                                        <i class="bi bi-receipt me-2"></i>
                                        Payment History ({{ $sub->payments->count() }})
                                    </span>

                                    <i class="bi bi-chevron-down"></i>

                                </button>

                                <div class="collapse mt-3" id="payments-{{ $sub->id }}">

                                    @if ($sub->payments->isNotEmpty())
                                        <div class="table-responsive">

                                            <table class="table table-sm table-hover mb-0">

                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>

                                                <tbody>

                                                    @foreach ($sub->payments->sortByDesc('payment_date') as $payment)
                                                        <tr>

                                                            <td>{{ $payment->payment_date?->format('d M Y') }}</td>

                                                            <td class="fw-bold">
                                                                {{ number_format($payment->amount, 2) }} EGP
                                                            </td>

                                                            <td>
                                                                <span class="badge bg-{{ $payment->status->color() }}">
                                                                    {{ $payment->status->label() }}
                                                                </span>
                                                            </td>

                                                        </tr>
                                                    @endforeach

                                                </tbody>

                                            </table>

                                        </div>
                                    @else
                                        <div class="text-center py-4 text-muted">
                                            <i class="bi bi-receipt-cut-off fs-3 mb-2 d-block"></i>
                                            No payments yet for this plan
                                        </div>
                                    @endif
                                    @if ($sub->refunds->isNotEmpty())
                                        <h6 class="small text-muted fw-semibold mt-3 mb-2">Refunds</h6>

                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($sub->refunds->sortByDesc('refund_date') as $refund)
                                                        <tr>
                                                            <td>{{ $refund->refund_date?->format('d M Y') }}</td>
                                                            <td class="fw-bold text-danger">
                                                                − {{ number_format($refund->amount, 2) }} EGP
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

        @endif

    </section>

@endsection

@section('styles')
    <style>
        .stat-card {
            border-radius: 12px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08) !important;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }

        .subscription-card {
            transition: .25s;
            border-radius: 12px;
        }

        .subscription-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08) !important;
        }

        .progress {
            background: rgba(0, 0, 0, .05);
        }

        .border-start-4 {
            border-left-width: 5px !important;
        }
    </style>
@endsection

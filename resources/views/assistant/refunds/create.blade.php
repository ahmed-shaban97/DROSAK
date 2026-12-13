@extends('front.layouts.master')

@section('title', 'Refund Payment #' . $payment->id)

@section('content')
    <div class="pagetitle">
        <h1>Refund Payment</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('assistant.payments.index') }}">Payments</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.payments.show', $payment) }}">Payment #{{ $payment->id }}</a>
                </li>
                <li class="breadcrumb-item active">Refund</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Refund for: {{ $payment->student->user->name ?? 'Student' }}
                            <small class="text-muted">({{ $payment->group->name ?? 'Group' }})</small>
                        </h5>

                        @php
                            $refundable = $payment->refundable_amount;
                            $refunded = round((float) $payment->amount - $refundable, 2);
                        @endphp

                        <p class="text-muted small">
                            Payment: <strong>{{ number_format($payment->amount, 2) }}</strong> EGP
                            · Already refunded: <strong>{{ number_format($refunded, 2) }}</strong> EGP
                            · Can refund up to: <strong>{{ number_format($refundable, 2) }}</strong> EGP
                        </p>

                        <div class="alert alert-info small py-2">
                            A refund reduces the subscription's net paid amount. If the student is leaving,
                            lower the subscription price afterwards so no balance appears.
                        </div>

                        <form method="POST" action="{{ route('assistant.payments.refund.store', $payment) }}"
                            onsubmit="this.querySelector('[type=submit]').disabled = true">
                            @csrf

                            <div class="row mb-3">
                                <label for="amount" class="col-sm-3 col-form-label">Amount (EGP) <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="number" step="0.01" min="0.01" max="{{ $refundable }}"
                                        class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount"
                                        value="{{ old('amount', $refundable) }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="refund_date" class="col-sm-3 col-form-label">Refund Date <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="date" class="form-control @error('refund_date') is-invalid @enderror"
                                        id="refund_date" name="refund_date"
                                        min="{{ $payment->payment_date->format('Y-m-d') }}"
                                        max="{{ now()->format('Y-m-d') }}"
                                        value="{{ old('refund_date', now()->format('Y-m-d')) }}" required>
                                    @error('refund_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="reason" class="col-sm-3 col-form-label">Reason <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control @error('reason') is-invalid @enderror" id="reason"
                                        name="reason" rows="3" maxlength="500" required>{{ old('reason') }}</textarea>
                                    @error('reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-end">
                                <a href="{{ route('assistant.payments.show', $payment) }}"
                                    class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-arrow-counterclockwise"></i> Record Refund
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@extends('front.layouts.master')

@section('title', 'Record New Payment')

@section('content')
    <div class="pagetitle">
        <h1>Record Payment</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('assistant.payments.index') }}">Payments</a></li>
                <li class="breadcrumb-item active">New Payment</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Payment for: {{ $subscription->student->user->name ?? 'Student' }}
                            <small class="text-muted">({{ $subscription->group->name ?? 'Group' }})</small>
                        </h5>
                        @php
                            $paid = $subscription->netPaid();
                            $remaining = max((float) $subscription->price - $paid, 0);
                        @endphp

                        <p class="text-muted small">
                            Price: <strong>{{ number_format($subscription->price, 2) }}</strong> EGP
                            · Paid: <strong>{{ number_format($paid, 2) }}</strong> EGP
                            · Remaining: <strong>{{ number_format($remaining, 2) }}</strong> EGP
                        </p>
                        @if ($remaining <= 0)
                            <div class="alert alert-success py-2 small">This subscription is fully paid.</div>
                        @endif

                        <form method="POST" action="{{ route('assistant.payments.store') }}"
                            onsubmit="this.querySelector('[type=submit]').disabled = true">
                            @csrf

                            <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">

                            <div class="row mb-3">
                                <label for="amount" class="col-sm-3 col-form-label">Amount (EGP) <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="number" step="0.01"
                                        class="form-control @error('amount') is-invalid @enderror" id="amount"
                                        name="amount" value="{{ old('amount', $remaining) }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="payment_date" class="col-sm-3 col-form-label">Payment Date <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input type="date" class="form-control @error('payment_date') is-invalid @enderror"
                                        id="payment_date" name="payment_date"
                                        value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                                    @error('payment_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- حقل رابط الإيصال -->
                            <div class="row mb-3">
                                <label for="receipt_path" class="col-sm-3 col-form-label">Receipt Link</label>
                                <div class="col-sm-9">
                                    <input type="url" class="form-control @error('receipt_path') is-invalid @enderror"
                                        id="receipt_path" name="receipt_path"
                                        placeholder="Enter receipt link (Google Drive, etc.)"
                                        value="{{ old('receipt_path') }}">
                                    @error('receipt_path')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="notes" class="col-sm-3 col-form-label">Notes</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Save Payment
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@extends('front.layouts.master')

@section('title', 'Edit Subscription')

@section('content')
    <div class="pagetitle mb-4">
        <h1>Edit Subscription</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('assistant.subscriptions.index') }}">Subscriptions</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('assistant.subscriptions.update', $subscription) }}">
                @csrf
                @method('PUT')

                <!-- Student Select -->
                <div class="mb-3">
                    <label for="student_id" class="form-label">Student</label>
                    <select name="student_id" id="student_id" class="form-select" disabled>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ $subscription->student_id == $student->id ? 'selected' : '' }}>
                                {{ $student->user->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Student cannot be changed.</small>
                </div>

                <!-- Group Select -->
                <div class="mb-3">
                    <label for="group_id" class="form-label">Group</label>
                    <select name="group_id" id="group_id" class="form-select" disabled>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ $subscription->group_id == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Group cannot be changed.</small>
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" name="price" id="price" class="form-control"
                        value="{{ old('price', $subscription->price) }}" min="0" required>
                </div>

                <!-- Start Date -->
                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control"
                        value="{{ old('start_date', $subscription->start_date->format('Y-m-d')) }}" required>
                </div>

                <!-- End Date -->
                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control"
                        value="{{ old('end_date', $subscription->end_date->format('Y-m-d')) }}" required>
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="1" {{ $subscription->status->value == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ $subscription->status->value == 0 ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i> Update Subscription
                </button>
                <a href="{{ route('assistant.subscriptions.index') }}" class="btn btn-secondary ms-2">
                    Cancel
                </a>
            </form>
        </div>
    </div>
@endsection

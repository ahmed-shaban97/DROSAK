@extends('front.layouts.master')

@section('title', 'Create Schedule')

@section('content')

    <div class="pagetitle">
        <h1>Create Schedule</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.groups.index') }}">Groups</a>
                </li>
                <li class="breadcrumb-item active">Add Schedule</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <h5 class="card-title mb-3">
                            Group: {{ $group->name }}
                        </h5>
                        <h6 class="card-subtitle mb-4 text-muted">
                            Schedule Information
                        </h6>

                        <form method="POST" action="{{ route('assistant.groups.schedules.store', $group->id) }}">
                            @csrf

                            <!-- Day -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Day</label>
                                <div class="col-sm-10">
                                    <select name="day" class="form-select @error('day') is-invalid @enderror">
                                        <option value="" disabled {{ old('day') ? '' : 'selected' }}>
                                            Select Day
                                        </option>
                                        @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                            <option value="{{ $day }}" {{ old('day') === $day ? 'selected' : '' }}>
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('day')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Start Time -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Start Time</label>
                                <div class="col-sm-10">
                                    <input type="time" name="start_at" value="{{ old('start_at') }}"
                                        class="form-control @error('start_at') is-invalid @enderror">

                                    @error('start_at')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- End Time -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">End Time</label>
                                <div class="col-sm-10">
                                    <input type="time" name="end_at" value="{{ old('end_at') }}"
                                        class="form-control @error('end_at') is-invalid @enderror">

                                    @error('end_at')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="row mb-3">
                                <div class="col-sm-10 offset-sm-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Add Schedule
                                    </button>

                                    <a href="{{ route('assistant.groups.show', $group->id) }}"
                                        class="btn btn-secondary ms-2">
                                        <i class="bi bi-arrow-left"></i> Back
                                    </a>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

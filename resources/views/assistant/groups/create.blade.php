@extends('front.layouts.master')

@section('title', 'Create Group')

@section('content')

    <div class="pagetitle">
        <h1>Create Group</h1>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Group Information</h5>

                        <form method="POST" action="{{ route('assistant.groups.store') }}">
                            @csrf

                            <!-- Group Name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Group Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" >
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Teacher (Fixed) -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Teacher</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control"
                                        value="{{ auth()->user()->assistant->teacher->user->name }}" disabled>
                                </div>
                            </div>

                            <!-- Optional Schedule -->
                            <h5 class="card-title mt-4">Optional Schedule</h5>

                            <!-- Day -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Day</label>
                                <div class="col-sm-10">
                                    <select name="schedule[day]"
                                        class="form-select @error('schedule.day') is-invalid @enderror">
                                        <option value="" disabled {{ old('schedule.day') ? '' : 'selected' }}>Select Day
                                        </option>
                                        @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                            <option value="{{ $day }}" {{ old('schedule.day') == $day ? 'selected' : '' }}>
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('schedule.day')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Start Time -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Start Time</label>
                                <div class="col-sm-10">
                                    <input type="time" name="schedule[start_at]"
                                        class="form-control @error('schedule.start_at') is-invalid @enderror"
                                        value="{{ old('schedule.start_at') }}">
                                    @error('schedule.start_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- End Time -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">End Time</label>
                                <div class="col-sm-10">
                                    <input type="time" name="schedule[end_at]"
                                        class="form-control @error('schedule.end_at') is-invalid @enderror"
                                        value="{{ old('schedule.end_at') }}">
                                    @error('schedule.end_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="row mb-3">
                                <div class="col-sm-10 offset-sm-2">
                                    <button class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Create Group
                                    </button>
                                    <a href="{{ route('assistant.groups.index') }}" class="btn btn-secondary ms-2">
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

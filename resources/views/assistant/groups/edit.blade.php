@extends('front.layouts.master')

@section('title', 'Edit Group')

@section('content')

    <div class="pagetitle">
        <h1>Edit Group</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.dashboard') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.groups.index') }}">Groups</a>
                </li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Update Group Info --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Group Information</h5>

                        <form method="POST" action="{{ route('assistant.groups.update', $group->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Group Name --}}
                            <div class="mb-3">
                                <label class="form-label">Group Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $group->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Teacher --}}
                            <div class="mb-3">
                                <label class="form-label">Teacher</label>
                                <input type="text" class="form-control" value="{{ $group->teacher->user->name }}" readonly>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('assistant.groups.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Update Group
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Existing Schedules --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Existing Schedules</h5>

                        @if($group->schedules->count())
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Day</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($group->schedules as $schedule)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $schedule->day }}</td>
                                                <td>{{ $schedule->start_at }}</td>
                                                <td>{{ $schedule->end_at }}</td>
                                                <td class="text-nowrap">
                                                    <a href="{{ route('assistant.groups.schedules.edit', [$group->id, $schedule->id]) }}"
                                                        class="btn btn-sm btn-warning">
                                                        Edit
                                                    </a>

                                                    <form
                                                        action="{{ route('assistant.groups.schedules.destroy', [$group->id, $schedule->id]) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Are you sure?')">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">No schedules added yet.</p>
                        @endif
                    </div>
                </div>

                {{-- Add New Schedule --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Add New Schedule</h5>

                        <form method="POST" action="{{ route('assistant.groups.schedules.store', $group->id) }}">
                            @csrf

                            {{-- Day --}}
                            <div class="mb-3">
                                <label class="form-label">Day</label>
                                <select name="day" class="form-select @error('day') is-invalid @enderror">
                                    <option value="" disabled selected>Select Day</option>
                                    @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                        <option value="{{ $day }}" {{ old('day') == $day ? 'selected' : '' }}>
                                            {{ $day }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Start Time --}}
                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="start_at"
                                    class="form-control @error('start_at') is-invalid @enderror"
                                    value="{{ old('start_at') }}">
                                @error('start_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- End Time --}}
                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" name="end_at" class="form-control @error('end_at') is-invalid @enderror"
                                    value="{{ old('end_at') }}">
                                @error('end_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <p class="text-muted small">
                                You cannot add more than one schedule for the same day.
                            </p>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    Add Schedule
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

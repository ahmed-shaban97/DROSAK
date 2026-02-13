@extends('front.layouts.master')

@section('title', 'Create Subscription')

@section('content')
    <div class="pagetitle mb-4">
        <h1>Create Subscription</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Create Subscription</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Add New Subscription</h5>
                        <form method="POST" action="{{ route('assistant.subscriptions.store') }}">
                            @csrf

                            {{-- Students --}}
                            <div class="mb-3">
                                <label for="student_id" class="form-label">Select Student</label>
                                <select name="student_id" id="student_id"
                                    class="form-select @error('student_id') is-invalid @enderror" required>
                                    <option value="">Choose a student</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Groups --}}
                            <div class="mb-3">
                                <label for="group_id" class="form-label">Select Group</label>
                                <select name="group_id" id="group_id"
                                    class="form-select @error('group_id') is-invalid @enderror" required>
                                    <option value="">Choose a group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}" {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('group_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Price --}}
                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" name="price" id="price" value="{{ old('price') }}"
                                    class="form-control @error('price') is-invalid @enderror" placeholder="Enter price" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Dates --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}"
                                        class="form-control @error('start_date') is-invalid @enderror" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}"
                                        class="form-control @error('end_date') is-invalid @enderror" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Save Subscription</button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@extends('front.layouts.master')

@section('title', 'Attach Parent')

@section('content')

    <div class="pagetitle">
        <h1>Attach Parent</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.dashboard') }}">Home</a>
                </li>
                <li class="breadcrumb-item">Students</li>
                <li class="breadcrumb-item active">Attach Parent</li>
            </ol>
        </nav>
    </div>

    <section class="section">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <h5 class="card-title">Attach Existing Parent</h5>

                <form action="{{ route('assistant.students.attach-parent.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            Parent
                        </label>

                        <select name="parent_id" class="form-select" required>
                            <option value="">Choose Parent</option>

                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->user->name }}
                                    @if($parent->user->phone)
                                        - {{ $parent->user->phone }}
                                    @endif
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Student
                        </label>

                        <select name="student_id" class="form-select" required>
                            <option value="">Choose Student</option>

                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->user->name }}

                                    @if($student->parent)
                                        (Current Parent:
                                        {{ $student->parent->user->name }})
                                    @endif
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-link"></i>
                        Attach Parent
                    </button>

                </form>

            </div>
        </div>

    </section>

@endsection

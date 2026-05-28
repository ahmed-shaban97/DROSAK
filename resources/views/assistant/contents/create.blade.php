@extends('front.layouts.master')

@section('title', 'Add Content')

@section('content')

    <div class="pagetitle">
        <h1>Add Content</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('assistant.groups.index') }}">Groups</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ route('assistant.groups.contents.index', $group->id) }}">Contents</a>
                </li>
                <li class="breadcrumb-item active">Add</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">

                        <h5 class="card-title">
                            Add New Content for Group: <strong>{{ $group->name }}</strong>
                        </h5>

                        <form method="POST" action="{{ route('assistant.groups.contents.store', $group->id) }}">
                            @csrf

                            {{-- Title --}}
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}" placeholder="Enter content title">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Type --}}
                            <div class="mb-3">
                                <label class="form-label">Content Type</label>

                                <select id="contentType" name="type"
                                    class="form-select @error('type') is-invalid @enderror">

                                    <option value="" disabled selected>Select content type</option>

                                    @foreach($types as $type)
                                        <option value="{{ $type->value }}" {{ old('type') === $type->value ? 'selected' : '' }}>
                                            {{ $type->value }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- File / Link --}}
                            <div class="mb-3">
                                <label class="form-label">File / Link</label>

                                <input type="url" name="file_path"
                                    class="form-control @error('file_path') is-invalid @enderror"
                                    value="{{ old('file_path') }}" placeholder="https://example.com">

                                @error('file_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    You can add a file link or external URL
                                </small>
                            </div>

                            {{-- Deadline --}}
                            <div class="mb-3">
                                <label class="form-label">Deadline (Only for Assignment / Exam)</label>

                                <input type="datetime-local" id="deadlineInput" name="deadline"
                                    class="form-control @error('deadline') is-invalid @enderror"
                                    value="{{ old('deadline') }}" disabled>

                                @error('deadline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    This field is enabled only for Assignments and Exams
                                </small>
                            </div>

                            {{-- Actions --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('assistant.groups.contents.index', $group->id) }}"
                                    class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Add Content
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- JS --}}
    <script>
        const typeSelect = document.getElementById('contentType');
        const deadlineInput = document.getElementById('deadlineInput');

        function toggleDeadline() {
            const value = typeSelect.value;

            if (value === 'Assignment' || value === 'Exam') {
                deadlineInput.disabled = false;
            } else {
                deadlineInput.disabled = true;
                deadlineInput.value = '';
            }
        }

        typeSelect.addEventListener('change', toggleDeadline);

        // initial state (for old values)
        toggleDeadline();
    </script>

@endsection

@extends('front.layouts.master')

@section('title', 'Add Content')

@section('content')

    <div class="pagetitle">
        <h1>Add Content</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('assistant.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('assistant.groups.index') }}">Groups</a></li>
                <li class="breadcrumb-item"><a
                        href="{{ route('assistant.groups.contents.index', $group->id) }}">Contents</a></li>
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
                                    placeholder="Enter content title" value="{{ old('title') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Type --}}
                            <div class="mb-3">
                                <label class="form-label">Content Type</label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror">
                                    <option value="" disabled {{ old('type') ? '' : 'selected' }}>Select content type
                                    </option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->value }}" {{ old('type') === $type->value ? 'selected' : '' }}>
                                            {{ ucfirst($type->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- File / Link --}}
                            <div class="mb-4">
                                <label class="form-label">File / Link</label>
                                <input type="url" name="file_path"
                                    class="form-control @error('file_path') is-invalid @enderror"
                                    placeholder="https://example.com" value="{{ old('file_path') }}">
                                @error('file_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">You can add a file link or an external URL</small>
                            </div>
                            
                            {{-- Deadline --}}
                            <div class="mb-3">
                                <label class="form-label">Deadline (for Assignment/Exam)</label>
                                <input type="datetime-local" name="deadline" class="form-control @error('deadline') is-invalid @enderror"
                                    value="{{ old('deadline') }}">
                                @error('deadline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Only for Assignments and Exams. Leave empty for Lessons.</small>
                            </div>


                            {{-- Actions --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('assistant.groups.index', $group->id) }}"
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

@endsection

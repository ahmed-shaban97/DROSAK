@extends('front.layouts.master')

@section('title', 'Groups Contents Management')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css?v=' . time()) }}">
@endsection

@section('content')
    <!-- Page Title -->
    <div class="pagetitle mb-5">
        <h1 class="fw-bold">Groups Contents</h1>
        <p class="text-muted fs-5">Manage contents by group</p>
    </div>

    <section class="section">
        <div class="card shadow border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-light border-0 py-4 px-4">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-collection me-2 text-primary"></i>
                    Groups List
                </h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr class="text-muted text-uppercase small">
                                <th class="ps-4">#</th>
                                <th>Group</th>
                                <th>Teacher</th>
                                <th>Students</th>
                                <th class="text-center pe-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($groups as $group)
                                <tr class="content-item">
                                    <td class="ps-4 fw-semibold">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">{{ $group->name }}</div>
                                        <small class="text-muted">ID: {{ $group->id }}</small>
                                    </td>

                                    <td>
                                        <i class="bi bi-person-circle me-1 text-primary"></i>
                                        {{ $group->teacher->user->name }}
                                    </td>

                                    <td>
                                        <span class="badge bg-success-subtle text-success px-3 py-2">
                                            <i class="bi bi-people me-1"></i>
                                            {{ $group->students->count() }}
                                        </span>
                                    </td>

                                    <td class="text-center pe-4">
                                        <a href="{{ route('assistant.groups.contents.index', $group->id) }}"
                                            class="btn btn-sm btn-outline-primary px-3">
                                            <i class="bi bi-card-text me-1"></i>
                                            Manage
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 opacity-50 d-block mb-3"></i>
                                        No groups found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

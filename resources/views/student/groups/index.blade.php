@extends('front.layouts.master')

@section('title', 'My Groups')

@section('styles')
    <style>
        .group-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #fff;
        }

        .group-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .group-teacher {
            font-size: 0.9rem;
            color: #555;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .teacher-img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }

        .schedule-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 0.85rem;
        }

        .schedule-item {
            display: flex;
            justify-content: space-between;
        }

        .days-left {
            font-size: 0.75rem;
            color: #555;
        }

        .btn-disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }
    </style>
@endsection

@section('content')

    <div class="pagetitle mb-4">
        <h1 class="fw-bold">My Groups</h1>
        <p class="text-muted">All groups you are enrolled in</p>
    </div>

    <section class="section">
        <div class="row g-4">

            @forelse($groups as $group)
                @php
                    $subscription = $group->subscriptions()
                        ->where('student_id', auth()->user()->student->id)
                        ->latest('end_date')
                        ->first();

                    $daysLeft = $subscription
                        ? now()->diffInDays($subscription->end_date, false)
                        : 0;
                @endphp

                <div class="col-lg-4 col-md-6">
                    <div class="card group-card">
                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title">{{ $group->name }}</h5>

                            <p class="group-teacher mb-2">
                                @if($group->teacher->user->profile_image)
                                    <img src="{{ asset($group->teacher->user->profile_image) }}" class="teacher-img">
                                @endif
                                {{ $group->teacher->user->name }}
                            </p>

                            <div class="schedule-box mb-3">
                                <strong class="d-block mb-1">Schedule</strong>

                                @forelse($group->schedules as $schedule)
                                    <div class="schedule-item">
                                        <span>{{ $schedule->day }}</span>
                                        <span>
                                            {{ $schedule->start_at->format('H:i') }}
                                            -
                                            {{ $schedule->end_at->format('H:i') }}
                                        </span>
                                    </div>
                                @empty
                                    <small class="text-muted">No schedule set</small>
                                @endforelse
                            </div>

                            @if($subscription && $daysLeft > 0 && $subscription->status->value == 1)
                                @if($daysLeft > 7)
                                    <div class="mb-2">
                                        <span class="badge bg-success">
                                            Active until {{ $subscription->end_date->format('d M, Y') }}
                                        </span>
                                        <small class="days-left">{{ floor($daysLeft) }} days left</small>
                                    </div>
                                @else
                                    <div class="mb-2">
                                        <span class="badge bg-warning">
                                            Ending soon {{ $subscription->end_date->format('d M, Y') }}
                                        </span>
                                        <small class="days-left">{{ floor($daysLeft) }} days left</small>
                                    </div>
                                @endif
                            @else
                                <div class="mb-2">
                                    <span class="badge bg-danger">Subscription expired</span>
                                </div>
                            @endif

                            @if($subscription && $daysLeft > 0 && $subscription->status->value == 1)
                                <a href="{{ route('student.groups.show', $group->id) }}" class="btn btn-primary mt-auto">
                                    View Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @else
                                <button class="btn btn-secondary mt-auto btn-disabled" disabled>
                                    View Details <i class="bi bi-lock ms-1"></i>
                                </button>
                            @endif

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12 text-center text-muted py-5">
                    You are not enrolled in any groups yet.
                </div>
            @endforelse

        </div>
    </section>

@endsection

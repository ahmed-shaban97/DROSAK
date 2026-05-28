@extends('front.layouts.master')

@section('title', 'Notifications')

@section('styles')
    <style>
        .notifications-container {
            max-width: 960px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: #111827;
            margin: 0 0 0.5rem 0;
        }

        .empty-state {
            text-align: center;
            padding: 6rem 1.5rem;
            background: #f9fafb;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
        }

        .empty-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: #eff6ff;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-icon {
            width: 48px;
            height: 48px;
            color: #3b82f6;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.75rem;
        }

        .empty-text {
            color: #6b7280;
            max-width: 480px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .notification-card {
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            margin-bottom: 1.25rem;
            display: flex;
            gap: 1rem;
            transition: all 0.2s ease;
        }

        .notification-card.unread {
            border-left: 4px solid #3b82f6;
            background: #f0f7ff;
        }

        .notification-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-1px);
        }

        .unread-indicator {
            flex-shrink: 0;
            width: 10px;
            height: 10px;
            margin-top: 0.6rem;
            border-radius: 50%;
            background: #3b82f6;
        }

        .notification-body {
            flex: 1;
            min-width: 0;
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.5rem;
            margin-bottom: 0.75rem;
        }

        .notification-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1d4ed8;
            margin: 0;
        }

        .notification-meta {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            font-size: 0.875rem;
            color: #6b7280;
            white-space: nowrap;
        }

        .mark-read-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .mark-read-btn:hover {
            background: #2563eb;
        }

        .mark-read-btn:active {
            background: #1d4ed8;
        }

        .notification-message {
            color: #374151;
            line-height: 1.6;
            font-size: 0.975rem;
        }

        .notification-date {
            font-size: 0.8125rem;
            color: #9ca3af;
            margin-top: 0.5rem;
        }

        @media (max-width: 640px) {
            .notification-card {
                flex-direction: column;
                gap: 1rem;
            }

            .notification-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .notification-meta {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="notifications-container">

        <div class="page-header">
            <h1 class="page-title">Notifications</h1>
        </div>

        @if($notifications->isEmpty())
            <div class="empty-state">
                <div class="empty-icon-wrapper">
                    <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                </div>
                <h3 class="empty-title">No notifications yet</h3>
                <p class="empty-text">
                    When something new happens in your account — new messages, grades, assignments, or updates — you'll see them
                    here.
                </p>
            </div>
        @else
            @foreach($notifications as $notification)
                <div class="notification-card {{ $notification->is_read ? '' : 'unread' }}">

                    @if(!$notification->is_read)
                        <div class="unread-indicator"></div>
                    @endif

                    <div class="notification-body">
                        <div class="notification-header">
                            <h3 class="notification-title">{{ $notification->title }}</h3>

                            <div class="notification-meta">

                                <span>{{ $notification->created_at->diffForHumans() }}</span>

                                {{-- زرار الـ action (View Group / Open Content / etc.) --}}
                                @if($notification->action_url)
                                    <a href="{{ $notification->action_url }}"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                        <span>{{ $notification->action_text }}</span>
                                    </a>
                                @endif

                                {{-- زرار Mark as read --}}
                                @if(!$notification->is_read)
                                    <form action="{{ route('notifications.markRead', $notification->id) }}" method="POST"
                                        style="margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="mark-read-btn">
                                            Mark as read
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </div>

                        <div class="notification-message">
                            {{ $notification->message }}
                        </div>

                        <div class="notification-date">
                            {{ $notification->created_at->format('M d, Y • h:i A') }}
                        </div>
                    </div>
                </div>
            @endforeach

            <div style="margin-top: 2.5rem; text-align: center;">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>
@endsection

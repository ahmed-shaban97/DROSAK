<header id="header" class="header fixed-top d-flex align-items-center shadow-sm">
    <div class="d-flex align-items-center justify-content-between w-100 px-3 px-lg-4">
        <!-- Logo + Sidebar toggle -->
        <div class="d-flex align-items-center gap-3">
            <a href="#" class="logo d-flex align-items-center text-decoration-none">
                <span class="fw-bold fs-4 d-none d-lg-inline">D R O S A K</span>
                <!--
                <img src="{{ asset('front/assets/img/logo.svg') }}" alt="Drosak" class="me-2" style="height: 32px;">
                <span class="fw-bold fs-4 d-none d-lg-inline">Drosak</span>
                -->
            </a>

            <button type="button" class="btn btn-link text-dark toggle-sidebar-btn p-0 fs-4"
                aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <!-- Right side navigation -->
        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center gap-2 gap-lg-3 m-0 p-0 list-unstyled">

                @auth
                                                    @php
    $notifications = auth()->user()->notifications()->latest()->take(5)->get();
    $unreadCount = auth()->user()->unreadNotifications->count();
                                                    @endphp

                                                    <!-- Notifications -->
                                                    <li class="nav-item position-relative">
                                                        <button class="btn btn-link text-dark position-relative p-2 fs-5 border-0 bg-transparent"
                                                            id="notificationDropdownButton" data-bs-toggle="dropdown" aria-expanded="false"
                                                            aria-label="Notifications">
                                                            <i class="bi bi-bell"></i>
                                                            @if ($unreadCount > 0)
                                                                <span class="position-absolute badge rounded-pill bg-danger fs-7 px-2 py-0.5"
                                                                    style="
                                                                                        top: -2px;
                                                                                        right: -9px;
                                                                                        min-width: 1.35rem;
                                                                                        height: 1.35rem;
                                                                                        line-height: .90rem;
                                                                                        font-weight: 500;
                                                                                        transform: none;
                                                                                    "
                                                                    aria-live="polite">
                                                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                                                </span>
                                                            @endif
                                                        </button>

                                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 notification-dropdown">

                                                            <li class="dropdown-header bg-light fw-semibold py-3 px-4 border-bottom">
                                                                Notifications
                                                                @if ($unreadCount > 0)
                                                                    <small class="float-end text-muted">({{ $unreadCount }} unread)</small>
                                                                @endif
                                                            </li>
                                                            @forelse ($notifications as $notification)
                                                                                                                <li class="dropdown-item notification-item {{ !$notification->is_read ? 'unread' : '' }}">
                                                                                                                    <div class="d-flex gap-3 align-items-start">
                                                                                                                        <!-- Icon -->
                                                                                                                        <div class="notif-icon">
                                                                                                                            <i class="bi bi-info-circle"></i>
                                                                                                                        </div>

                                                                                                                        <!-- Content -->
                                                                <div class="flex-grow-1 notif-body">
                                                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                                                        <span class="notif-title">{{ $notification->title }}</span>
                                                                        <small class="text-muted text-nowrap">
                                                                            {{ $notification->created_at->diffForHumans() }}
                                                                        </small>
                                                                    </div>
                                                                                                                    </div>
                                                                                                                </li>
                                                            @empty
                                                                <li class="text-center py-5 text-muted">
                                                                    <i class="bi bi-bell-slash fs-1 mb-2 d-block"></i>
                                                                    No new notifications
                                                                </li>
                                                            @endforelse


                                                            <li class="p-3 border-top bg-light text-center">
                                                                <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-primary w-100">
                                                                    View All Notifications
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <!-- Profile -->
                                                    <li class="nav-item dropdown">
                                                        <a class="nav-link d-flex align-items-center gap-2 py-2 px-1 px-lg-2 text-decoration-none"
                                                            href="#" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User menu">
                                                            <img src="{{ Auth::user()->profile_photo_url ?? asset('front/assets/img/profile-img.jpg') }}"
                                                                alt="Profile" class="rounded-circle shadow-sm object-fit-cover" width="38"
                                                                height="38" loading="lazy">
                                                            <div class="d-none d-md-flex flex-column">
                                                                <span class="fw-medium">{{ Auth::user()->name }}</span>
                                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                                    {{ Auth::user()->role?->label() ?? 'Student' }}
                                                                </small>
                                                            </div>
                                                        </a>

                                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-1">
                                                            <li class="dropdown-header py-3 px-4 bg-light border-bottom">
                                                                <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                                                                <small class="text-muted">{{ Auth::user()->email }}</small>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item py-2 px-4" href="{{ route('profile') }}">
                                                                    <i class="bi bi-person me-2"></i> My Profile
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <hr class="dropdown-divider m-0">
                                                            </li>
                                                            <li>
                                                                <form method="POST" action="{{ route('logout') }}">
                                                                    @csrf
                                                                    <button type="submit" class="dropdown-item py-2 px-4 text-danger">
                                                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        </ul>
                                                    </li>
                @else
                    <!-- Not logged in -->
                    <li>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3">
                            Login
                        </a>
                    </li>
                @endauth

            </ul>
        </nav>
    </div>
</header>

<style>
    /* تحسين Scrollbar للـNotifications */
    .notification-dropdown::-webkit-scrollbar {
        width: 6px;
    }

    .notification-dropdown::-webkit-scrollbar-thumb {
        background-color: #888;
        border-radius: 3px;
    }

    .notification-dropdown::-webkit-scrollbar-track {
        background-color: #f1f1f1;
    }
    .notification-dropdown {
    width: 340px;
    max-width: calc(100vw - 24px);
    max-height: 420px;
    overflow-x: hidden;
    overflow-y: auto;
}

.notification-dropdown .notification-item {
    white-space: normal;
}

.notif-body {
    min-width: 0;
}

.notif-message {
    overflow-wrap: anywhere;
}

    /* Responsive للهواتف */
    @media (max-width: 576px) {
        .header-nav .d-flex {
            flex-direction: column;
            gap: 0.5rem;
        }
    }

    /* Notification Item */
    .notification-item {
        padding: 12px 16px;
        transition: background 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .notification-item:hover {
        background: #f8f9fa;
    }

    /* Unread */
    .notification-item.unread {
        background: #f5f9ff;
        border-left: 4px solid #0d6efd;
    }

    /* Icon */
    .notif-icon {
        width: 36px;
        height: 36px;
        background: #e9f2ff;
        color: #0d6efd;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Title */
    .notif-title {
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Message */
    .notif-message {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 2px;
    }
</style>

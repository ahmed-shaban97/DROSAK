<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        @php
$role = Auth::user()->role->label();
$prefix = $role . '.';
        @endphp

        <!-- Common for all roles -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route($prefix . 'dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('profile') }}">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>
        </li>

        @if ($role === 'assistant')
            <!-- Assistant Specific -->

            <li class="nav-heading">Management</li>

            <!-- Groups -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#groups-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-people-fill"></i>
                    <span>Groups</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="groups-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('assistant.groups.index') }}">
                            <i class="bi bi-circle"></i><span>All Groups</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('assistant.groups.create') }}">
                            <i class="bi bi-circle"></i><span>New Group</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Schedules -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#schedules-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-calendar-event"></i>
                    <span>Schedules</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="schedules-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('assistant.groups.schedules.all') }}">
                            <i class="bi bi-circle"></i><span>All Schedules</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('assistant.groups.schedules.today') }}">
                            <i class="bi bi-circle"></i><span>Today</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Students -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#students-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>Students</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="students-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('assistant.students.index') }}">
                            <i class="bi bi-circle"></i><span>All Students</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('assistant.students.create') }}">
                            <i class="bi bi-circle"></i><span>New Student</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('assistant.students.attach') }}">
                            <i class="bi bi-link-45deg"></i>
                            <span>Attach Existing Student</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('assistant.parents.create') }}">
                            <i class="bi bi-circle"></i><span>New Parent</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Contents -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#contents-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-folder-fill"></i>
                    <span>Contents</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="contents-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('assistant.groups.contents.groups_index') }}">
                            <i class="bi bi-circle"></i><span>All Contents</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Subscriptions -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#subscriptions-nav" data-bs-toggle="collapse"
                    href="#">
                    <i class="bi bi-journal-check"></i>
                    <span>Subscriptions</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="subscriptions-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('assistant.subscriptions.index') }}">
                            <i class="bi bi-circle"></i><span>All Subscriptions</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('assistant.subscriptions.create') }}">
                            <i class="bi bi-circle"></i><span>New Subscription</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Payments -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#payments-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-currency-dollar"></i>
                    <span>Payments</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="payments-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('assistant.payments.index') }}">
                            <i class="bi bi-circle"></i><span>All Payments</span>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Activity Logs -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('activity-logs.index') }}">
                    <i class="bi bi-activity"></i>
                    <span>Activity Logs</span>
                </a>
            </li>
        @endif

@if ($role === 'student')
    <!-- Student Specific -->

    <li class="nav-heading">My Learning</li>

    <!-- My Groups -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('student.groups.index') }}">
            <i class="bi bi-people-fill"></i>
            <span>My Groups</span>
        </a>
    </li>

    <!-- Subscriptions & Payments -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('student.subscriptions.index') }}">
            <i class="bi bi-journal-check"></i>
            <span>My Subscriptions</span>
        </a>
    </li>
@endif
@if ($role === 'teacher')
    <!-- Teacher Specific -->
    <li class="nav-heading">Management</li>

    <!-- Assistants -->
    <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#assistants-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-badge-fill"></i>
            <span>Assistants</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="assistants-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('teacher.assistants.index') }}">
                    <i class="bi bi-circle"></i><span>All Assistants</span>
                </a>
            </li>
            <li>
                <a href="{{ route('teacher.assistants.create') }}">
                    <i class="bi bi-circle"></i><span>New Assistant</span>
                </a>
            </li>
        </ul>
                    <!-- Activity Logs -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('activity-logs.index') }}">
                            <i class="bi bi-activity"></i>
                            <span>Activity Logs</span>
                        </a>
                    </li>
    </li>
@endif


    </ul>

</aside>

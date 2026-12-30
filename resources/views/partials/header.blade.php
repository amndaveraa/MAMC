<header class="mamc-header">

    <div class="d-flex align-items-center gap-3">

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Toggle navigation"
            aria-controls="mamcSidebar"
            aria-expanded="false">

            <i class="bi bi-list"></i>

        </button>

        <h2 class="header-title">
            @yield('page-title', 'Dashboard')
        </h2>

    </div>

    @php($unread = rescue(fn () => auth()->user()->unreadNotifications()->count(), 0, false))
    <a href="{{ route('notifications') }}" class="btn btn-light position-relative ms-auto me-3" aria-label="Notifications, {{ $unread }} unread">
        <i class="bi bi-bell" aria-hidden="true"></i>
        @if ($unread)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unread }}</span>
        @endif
    </a>

    <div class="header-user">

        <div class="user-avatar">
            {{ \Illuminate\Support\Str::upper(
                \Illuminate\Support\Str::substr(
                    auth()->user()->name,
                    0,
                    1
                )
            ) }}
        </div>

        <div class="header-user-details">

            <div class="user-name">
                {{ auth()->user()->name }}
            </div>

            <div class="user-role">
                {{ auth()->user()->isAdmin()
                    ? 'CODL Administrator'
                    : 'Developer' }}
            </div>

        </div>

    </div>

</header>

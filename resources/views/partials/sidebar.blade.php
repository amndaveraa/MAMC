@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();

    $dashboardRoute = $isAdmin
        ? 'admin.dashboard'
        : 'developer.dashboard';

    $portalName = $isAdmin
        ? 'CODL Admin Portal'
        : 'Developer Portal';
@endphp

<aside class="mamc-sidebar" id="mamcSidebar">

    <a href="{{ route($dashboardRoute) }}" class="sidebar-brand">

        <div class="brand-icon">M</div>

        <div>
            <div class="brand-name">MAMC</div>

            <div class="brand-subtitle">
                {{ $portalName }}
            </div>
        </div>

    </a>

    <nav class="sidebar-navigation" aria-label="Main navigation">

        <div class="sidebar-section-title">
            Workspace
        </div>

        <a href="{{ route($dashboardRoute) }}"
           class="sidebar-link
           {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}"
           @if(request()->routeIs($dashboardRoute))
               aria-current="page"
           @endif>

            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>

        </a>

        @if ($isAdmin)

            <div class="sidebar-section-title mt-4">
                Application Management
            </div>

            <button type="button"
                    class="sidebar-link disabled"
                    disabled>

                <i class="bi bi-folder2-open"></i>
                <span>All Applications</span>

            </button>

            <button type="button"
                    class="sidebar-link disabled"
                    disabled>

                <i class="bi bi-hourglass-split"></i>
                <span>Pending Review</span>

            </button>

            <button type="button"
                    class="sidebar-link disabled"
                    disabled>

                <i class="bi bi-clipboard-check"></i>
                <span>Academic Review</span>

            </button>

            <button type="button"
                    class="sidebar-link disabled"
                    disabled>

                <i class="bi bi-patch-check"></i>
                <span>Approval Management</span>

            </button>

            <div class="sidebar-section-title mt-4">
                Reports
            </div>

            <button type="button"
                    class="sidebar-link disabled"
                    disabled>

                <i class="bi bi-bar-chart"></i>
                <span>Reports</span>

            </button>

        @else

            <div class="sidebar-section-title mt-4">
                Applications
            </div>

            <a href="{{ route('developer.applications.select-category') }}"
   class="sidebar-link
   {{ request()->routeIs(
       'developer.applications.select-category',
       'developer.applications.create'
   ) ? 'active' : '' }}">

    <i class="bi bi-file-earmark-plus"></i>

    <span>New Application</span>

</a>

            <button type="button"
                    class="sidebar-link disabled"
                    disabled>

                <i class="bi bi-folder2-open"></i>
                <span>My Applications</span>

            </button>

            <button type="button"
                    class="sidebar-link disabled"
                    disabled>

                <i class="bi bi-clock-history"></i>
                <span>Application History</span>

            </button>

        @endif

        <div class="sidebar-section-title mt-4">
            Account
        </div>

        <button type="button"
                class="sidebar-link disabled"
                disabled>

            <i class="bi bi-person-circle"></i>
            <span>My Profile</span>

        </button>

    </nav>

    <div class="sidebar-footer">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="sidebar-link sidebar-logout mb-0">

                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>

            </button>

        </form>

    </div>

</aside>

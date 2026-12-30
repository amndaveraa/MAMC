@php
    $user = auth()->user();
    $isAdmin = $user->isCodlAdmin();

    $dashboardRoute = $isAdmin
        ? 'admin.reviews.index'
        : 'developer.applications.index';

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
           {{ request()->routeIs($dashboardRoute) && ! request('status') ? 'active' : '' }}"
           @if(request()->routeIs($dashboardRoute))
               aria-current="page"
           @endif>

            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>

        </a>

        @if ($isAdmin)
            <div class="sidebar-section-title mt-4">Application Management</div>
            <a href="{{ route('admin.reviews.index', ['status' => 'pending_review']) }}" class="sidebar-link {{ request('status') === 'pending_review' ? 'active' : '' }}">
                <i class="bi bi-hourglass-split"></i>
                <span>Pending Review</span>
            </a>
<a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}" class="sidebar-link {{ request('status') === 'approved' ? 'active' : '' }}">
                <i class="bi bi-patch-check"></i>
                <span>Approved</span>
            </a>
<a href="{{ route('history') }}" class="sidebar-link {{ request()->routeIs('history') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i>
                <span>Review History</span>
            </a>
<a href="{{ route('reports') }}" class="sidebar-link {{ request()->routeIs('reports') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i>
                <span>Reports</span>
            </a>
        @else
            <div class="sidebar-section-title mt-4">Applications</div>
            <a href="{{ route('developer.applications.select-category') }}" class="sidebar-link {{ request()->routeIs('developer.applications.select-category', 'developer.applications.create') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-plus"></i>
                <span>New Application</span>
            </a>
<a href="{{ route('history') }}" class="sidebar-link {{ request()->routeIs('history') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Application History</span>
            </a>
        @endif

        <div class="sidebar-section-title mt-4">Account</div>
        <a href="{{ route('profile') }}" class="sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>
                <span>My Profile</span>
            </a>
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

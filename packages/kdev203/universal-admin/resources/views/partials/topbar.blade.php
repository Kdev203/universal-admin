@php
    $uaUser = auth(config('universal-admin.guard'))->user();
    $uaName = $uaUser->name ?? 'Admin';
    $uaUnread = 0;

    try {
        if ($uaUser && method_exists($uaUser, 'unreadNotifications')) {
            $uaUnread = $uaUser->unreadNotifications()->count();
        }
    } catch (\Throwable $e) {
        // notifications table abhi bani nahi (migrate baaki hai) to bell 0 dikhayegi
    }
@endphp
<header class="ua-topbar">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-icon d-lg-none" type="button" data-ua-toggle="sidebar" aria-label="Toggle sidebar">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="ua-search d-none d-md-block">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control" placeholder="Search...">
        </div>
    </div>

    <div class="d-flex align-items-center gap-1">
        <button class="btn btn-icon" type="button" id="uaThemeToggle" aria-label="Toggle theme">
            <i class="bi bi-moon-stars" data-ua-theme-icon></i>
        </button>

        <div class="dropdown">
            <button class="btn btn-icon position-relative" type="button" id="uaBell"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                    data-feed="{{ route('universal-admin.notifications.feed', [], false) }}"
                    data-read-all="{{ route('universal-admin.notifications.read-all', [], false) }}"
                    aria-label="Notifications">
                <i class="bi bi-bell"></i>
                <span class="ua-bell-badge {{ $uaUnread > 0 ? '' : 'd-none' }}" id="uaBellCount">{{ $uaUnread > 99 ? '99+' : $uaUnread }}</span>
            </button>

            <div class="dropdown-menu dropdown-menu-end ua-notif-menu p-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <span class="fw-semibold">Notifications</span>
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="uaReadAll">
                        Mark all as read
                    </button>
                </div>

                <div class="ua-notif-list" id="uaNotifList">
                    <div class="text-center text-body-secondary small py-4">Loading...</div>
                </div>

                @can('notifications.view')
                    <a href="{{ route('universal-admin.notifications.index') }}"
                       class="d-block text-center small py-2 border-top text-decoration-none">
                        View all notifications
                    </a>
                @endcan
            </div>
        </div>

        <div class="dropdown ms-2">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none ua-user" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="ua-avatar">{{ strtoupper(substr($uaName, 0, 1)) }}</span>
                <span class="d-none d-sm-block lh-sm">
                    <span class="d-block fw-semibold small">{{ $uaName }}</span>
                    <span class="d-block text-body-secondary ua-xs">Administrator</span>
                </span>
                <i class="bi bi-chevron-down small text-body-secondary"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                @can('settings.view')
                    <li>
                        <a class="dropdown-item" href="{{ route('universal-admin.settings.edit') }}">
                            <i class="bi bi-gear me-2"></i>Settings
                        </a>
                    </li>
                @endcan
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('universal-admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
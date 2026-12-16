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

        <button class="btn btn-icon position-relative" type="button" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                <span class="visually-hidden">New alerts</span>
            </span>
        </button>

        <div class="dropdown ms-2">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none ua-user" data-bs-toggle="dropdown" aria-expanded="false">
                @php($name = auth(config('universal-admin.guard'))->user()->name ?? 'Admin')
                <span class="ua-avatar">{{ strtoupper(substr($name, 0, 1)) }}</span>
                <span class="d-none d-sm-block lh-sm">
                    <span class="d-block fw-semibold small">{{ $name }}</span>
                    <span class="d-block text-body-secondary ua-xs">Administrator</span>
                </span>
                <i class="bi bi-chevron-down small text-body-secondary"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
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
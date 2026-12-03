<aside class="sidebar" id="sidebar" aria-label="Primary navigation">
    <a class="brand" href="<?= routeUrl('dashboard') ?>">
        <span class="brand-icon"><i class="bi bi-fuel-pump-fill"></i></span>
        <span>Fuel<span class="brand-accent">Pro</span></span>
    </a>

    <div class="sidebar-label">Workspace</div>
    <nav class="sidebar-nav" aria-label="Main navigation">
        <a href="<?= routeUrl('dashboard') ?>" class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" <?= ($active ?? '') === 'dashboard' ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
        </a>
        <a href="<?= routeUrl('dispensing') ?>" class="<?= ($active ?? '') === 'dispensing' ? 'active' : '' ?>" <?= ($active ?? '') === 'dispensing' ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-droplet-fill"></i><span>Fuel Dispensing</span>
        </a>
        <a href="<?= routeUrl('deliveries') ?>" class="<?= ($active ?? '') === 'deliveries' ? 'active' : '' ?>" <?= ($active ?? '') === 'deliveries' ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-truck"></i><span>Fuel Deliveries</span>
        </a>
        <a href="<?= routeUrl('suppliers') ?>" class="<?= ($active ?? '') === 'suppliers' ? 'active' : '' ?>" <?= ($active ?? '') === 'suppliers' ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-building"></i><span>Suppliers</span>
        </a>
        <a href="<?= routeUrl('vehicles') ?>" class="<?= ($active ?? '') === 'vehicles' ? 'active' : '' ?>" <?= ($active ?? '') === 'vehicles' ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-car-front-fill"></i><span>Vehicles</span>
        </a>
        <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
            <a href="<?= routeUrl('fuel-types') ?>" class="<?= ($active ?? '') === 'fuel-types' ? 'active' : '' ?>" <?= ($active ?? '') === 'fuel-types' ? 'aria-current="page"' : '' ?>>
                <i class="bi bi-shield-check"></i><span>Fuel Types</span>
            </a>
            <a href="<?= routeUrl('staff') ?>" class="<?= ($active ?? '') === 'staff' ? 'active' : '' ?>" <?= ($active ?? '') === 'staff' ? 'aria-current="page"' : '' ?>>
                <i class="bi bi-people-fill"></i><span>Staff Accounts</span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="station-status">
            <span class="status-dot"></span>
            <div>
                <strong>Station Online</strong>
                <small>Inventory tracking active</small>
            </div>
        </div>
    </div>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="workspace">
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn icon-button d-lg-none" type="button" id="menuButton" aria-label="Open navigation" aria-controls="sidebar" aria-expanded="false">
                <i class="bi bi-list fs-4"></i>
            </button>
            <div>
                <div class="topbar-title"><?= e($title ?? APP_NAME) ?></div>
                <div class="topbar-date"><?= date('l, F d, Y') ?></div>
            </div>
        </div>

        <div class="dropdown">
            <button class="user-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar"><?= e(strtoupper(substr($currentUser['name'] ?? 'U', 0, 1))) ?></span>
                <span class="d-none d-sm-block text-start">
                    <strong><?= e($currentUser['name'] ?? 'User') ?></strong>
                    <small><?= e(ucfirst($currentUser['role'] ?? 'staff')) ?></small>
                </span>
                <i class="bi bi-chevron-down ms-2"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><h6 class="dropdown-header"><?= e($currentUser['email'] ?? '') ?></h6></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="post" action="<?= routeUrl('logout') ?>">
                        <?= csrf_field() ?>
                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <main class="main-content" id="mainContent" tabindex="-1">
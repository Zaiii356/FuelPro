<div class="page-header">
    <div>
        <span class="eyebrow">ACCESS CONTROL</span>
        <h1 class="page-title">Staff accounts</h1>
        <p>Create staff logins, edit their details, status, and passwords, and remove accounts that are no longer needed.</p>
    </div>
    <a href="<?= routeUrl('staff/create') ?>" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Add staff account</a>
</div>

<div class="panel">
    <?php
    $toolbar = [
        'route' => 'staff',
        'tableId' => 'staffTable',
        'searchLabel' => 'Search accounts',
        'searchPlaceholder' => 'Name or email',
        'filterLabel' => 'Role',
        'filterAll' => 'All roles',
    ];
    require VIEW_PATH . '/list_toolbar_view.php';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-datatable" id="staffTable" data-empty="No accounts found. Add a staff account or adjust the filters.">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end no-sort">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($records as $account): ?>
                    <?php
                    $isSelf = (int) $account['id'] === (int) ($currentUser['id'] ?? 0);
                    $isStaff = $account['role'] === 'staff';
                    ?>
                    <tr>
                        <td>
                            <strong><?= e($account['name']) ?></strong>
                            <?php if ($isSelf): ?><span class="soft-badge ms-1">You</span><?php endif; ?>
                        </td>
                        <td><?= e($account['email']) ?></td>
                        <td><span class="soft-badge"><?= e(ucfirst($account['role'])) ?></span></td>
                        <td>
                            <span class="status-badge <?= $account['is_active'] ? 'success' : 'secondary' ?>"><i class="bi bi-circle-fill"></i><?= $account['is_active'] ? 'Active' : 'Inactive' ?></span>
                        </td>
                        <td class="text-end">
                            <?php if ($isStaff || $isSelf): ?>
                                <a href="<?= routeUrl('staff/edit', ['id' => $account['id']]) ?>" class="btn icon-button btn-sm" title="Edit staff account"><i class="bi bi-pencil"></i></a>
                            <?php endif; ?>
                            <?php if ($isStaff && !$isSelf): ?>
                                <form method="post" action="<?= routeUrl('staff/delete', ['id' => $account['id']]) ?>" class="d-inline" data-confirm="Delete staff account <?= e($account['name']) ?>? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn icon-button btn-sm text-danger" title="Delete staff account"><i class="bi bi-trash3"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
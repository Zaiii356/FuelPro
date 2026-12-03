<div class="page-header">
    <div>
        <span class="eyebrow">PROCUREMENT</span>
        <h1 class="page-title">Suppliers</h1>
        <p>Keep the list of companies that deliver fuel to the station.</p>
    </div>
    <a href="<?= routeUrl('suppliers/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add supplier</a>
</div>

<div class="panel">
    <?php
    $toolbar = [
        'route' => 'suppliers',
        'tableId' => 'supplierTable',
        'searchLabel' => 'Search suppliers',
        'searchPlaceholder' => 'Name, contact number, or address',
    ];
    require VIEW_PATH . '/list_toolbar_view.php';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-datatable" id="supplierTable" data-empty="No suppliers found. Add a supplier or adjust the search.">
            <thead><tr><th>Supplier</th><th>Contact number</th><th>Address</th><th class="text-end">Deliveries</th><th class="text-end no-sort">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($records as $supplier): ?>
                    <tr>
                        <td><strong><?= e($supplier['name']) ?></strong></td>
                        <td><?= e($supplier['contact_number'] ?? '—') ?></td>
                        <td><?= e($supplier['address'] ?? '—') ?></td>
                        <td class="text-end"><span class="soft-badge"><?= e($supplier['delivery_count']) ?></span></td>
                        <td class="text-end">
                            <a href="<?= routeUrl('suppliers/edit', ['id' => $supplier['id']]) ?>" class="btn icon-button btn-sm" title="Edit supplier"><i class="bi bi-pencil"></i></a>
                            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                                <form method="post" action="<?= routeUrl('suppliers/delete', ['id' => $supplier['id']]) ?>" class="d-inline" data-confirm="Delete supplier <?= e($supplier['name']) ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn icon-button btn-sm text-danger" title="Delete supplier"><i class="bi bi-trash3"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

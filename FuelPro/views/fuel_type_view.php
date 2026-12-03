<div class="page-header">
    <div>
        <span class="eyebrow">INVENTORY SETUP</span>
        <h1 class="page-title">Fuel types</h1>
        <p>Manage fuel grades, selling prices, tank capacities, and reorder levels.</p>
    </div>
    <a href="<?= routeUrl('fuel-types/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add fuel type</a>
</div>

<div class="panel">
    <?php
    $toolbar = [
        'route' => 'fuel-types',
        'tableId' => 'fuelTypeTable',
        'searchLabel' => 'Search fuel types',
        'searchPlaceholder' => 'Fuel name or grade',
        'filterLabel' => 'Stock status',
        'filterAll' => 'All statuses',
    ];
    require VIEW_PATH . '/list_toolbar_view.php';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-datatable" id="fuelTypeTable" data-empty="No fuel types found. Add a fuel type or adjust the filters.">
            <thead>
                <tr><th>Fuel</th><th>Price per liter</th><th>Available stock</th><th>Tank capacity</th><th>Status</th><th class="text-end no-sort">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($records as $fuel): ?>
                    <?php $isLow = (bool) $fuel['is_low']; ?>
                    <tr>
                        <td>
                            <div class="fuel-name-cell"><span class="fuel-symbol"><i class="bi bi-droplet-fill"></i></span><div><strong><?= e($fuel['name']) ?></strong><small class="d-block text-muted"><?= e($fuel['grade']) ?></small></div></div>
                        </td>
                        <td data-order="<?= e($fuel['unit_price']) ?>"><strong><?= money($fuel['unit_price']) ?></strong><small class="d-block text-muted">per liter</small></td>
                        <td data-order="<?= e($fuel['liters_available']) ?>"><strong><?= liters($fuel['liters_available']) ?></strong><small class="d-block text-muted">Reorder: <?= liters($fuel['reorder_level']) ?></small></td>
                        <td data-order="<?= e($fuel['capacity_liters']) ?>"><?= liters($fuel['capacity_liters']) ?></td>
                        <td><span class="status-badge <?= $isLow ? 'danger' : 'success' ?>"><i class="bi bi-circle-fill"></i><?= $isLow ? 'Low stock' : 'Healthy' ?></span></td>
                        <td class="text-end">
                            <a href="<?= routeUrl('fuel-types/edit', ['id' => $fuel['id']]) ?>" class="btn icon-button btn-sm" title="Edit fuel type"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= routeUrl('fuel-types/delete', ['id' => $fuel['id']]) ?>" class="d-inline" data-confirm="Delete fuel type <?= e($fuel['name']) ?>? This cannot be undone.">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn icon-button btn-sm text-danger" title="Delete fuel type"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

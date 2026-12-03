<div class="page-header">
    <div>
        <span class="eyebrow">STOCK REPLENISHMENT</span>
        <h1 class="page-title">Fuel deliveries</h1>
        <p>Record incoming fuel and keep station inventory accurate. Deleting a delivery is blocked if it would make stock negative.</p>
    </div>
    <a href="<?= routeUrl('deliveries/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Record delivery</a>
</div>

<div class="panel">
    <?php
    $toolbar = [
        'route' => 'deliveries',
        'tableId' => 'deliveryTable',
        'searchLabel' => 'Search deliveries',
        'searchPlaceholder' => 'Supplier, fuel name, or notes',
        'filterLabel' => 'Fuel type',
        'filterAll' => 'All fuel types',
    ];
    require VIEW_PATH . '/list_toolbar_view.php';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-datatable" id="deliveryTable" data-empty="No deliveries found. Record a delivery or adjust the filters.">
            <thead><tr><th>Delivery date</th><th>Supplier</th><th>Fuel</th><th class="text-end">Liters</th><th class="text-end">Cost/L</th><th class="text-end">Total cost</th><th>Received by</th><th class="text-end no-sort">Action</th></tr></thead>
            <tbody>
                <?php foreach ($records as $delivery): ?>
                    <tr>
                        <td data-order="<?= e($delivery['delivered_at']) ?>"><strong><?= formatDate($delivery['delivered_at']) ?></strong><small class="d-block text-muted"><?= date('h:i A', strtotime($delivery['delivered_at'])) ?></small></td>
                        <td><strong><?= e($delivery['supplier_name']) ?></strong><?php if (!empty($delivery['notes'])): ?><small class="d-block text-muted text-truncate" style="max-width: 180px"><?= e($delivery['notes']) ?></small><?php endif; ?></td>
                        <td><span class="fuel-label"><i class="bi bi-droplet-fill"></i><?= e($delivery['fuel_name']) ?></span></td>
                        <td class="text-end fw-semibold" data-order="<?= e($delivery['liters']) ?>"><?= liters($delivery['liters']) ?></td>
                        <td class="text-end" data-order="<?= e($delivery['cost_per_liter']) ?>"><?= money($delivery['cost_per_liter']) ?></td>
                        <td class="text-end fw-semibold" data-order="<?= e($delivery['total_cost']) ?>"><?= money($delivery['total_cost']) ?></td>
                        <td><small><?= e($delivery['recorded_by_name']) ?></small></td>
                        <td class="text-end">
                            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                                <form method="post" action="<?= routeUrl('deliveries/delete', ['id' => $delivery['id']]) ?>" class="d-inline" data-confirm="Delete this delivery? Inventory will be recalculated.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn icon-button btn-sm text-danger" title="Delete delivery"><i class="bi bi-trash3"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

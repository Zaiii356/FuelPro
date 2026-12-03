<div class="page-header">
    <div>
        <span class="eyebrow">FLEET MANAGEMENT</span>
        <h1 class="page-title">Vehicles</h1>
        <p>Register vehicles, maintain owner details, and control fueling eligibility.</p>
    </div>
    <a href="<?= routeUrl('vehicles/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add vehicle</a>
</div>

<div class="panel">
    <?php
    $toolbar = [
        'route' => 'vehicles',
        'tableId' => 'vehicleTable',
        'searchLabel' => 'Search vehicles',
        'searchPlaceholder' => 'Plate number, owner, model, or type',
        'filterLabel' => 'Status',
        'filterAll' => 'All statuses',
    ];
    require VIEW_PATH . '/list_toolbar_view.php';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-datatable" id="vehicleTable" data-empty="No vehicles found. Try changing the filters or register a new vehicle.">
            <thead><tr><th>Plate number</th><th>Owner</th><th>Vehicle</th><th>Type</th><th>Status</th><th class="text-end no-sort">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($records as $vehicle): ?>
                    <tr>
                        <td><span class="plate-number"><?= e($vehicle['plate_number']) ?></span></td>
                        <td><strong><?= e($vehicle['owner_name']) ?></strong></td>
                        <td><?= e($vehicle['vehicle_model']) ?></td>
                        <td><span class="soft-badge"><?= e($vehicle['vehicle_type']) ?></span></td>
                        <td><span class="status-badge <?= $vehicle['status'] === 'Active' ? 'success' : ($vehicle['status'] === 'Maintenance' ? 'warning' : 'secondary') ?>"><i class="bi bi-circle-fill"></i><?= e($vehicle['status']) ?></span></td>
                        <td class="text-end">
                            <a href="<?= routeUrl('vehicles/edit', ['id' => $vehicle['id']]) ?>" class="btn icon-button btn-sm" title="Edit vehicle"><i class="bi bi-pencil"></i></a>
                            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                                <form method="post" action="<?= routeUrl('vehicles/delete', ['id' => $vehicle['id']]) ?>" class="d-inline" data-confirm="Delete vehicle <?= e($vehicle['plate_number']) ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn icon-button btn-sm text-danger" title="Delete vehicle"><i class="bi bi-trash3"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

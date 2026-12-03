<div class="page-header">
    <div>
        <span class="eyebrow">SALES & DISPENSING</span>
        <h1 class="page-title">Fuel dispensing</h1>
        <p>Track fuel issued to vehicles, available stock, and transaction value. Unit prices are saved with each transaction.</p>
    </div>
    <a href="<?= routeUrl('dispensing/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New dispensing</a>
</div>

<div class="panel">
    <?php
    $toolbar = [
        'route' => 'dispensing',
        'tableId' => 'dispensingTable',
        'searchLabel' => 'Search transactions',
        'searchPlaceholder' => 'Reference, plate number, owner, or fuel',
        'filterLabel' => 'Fuel type',
        'filterAll' => 'All fuel types',
    ];
    require VIEW_PATH . '/list_toolbar_view.php';
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-datatable" id="dispensingTable" data-empty="No transactions found. Record a dispensing transaction or adjust the filters.">
            <thead><tr><th>Reference</th><th>Date & time</th><th>Vehicle</th><th>Fuel</th><th class="text-end">Liters</th><th class="text-end">Unit price</th><th class="text-end">Amount</th><th>Recorded by</th><th class="text-end no-sort">Action</th></tr></thead>
            <tbody>
                <?php foreach ($records as $transaction): ?>
                    <tr>
                        <td><span class="reference"><?= e($transaction['reference_no']) ?></span></td>
                        <td data-order="<?= e($transaction['dispensed_at']) ?>"><strong><?= formatDate($transaction['dispensed_at']) ?></strong><small class="d-block text-muted"><?= date('h:i A', strtotime($transaction['dispensed_at'])) ?></small></td>
                        <td><strong><?= e($transaction['plate_number']) ?></strong><small class="d-block text-muted"><?= e($transaction['owner_name']) ?></small></td>
                        <td><span class="fuel-label"><i class="bi bi-droplet-fill"></i><?= e($transaction['fuel_name']) ?></span></td>
                        <td class="text-end fw-semibold" data-order="<?= e($transaction['liters']) ?>"><?= liters($transaction['liters']) ?></td>
                        <td class="text-end" data-order="<?= e($transaction['unit_price']) ?>"><?= money($transaction['unit_price']) ?></td>
                        <td class="text-end fw-semibold text-success" data-order="<?= e($transaction['amount']) ?>"><?= money($transaction['amount']) ?></td>
                        <td><small><?= e($transaction['recorded_by_name']) ?></small></td>
                        <td class="text-end">
                            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                                <form method="post" action="<?= routeUrl('dispensing/delete', ['id' => $transaction['id']]) ?>" class="d-inline" data-confirm="Delete transaction <?= e($transaction['reference_no']) ?>? Inventory will be restored.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn icon-button btn-sm text-danger" title="Delete transaction"><i class="bi bi-trash3"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

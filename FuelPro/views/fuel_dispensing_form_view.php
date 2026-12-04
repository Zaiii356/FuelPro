<div class="page-header">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= routeUrl('dispensing') ?>">Fuel dispensing</a></li><li class="breadcrumb-item active">New transaction</li></ol></nav>
        <h1 class="page-title">Record fuel dispensing</h1>
        <p>Select a vehicle and fuel type, then enter the quantity issued.</p>
    </div>
    <a href="<?= routeUrl('dispensing') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to list</a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-10">
        <div class="panel form-panel">
            <div class="panel-header">
                <div><h2>Transaction details</h2><p>Stock and selling price are verified on the server.</p></div>
                <span class="soft-badge"><i class="bi bi-receipt me-1"></i>New sale</span>
            </div>
            <div class="panel-body">
                <?php require VIEW_PATH . '/form_errors_view.php'; ?>

                <?php if ($fuelTypes === [] || $vehicles === []): ?>
                    <div class="empty-state">
                        <i class="bi bi-fuel-pump"></i>
                        <h3>Dispensing is not ready</h3>
                        <p>At least one fuel type and one active vehicle are required.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <?php if (($currentUser['role'] ?? '') === 'admin' && $fuelTypes === []): ?><a href="<?= routeUrl('fuel-types/create') ?>" class="btn btn-primary btn-sm">Add fuel type</a><?php endif; ?>
                            <?php if ($vehicles === []): ?><a href="<?= routeUrl('vehicles/create') ?>" class="btn btn-primary btn-sm">Add vehicle</a><?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <form method="post" action="<?= routeUrl('dispensing/create') ?>" class="needs-validation row g-4" id="dispensingForm" novalidate>
                        <?= csrf_field() ?>
                        <div class="col-md-6">
                            <label for="fuel_type_id" class="form-label">Fuel type *</label>
                            <select class="form-select <?= isset($errors['fuel_type_id']) ? 'is-invalid' : '' ?>" id="fuel_type_id" name="fuel_type_id" required>
                                <option value="">Select fuel</option>
                                <?php foreach ($fuelTypes as $fuel): ?>
                                    <option value="<?= $fuel['id'] ?>" data-price="<?= $fuel['unit_price'] ?>" data-stock="<?= $fuel['liters_available'] ?>" <?= (float) $fuel['liters_available'] <= 0 ? 'disabled' : '' ?> <?= (string) $old['fuel_type_id'] === (string) $fuel['id'] ? 'selected' : '' ?>>
                                        <?= e($fuel['name']) ?> — <?= liters($fuel['liters_available']) ?> available
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_id" class="form-label">Vehicle *</label>
                            <select class="form-select <?= isset($errors['vehicle_id']) ? 'is-invalid' : '' ?>" id="vehicle_id" name="vehicle_id" data-searchable="Search plate number, owner or model" data-search-empty="No active vehicle matches that search." required>
                                <option value="">Select active vehicle</option>
                                <?php foreach ($vehicles as $vehicle): ?>
                                    <option value="<?= $vehicle['id'] ?>" data-plate="<?= e($vehicle['plate_number']) ?>" <?= (string) $old['vehicle_id'] === (string) $vehicle['id'] ? 'selected' : '' ?>>
                                        <?= e($vehicle['plate_number']) ?> — <?= e($vehicle['owner_name']) ?> (<?= e($vehicle['vehicle_model']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="liters" class="form-label">Quantity (L) *</label>
                            <input type="number" class="form-control <?= isset($errors['liters']) ? 'is-invalid' : '' ?>" id="liters" name="liters" value="<?= e($old['liters']) ?>" min="0.01" step="0.01" placeholder="0.00" required>
                            <div class="form-text" id="stockHint" aria-live="polite">Select a fuel type to see available stock.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="dispensed_at" class="form-label">Date and time *</label>
                            <input type="datetime-local" class="form-control <?= isset($errors['dispensed_at']) ? 'is-invalid' : '' ?>" id="dispensed_at" name="dispensed_at" value="<?= e($old['dispensed_at']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Transaction summary</label>
                            <div class="transaction-preview">
                                <div><span>Price/L</span><strong id="previewPrice">₱0.00</strong></div>
                                <div><span>Total</span><strong class="text-success" id="previewTotal">₱0.00</strong></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control <?= isset($errors['notes']) ? 'is-invalid' : '' ?>" id="notes" name="notes" rows="3" maxlength="500" placeholder="Optional transaction notes"><?= e($old['notes']) ?></textarea>
                        </div>
                        <div class="col-12 form-actions border-top">
                            <a href="<?= routeUrl('dispensing') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i>Complete dispensing</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

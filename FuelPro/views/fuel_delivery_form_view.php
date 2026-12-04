<div class="page-header">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= routeUrl('deliveries') ?>">Fuel deliveries</a></li><li class="breadcrumb-item active">Record delivery</li></ol></nav>
        <h1 class="page-title">Record fuel delivery</h1>
        <p>Add incoming stock from a supplier. Available inventory updates automatically.</p>
    </div>
    <a href="<?= routeUrl('deliveries') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to list</a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="panel form-panel">
            <div class="panel-header">
                <div><h2>Delivery information</h2><p>Fields marked with an asterisk are required.</p></div>
                <span class="soft-badge"><i class="bi bi-truck me-1"></i>Incoming stock</span>
            </div>
            <div class="panel-body">
                <?php require VIEW_PATH . '/form_errors_view.php'; ?>

                <?php if ($fuelTypes === [] || $suppliers === []): ?>
                    <div class="empty-state">
                        <i class="bi bi-truck"></i>
                        <h3>Deliveries are not ready</h3>
                        <p>At least one fuel type and one supplier are required.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <?php if (($currentUser['role'] ?? '') === 'admin' && $fuelTypes === []): ?><a href="<?= routeUrl('fuel-types/create') ?>" class="btn btn-primary btn-sm">Add fuel type</a><?php endif; ?>
                            <?php if ($suppliers === []): ?><a href="<?= routeUrl('suppliers/create') ?>" class="btn btn-primary btn-sm">Add supplier</a><?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <form method="post" action="<?= routeUrl('deliveries/create') ?>" class="needs-validation row g-4" novalidate>
                        <?= csrf_field() ?>
                        <div class="col-md-6">
                            <label for="fuel_type_id" class="form-label">Fuel type *</label>
                            <select class="form-select <?= isset($errors['fuel_type_id']) ? 'is-invalid' : '' ?>" id="fuel_type_id" name="fuel_type_id" required>
                                <option value="">Select fuel</option>
                                <?php foreach ($fuelTypes as $fuel): ?>
                                    <option value="<?= e($fuel['id']) ?>" <?= (string) $old['fuel_type_id'] === (string) $fuel['id'] ? 'selected' : '' ?>>
                                        <?= e($fuel['name']) ?> — <?= liters($fuel['liters_available']) ?> of <?= liters($fuel['capacity_liters']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="supplier_id" class="form-label">Supplier *</label>
                            <select class="form-select <?= isset($errors['supplier_id']) ? 'is-invalid' : '' ?>" id="supplier_id" name="supplier_id" data-searchable="Search supplier name" data-search-empty="No supplier matches that search." required>
                                <option value="">Select supplier</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?= e($supplier['id']) ?>" <?= (string) $old['supplier_id'] === (string) $supplier['id'] ? 'selected' : '' ?>><?= e($supplier['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="liters" class="form-label">Quantity delivered (L) *</label>
                            <input type="number" class="form-control <?= isset($errors['liters']) ? 'is-invalid' : '' ?>" id="liters" name="liters" value="<?= e($old['liters']) ?>" min="0.01" step="0.01" placeholder="0.00" required>
                        </div>
                        <div class="col-md-4">
                            <label for="cost_per_liter" class="form-label">Cost per liter (₱) *</label>
                            <input type="number" class="form-control <?= isset($errors['cost_per_liter']) ? 'is-invalid' : '' ?>" id="cost_per_liter" name="cost_per_liter" value="<?= e($old['cost_per_liter']) ?>" min="0" step="0.01" placeholder="0.00" required>
                        </div>
                        <div class="col-md-4">
                            <label for="delivered_at" class="form-label">Delivery date and time *</label>
                            <input type="datetime-local" class="form-control <?= isset($errors['delivered_at']) ? 'is-invalid' : '' ?>" id="delivered_at" name="delivered_at" value="<?= e($old['delivered_at']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control <?= isset($errors['notes']) ? 'is-invalid' : '' ?>" id="notes" name="notes" rows="3" maxlength="500" placeholder="Optional delivery notes"><?= e($old['notes']) ?></textarea>
                        </div>
                        <div class="col-12 form-actions border-top">
                            <a href="<?= routeUrl('deliveries') ?>" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i>Record delivery</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

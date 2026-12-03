<div class="page-header">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= routeUrl('fuel-types') ?>">Fuel types</a></li><li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Add' ?></li></ol></nav>
        <h1 class="page-title"><?= $isEdit ? 'Edit fuel type' : 'Add fuel type' ?></h1>
        <p>Set the fuel details and inventory thresholds used by the station.</p>
    </div>
    <a href="<?= routeUrl('fuel-types') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to list</a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="panel form-panel">
            <div class="panel-header">
                <div><h2>Fuel information</h2><p>Fields marked with an asterisk are required.</p></div>
                <span class="soft-badge"><i class="bi bi-droplet me-1"></i>Inventory</span>
            </div>
            <div class="panel-body">
                <?php require VIEW_PATH . '/form_errors_view.php'; ?>

                <form method="post" action="<?= routeUrl($isEdit ? 'fuel-types/edit' : 'fuel-types/create', $isEdit ? ['id' => $recordId] : []) ?>" class="needs-validation row g-4" novalidate>
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label for="name" class="form-label">Fuel name *</label>
                        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="e.g. Unleaded" minlength="2" maxlength="80" required>
                    </div>
                    <div class="col-md-6">
                        <label for="grade" class="form-label">Fuel grade *</label>
                        <input type="text" class="form-control <?= isset($errors['grade']) ? 'is-invalid' : '' ?>" id="grade" name="grade" value="<?= e($old['grade']) ?>" placeholder="e.g. Regular 91" minlength="2" maxlength="50" required>
                    </div>
                    <div class="col-md-4">
                        <label for="unit_price" class="form-label">Price per liter (₱) *</label>
                        <input type="number" class="form-control <?= isset($errors['unit_price']) ? 'is-invalid' : '' ?>" id="unit_price" name="unit_price" value="<?= e($old['unit_price']) ?>" min="0" step="0.01" required>
                    </div>
                    <div class="col-md-4">
                        <label for="capacity_liters" class="form-label">Tank capacity (L) *</label>
                        <input type="number" class="form-control <?= isset($errors['capacity_liters']) ? 'is-invalid' : '' ?>" id="capacity_liters" name="capacity_liters" value="<?= e($old['capacity_liters']) ?>" min="0.01" step="0.01" required>
                    </div>
                    <div class="col-md-4">
                        <label for="reorder_level" class="form-label">Reorder level (L) *</label>
                        <input type="number" class="form-control <?= isset($errors['reorder_level']) ? 'is-invalid' : '' ?>" id="reorder_level" name="reorder_level" value="<?= e($old['reorder_level']) ?>" min="0" step="0.01" required>
                        <div class="form-text">A low-stock alert appears at or below this level.</div>
                    </div>
                    <div class="col-12 form-actions border-top">
                        <a href="<?= routeUrl('fuel-types') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Save changes' : 'Add fuel type' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

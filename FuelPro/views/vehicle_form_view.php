<div class="page-header">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= routeUrl('vehicles') ?>">Vehicles</a></li><li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Add' ?></li></ol></nav>
        <h1 class="page-title"><?= $isEdit ? 'Edit vehicle' : 'Register vehicle' ?></h1>
        <p>Enter the vehicle and owner information used for dispensing records.</p>
    </div>
    <a href="<?= routeUrl('vehicles') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to list</a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="panel form-panel">
            <div class="panel-header">
                <div><h2>Vehicle details</h2><p>Fields marked with an asterisk are required.</p></div>
                <span class="soft-badge"><i class="bi bi-car-front me-1"></i>Fleet</span>
            </div>
            <div class="panel-body">
                <?php require VIEW_PATH . '/form_errors_view.php'; ?>

                <form method="post" action="<?= routeUrl($isEdit ? 'vehicles/edit' : 'vehicles/create', $isEdit ? ['id' => $recordId] : []) ?>" class="needs-validation row g-4" novalidate>
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label for="plate_number" class="form-label">Plate number *</label>
                        <input type="text" class="form-control text-uppercase <?= isset($errors['plate_number']) ? 'is-invalid' : '' ?>" id="plate_number" name="plate_number" value="<?= e($old['plate_number']) ?>" placeholder="ABC-1234" minlength="3" maxlength="20" pattern="[A-Za-z0-9][A-Za-z0-9 \-]{2,19}" required>
                        <div class="form-text">Letters, numbers, spaces, and hyphens only.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="owner_name" class="form-label">Owner name *</label>
                        <input type="text" class="form-control <?= isset($errors['owner_name']) ? 'is-invalid' : '' ?>" id="owner_name" name="owner_name" value="<?= e($old['owner_name']) ?>" placeholder="Full name" minlength="2" maxlength="120" required>
                    </div>
                    <div class="col-md-6">
                        <label for="vehicle_model" class="form-label">Vehicle model *</label>
                        <input type="text" class="form-control <?= isset($errors['vehicle_model']) ? 'is-invalid' : '' ?>" id="vehicle_model" name="vehicle_model" value="<?= e($old['vehicle_model']) ?>" placeholder="e.g. Toyota Vios" minlength="2" maxlength="120" required>
                    </div>
                    <div class="col-md-3">
                        <label for="vehicle_type_id" class="form-label">Vehicle type *</label>
                        <select class="form-select <?= isset($errors['vehicle_type_id']) ? 'is-invalid' : '' ?>" id="vehicle_type_id" name="vehicle_type_id" required>
                            <option value="">Select type</option>
                            <?php foreach ($types as $type): ?>
                                <option value="<?= e($type['id']) ?>" <?= (string) $old['vehicle_type_id'] === (string) $type['id'] ? 'selected' : '' ?>><?= e($type['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" id="status" name="status" required>
                            <?php foreach ($statuses as $option): ?>
                                <option value="<?= e($option) ?>" <?= $old['status'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Only Active vehicles can be fueled.</div>
                    </div>
                    <div class="col-12 form-actions border-top">
                        <a href="<?= routeUrl('vehicles') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Save changes' : 'Register vehicle' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

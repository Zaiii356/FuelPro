<div class="page-header">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= routeUrl('suppliers') ?>">Suppliers</a></li><li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Add' ?></li></ol></nav>
        <h1 class="page-title"><?= $isEdit ? 'Edit supplier' : 'Add supplier' ?></h1>
        <p>Supplier details are selected when a fuel delivery is recorded.</p>
    </div>
    <a href="<?= routeUrl('suppliers') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to list</a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="panel form-panel">
            <div class="panel-header">
                <div><h2>Supplier details</h2><p>Fields marked with an asterisk are required.</p></div>
                <span class="soft-badge"><i class="bi bi-building me-1"></i>Procurement</span>
            </div>
            <div class="panel-body">
                <?php require VIEW_PATH . '/form_errors_view.php'; ?>

                <form method="post" action="<?= routeUrl($isEdit ? 'suppliers/edit' : 'suppliers/create', $isEdit ? ['id' => $recordId] : []) ?>" class="needs-validation row g-4" novalidate>
                    <?= csrf_field() ?>
                    <div class="col-md-7">
                        <label for="name" class="form-label">Supplier name *</label>
                        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="e.g. Metro Fuel Supply" minlength="2" maxlength="150" required>
                    </div>
                    <div class="col-md-5">
                        <label for="contact_number" class="form-label">Contact number</label>
                        <input type="text" class="form-control <?= isset($errors['contact_number']) ? 'is-invalid' : '' ?>" id="contact_number" name="contact_number" value="<?= e($old['contact_number']) ?>" placeholder="e.g. 0917-555-0101" maxlength="20" pattern="[0-9+() \-]{7,20}">
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>" id="address" name="address" value="<?= e($old['address']) ?>" placeholder="Street, city, province" maxlength="255">
                    </div>
                    <div class="col-12 form-actions border-top">
                        <a href="<?= routeUrl('suppliers') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Save changes' : 'Add supplier' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

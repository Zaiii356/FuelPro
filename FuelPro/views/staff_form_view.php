<?php
/* One form for both "Add" and "Edit". */
$isSelf = $isEdit && (int) $recordId === (int) ($currentUser['id'] ?? 0);
$formUrl = $isEdit ? routeUrl('staff/edit', ['id' => $recordId]) : routeUrl('staff/create');
?>
<div class="page-header">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= routeUrl('staff') ?>">Staff accounts</a></li><li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Add' ?></li></ol></nav>
        <h1 class="page-title"><?= $isEdit ? 'Edit' : 'Add' ?> staff account</h1>
        <p><?= $isEdit ? 'Update the name, email, status, or password of this account.' : 'An active account can sign in with this email and password right away.' ?></p>
    </div>
    <a href="<?= routeUrl('staff') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to list</a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="panel form-panel">
            <div class="panel-header">
                <div><h2>Account information</h2><p>Fields marked with an asterisk are required.</p></div>
                <span class="soft-badge"><i class="bi bi-person-badge me-1"></i><?= $isSelf ? 'Admin' : 'Staff' ?></span>
            </div>
            <div class="panel-body">
                <?php require VIEW_PATH . '/form_errors_view.php'; ?>

                <form method="post" action="<?= $formUrl ?>" class="needs-validation row g-4" novalidate autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label for="name" class="form-label">Full name *</label>
                        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="e.g. Juan Dela Cruz" minlength="2" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= e($old['email']) ?>" placeholder="staff@fuelpro.com" maxlength="150" required>
                    </div>
                    <div class="col-md-6">
                        <label for="is_active" class="form-label">Status *</label>
                        <?php if ($isSelf): ?>
                            <input type="hidden" name="is_active" value="1">
                            <input type="text" class="form-control" id="is_active" value="Active" disabled>
                            <div class="form-text">You cannot deactivate your own account.</div>
                        <?php else: ?>
                            <select class="form-select <?= isset($errors['is_active']) ? 'is-invalid' : '' ?>" id="is_active" name="is_active" required>
                                <?php foreach (Staff::STATUSES as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= (string) ($old['is_active'] ?? '1') === (string) $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Inactive accounts cannot sign in.</div>
                        <?php endif; ?>
                    </div>
                    <div class="col-12"></div>
                    <div class="col-md-6">
                        <label for="password" class="form-label"><?= $isEdit ? 'New password' : 'Password *' ?></label>
                        <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" <?= $isEdit ? '' : 'required' ?>>
                        <div class="form-text"><?= $isEdit ? 'Leave blank to keep the current password. ' : '' ?>At least 8 characters.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label"><?= $isEdit ? 'Confirm new password' : 'Confirm password *' ?></label>
                        <input type="password" class="form-control <?= isset($errors['password_confirmation']) ? 'is-invalid' : '' ?>" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" <?= $isEdit ? '' : 'required' ?>>
                    </div>
                    <div class="col-12 form-actions border-top">
                        <a href="<?= routeUrl('staff') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Save changes' : 'Create account' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="page-header">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= routeUrl('staff') ?>">Staff accounts</a></li><li class="breadcrumb-item active">Change password</li></ol></nav>
        <h1 class="page-title">Change password</h1>
        <p>Set a new password for <strong><?= e($account['name']) ?></strong> (<?= e($account['email']) ?>).</p>
    </div>
    <a href="<?= routeUrl('staff') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to list</a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-7">
        <div class="panel form-panel">
            <div class="panel-header">
                <div><h2>New password</h2><p>Share the new password with the account owner privately.</p></div>
                <span class="soft-badge"><i class="bi bi-key me-1"></i>Security</span>
            </div>
            <div class="panel-body">
                <?php require VIEW_PATH . '/form_errors_view.php'; ?>

                <form method="post" action="<?= routeUrl('staff/password', ['id' => $account['id']]) ?>" class="needs-validation row g-4" novalidate autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label for="password" class="form-label">New password *</label>
                        <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                        <div class="form-text">At least 8 characters.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirm new password *</label>
                        <input type="password" class="form-control <?= isset($errors['password_confirmation']) ? 'is-invalid' : '' ?>" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <div class="col-12 form-actions border-top">
                        <a href="<?= routeUrl('staff') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-2"></i>Save password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
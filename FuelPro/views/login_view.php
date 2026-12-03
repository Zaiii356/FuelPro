<section class="login-shell">
    <div class="login-visual">
        <div class="login-brand"><i class="bi bi-fuel-pump-fill"></i> FuelPro</div>
        <div class="login-visual-content">
            <span class="eyebrow-light">FUEL STATION MANAGEMENT</span>
            <h1>Every drop.<br>Every delivery.<br><span>Under control.</span></h1>
            <p>Monitor fuel inventory, record deliveries, dispense with confidence, and keep every vehicle transaction organized.</p>
        </div>
        <div class="login-feature-row">
            <span><i class="bi bi-check-circle-fill"></i> Live inventory</span>
            <span><i class="bi bi-check-circle-fill"></i> Secure records</span>
            <span><i class="bi bi-check-circle-fill"></i> Clear reports</span>
        </div>
    </div>

    <div class="login-panel">
        <div class="login-card">
            <div class="mobile-login-brand"><i class="bi bi-fuel-pump-fill"></i> FuelPro</div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Please check the following:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($errors as $messages): ?>
                            <?php foreach ($messages as $message): ?>
                                <li><?= e($message) ?></li>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= routeUrl('login') ?>" class="needs-validation" novalidate>
                <?= csrf_field() ?>

                <div class="glass-box">
                    <span class="eyebrow">WELCOME BACK</span>
                    <h2>Sign in to your account</h2>
                    <p>Enter your credentials to access the station dashboard.</p>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-envelope"></i>
                            <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= e($email) ?>" placeholder="name@example.com" autocomplete="username" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-icon-wrap password-field">
                            <i class="bi bi-lock"></i>
                            <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" minlength="6" required>
                            <button class="password-toggle" type="button" id="passwordToggle" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 btn-lg login-submit" type="submit">
                        Sign in <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </form>
        </div>
        <p class="login-copyright">FuelPro &copy; <?= date('Y') ?> &middot; OOP Final Project</p>
    </div>
</section>

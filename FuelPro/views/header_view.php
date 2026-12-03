<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1426">
    <meta name="description" content="FuelPro fuel station inventory and dispensing management system">
    <title><?= e($title ?? APP_NAME) ?> | FuelPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <?php if (($layout ?? 'app') === 'app'): ?>
        <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <?php endif; ?>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= ($layout ?? 'app') === 'auth' ? 'auth-page' : 'app-page' ?>">
    <a class="skip-link" href="#mainContent">Skip to main content</a>
    <?php if (!empty($flashes)): ?>
        <div class="flash-stack" aria-live="polite">
            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi <?= $flash['type'] === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle' ?> me-2"></i>
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (($layout ?? 'app') === 'auth'): ?>
        <main class="auth-main">
    <?php else: ?>
        <div class="app-shell">
    <?php endif; ?>

<section class="error-page">
    <div class="error-icon"><i class="bi bi-exclamation-triangle"></i></div>
    <h1>Something went wrong</h1>
    <p><?= e($message ?? 'FuelPro could not complete the request.') ?> Check the database setup or try again.</p>
    <a href="<?= routeUrl(isset($currentUser) && $currentUser ? 'dashboard' : 'login') ?>" class="btn btn-primary">
        <i class="bi bi-arrow-left me-2"></i>Go back
    </a>
</section>

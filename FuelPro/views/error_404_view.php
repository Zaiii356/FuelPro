<section class="error-page">
    <div class="error-code">404</div>
    <h1>Page not found</h1>
    <p>The page you requested does not exist or may have moved.</p>
    <a href="<?= routeUrl(isset($currentUser) && $currentUser ? 'dashboard' : 'login') ?>" class="btn btn-primary">
        <i class="bi bi-house me-2"></i>Back to <?= isset($currentUser) && $currentUser ? 'Dashboard' : 'Sign In' ?>
    </a>
</section>

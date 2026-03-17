<div class="card module-card">
    <div class="card-body p-5 text-center">
        <div class="display-5 text-warning mb-3"><i class="bi bi-shield-lock"></i></div>
        <h2 class="h3 mb-3">Access Denied</h2>
        <p class="text-muted mb-4"><?= e($message ?? 'You do not have permission to access this page.') ?></p>
        <a href="<?= e(url('dashboard')) ?>" class="btn btn-primary">Back to Dashboard</a>
    </div>
</div>

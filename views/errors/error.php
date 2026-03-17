<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card auth-card">
            <div class="card-body p-5 text-center">
                <div class="display-3 fw-bold text-primary mb-3"><?= e((string) $statusCode) ?></div>
                <h1 class="h3 mb-3">Something Needs Attention</h1>
                <p class="text-muted mb-4"><?= e($message) ?></p>
                <a href="<?= e(auth_check() ? url('dashboard') : url('login')) ?>" class="btn btn-primary">
                    Return to a safe page
                </a>
            </div>
        </div>
    </div>
</div>

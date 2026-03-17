<div class="row justify-content-center">
    <div class="col-xl-10">
        <div class="card auth-card overflow-hidden">
            <div class="row g-0">
                <div class="col-lg-5 auth-brand p-5 d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <span class="badge bg-light text-dark px-3 py-2">RBAC Enabled</span>
                    </div>
                    <h2 class="display-6 fw-semibold mb-3">Student Management System</h2>
                    <p class="mb-4 text-white-50">
                        Secure PHP + MySQL portal for student records, enrollments, marks management, and reporting.
                    </p>
                    <ul class="list-unstyled small text-white-50 mb-0">
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i>Server-side RBAC enforcement</li>
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i>Validation-driven CRUD workflows</li>
                        <li><i class="bi bi-check2-circle me-2"></i>CSRF-safe forms and session authentication</li>
                    </ul>
                    <?php if (!empty($appConfig['developer']['github']) || !empty($appConfig['developer']['linkedin'])): ?>
                        <div class="mt-4 pt-4 border-top border-light border-opacity-25">
                            <div class="small text-uppercase fw-semibold text-white-50 mb-3">Developer</div>
                            <div class="d-flex flex-wrap gap-2">
                                <?php if (!empty($appConfig['developer']['github'])): ?>
                                    <a href="<?= e($appConfig['developer']['github']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm">
                                        <i class="bi bi-github me-2"></i>GitHub
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($appConfig['developer']['linkedin'])): ?>
                                    <a href="<?= e($appConfig['developer']['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm">
                                        <i class="bi bi-linkedin me-2"></i>LinkedIn
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-7 p-5">
                    <div class="mb-4">
                        <h1 class="h3 mb-2">Sign In</h1>
                        <p class="text-muted mb-0">Use your username or email and password to continue.</p>
                    </div>

                    <?php if (!empty($flashes)): ?>
                        <?php partial('partials/alerts', ['flashes' => $flashes]); ?>
                    <?php endif; ?>

                    <?php if (!empty($errors['general'])): ?>
                        <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= e(url('login')) ?>" class="needs-validation" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="identifier" class="form-label">Username or Email</label>
                            <input
                                type="text"
                                id="identifier"
                                name="identifier"
                                class="form-control<?= error_class($errors, 'identifier') ?>"
                                value="<?= e($formData['identifier']) ?>"
                                required
                            >
                            <?= error_text($errors, 'identifier') ?>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control<?= error_class($errors, 'password') ?>"
                                required
                            >
                            <?= error_text($errors, 'password') ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </form>

                    <div class="mt-4">
                        <h2 class="h6 text-uppercase text-muted">Seeded Accounts</h2>
                        <div class="small text-muted">
                            <div><code>admin</code> / <code>Admin@123</code></div>
                            <div><code>registrar</code> / <code>Staff@123</code></div>
                            <div><code>teacher1</code> / <code>Teacher@123</code></div>
                            <div><code>student1</code> / <code>Student@123</code></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

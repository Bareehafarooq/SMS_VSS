<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e(asset_url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body>
    <div class="layout-shell container-fluid px-0">
        <div class="row g-0">
            <aside id="appSidebar" class="col-lg-2 sidebar p-4 collapse d-lg-block d-print-none">
                <?php partial('partials/sidebar', ['currentUser' => $currentUser]); ?>
            </aside>
            <main class="col-lg-10 content-wrapper">
                <header class="topbar d-flex align-items-center justify-content-between px-4 py-3 d-print-none">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-expanded="false" aria-label="Toggle navigation menu">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                        <div>
                            <div class="topbar-kicker"><?= e(date('l, d M Y')) ?></div>
                            <h1 class="h4 mb-0"><?= e($pageTitle) ?></h1>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-semibold"><?= e($currentUser['full_name'] ?? 'Guest') ?></div>
                            <div class="small text-muted"><?= e($currentUser['role_name'] ?? '') ?></div>
                        </div>
                        <form method="post" action="<?= e(url('logout')) ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    </div>
                </header>

                <section class="p-4">
                    <?php partial('partials/alerts', ['flashes' => $flashes]); ?>
                    <?php require $contentView; ?>
                </section>

                <footer class="app-footer px-4 pb-4 small text-muted d-flex justify-content-between flex-wrap gap-2 d-print-none">
                    <span>Student Management System</span>
                    <span><i class="bi bi-clock me-1"></i><?= e(date('d M Y, h:i A T')) ?></span>
                </footer>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>

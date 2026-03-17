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
            <aside class="col-lg-2 sidebar p-4">
                <?php partial('partials/sidebar', ['currentUser' => $currentUser]); ?>
            </aside>
            <main class="col-lg-10 content-wrapper">
                <header class="topbar d-flex align-items-center justify-content-between px-4 py-3">
                    <div>
                        <div class="small text-uppercase text-muted fw-semibold">Academic Administration</div>
                        <h1 class="h4 mb-0"><?= e($pageTitle) ?></h1>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end">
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
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="section-title mb-1">User Management</h2>
        <p class="list-summary mb-0">Create user accounts, assign roles, manage status, and reset passwords.</p>
    </div>
    <a href="<?= e(url('user_create')) ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Create User
    </a>
</div>

<div class="module-card mb-4">
    <div class="card-body p-4">
        <form method="get" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="route" value="users">
            <div class="col-md-5">
                <label class="form-label" for="search">Search</label>
                <input type="text" id="search" name="search" class="form-control" value="<?= e($filters['search']) ?>" placeholder="Search by name, username, or email">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="role_id">Role</label>
                <select id="role_id" name="role_id" class="form-select">
                    <option value="">All roles</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= e((string) $role['id']) ?>" <?= selected($filters['role_id'], (string) $role['id']) ?>><?= e($role['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All</option>
                    <option value="active" <?= selected($filters['status'], 'active') ?>>Active</option>
                    <option value="inactive" <?= selected($filters['status'], 'inactive') ?>>Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
            </div>
        </form>
    </div>
</div>

<div class="module-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= e($user['full_name']) ?></td>
                            <td><?= e($user['username']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td><?= e($user['role_name']) ?></td>
                            <td><?= status_badge($user['status']) ?></td>
                            <td><?= e(format_datetime($user['created_at'])) ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="<?= e(url('user_edit', ['id' => $user['id']])) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="post" action="<?= e(url('user_toggle_status')) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e((string) $user['id']) ?>">
                                        <input type="hidden" name="status" value="<?= e($user['status'] === 'active' ? 'inactive' : 'active') ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" data-confirm="Change this user's status?">
                                            <?= e($user['status'] === 'active' ? 'Deactivate' : 'Activate') ?>
                                        </button>
                                    </form>
                                </div>
                                <form method="post" action="<?= e(url('user_reset_password')) ?>" class="row g-2 mt-2 justify-content-end">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e((string) $user['id']) ?>">
                                    <div class="col-auto">
                                        <input type="password" name="password" class="form-control form-control-sm" placeholder="New password" minlength="8" required>
                                    </div>
                                    <div class="col-auto">
                                        <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Confirm" minlength="8" required>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Reset Password</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No users found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

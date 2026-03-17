<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1">Departments</h2>
        <p class="list-summary mb-0">Maintain academic departments used across classes, subjects, and student records.</p>
    </div>
    <a href="<?= e(url('department_create')) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add Department
    </a>
</div>

<div class="module-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($departments)): ?>
                    <?php foreach ($departments as $department): ?>
                        <tr>
                            <td><?= e($department['name']) ?></td>
                            <td><?= e($department['code']) ?></td>
                            <td><?= e($department['description']) ?></td>
                            <td><?= status_badge($department['status']) ?></td>
                            <td><?= e(format_datetime($department['updated_at'])) ?></td>
                            <td class="text-end">
                                <a href="<?= e(url('department_edit', ['id' => $department['id']])) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No departments found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

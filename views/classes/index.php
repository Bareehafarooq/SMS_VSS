<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1">Classes</h2>
        <p class="list-summary mb-0">Manage class and semester definitions that power student placement and subject mapping.</p>
    </div>
    <a href="<?= e(url('class_create')) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add Class
    </a>
</div>

<div class="module-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>Department</th>
                    <th>Class</th>
                    <th>Semester</th>
                    <th>Section</th>
                    <th>Academic Year</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($classes)): ?>
                    <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><?= e($class['department_name']) ?></td>
                            <td><?= e($class['name']) ?></td>
                            <td><?= e((string) $class['semester_number']) ?></td>
                            <td><?= e($class['section']) ?></td>
                            <td><?= e($class['academic_year']) ?></td>
                            <td><?= status_badge($class['status']) ?></td>
                            <td class="text-end">
                                <a href="<?= e(url('class_edit', ['id' => $class['id']])) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No classes found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

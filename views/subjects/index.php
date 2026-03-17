<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1">Subjects</h2>
        <p class="list-summary mb-0">Define subjects, codes, and credit hours attached to departments and classes.</p>
    </div>
    <a href="<?= e(url('subject_create')) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add Subject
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
                    <th>Subject</th>
                    <th>Code</th>
                    <th>Credits</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($subjects)): ?>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?= e($subject['department_name']) ?></td>
                            <td><?= e($subject['class_name']) ?> (Sem <?= e((string) $subject['semester_number']) ?> <?= e($subject['section']) ?>)</td>
                            <td><?= e($subject['name']) ?></td>
                            <td><?= e($subject['code']) ?></td>
                            <td><?= e((string) $subject['credit_hours']) ?></td>
                            <td><?= status_badge($subject['status']) ?></td>
                            <td class="text-end">
                                <a href="<?= e(url('subject_edit', ['id' => $subject['id']])) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No subjects found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

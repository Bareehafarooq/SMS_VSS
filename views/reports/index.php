<div class="row g-4">
    <div class="col-xl-6">
        <div class="module-card h-100">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Students by Department</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Department</th>
                            <th>Total Students</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($studentsByDepartment as $row): ?>
                            <tr>
                                <td><?= e($row['department_name']) ?></td>
                                <td><?= e((string) $row['total_students']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="module-card h-100">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Students by Class</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Department</th>
                            <th>Class</th>
                            <th>Total Students</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($studentsByClass as $row): ?>
                            <tr>
                                <td><?= e($row['department_name']) ?></td>
                                <td><?= e($row['class_name']) ?> (Sem <?= e((string) $row['semester_number']) ?> <?= e($row['section']) ?>)</td>
                                <td><?= e((string) $row['total_students']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="module-card">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Marks Report by Student</h2>
            </div>
            <div class="card-body p-4">
                <form method="get" action="index.php" class="row g-3 align-items-end mb-4">
                    <input type="hidden" name="route" value="reports">
                    <div class="col-md-9">
                        <label for="student_id" class="form-label">Student</label>
                        <select id="student_id" name="student_id" class="form-select">
                            <option value="">Select student</option>
                            <?php foreach ($studentOptions as $studentOption): ?>
                                <option value="<?= e((string) $studentOption['id']) ?>" <?= selected($_GET['student_id'] ?? '', (string) $studentOption['id']) ?>><?= e($studentOption['roll_number'] . ' - ' . $studentOption['first_name'] . ' ' . $studentOption['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Generate</button>
                    </div>
                </form>

                <?php if ($selectedStudent): ?>
                    <div class="mb-3">
                        <h3 class="h6 mb-1"><?= e($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']) ?></h3>
                        <div class="small text-muted"><?= e($selectedStudent['roll_number']) ?> • <?= e($selectedStudent['department_name']) ?></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Teacher</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($marksReport)): ?>
                                <?php foreach ($marksReport as $row): ?>
                                    <tr>
                                        <td><?= e($row['subject_name']) ?> <div class="small text-muted"><?= e($row['subject_code']) ?></div></td>
                                        <td><?= e($row['marks_obtained'] !== null ? $row['marks_obtained'] . ' / ' . $row['max_marks'] : 'Pending') ?></td>
                                        <td><?= e($row['grade'] ?? '-') ?></td>
                                        <td><?= e($row['teacher_name'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No marks found for this student.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state p-4 text-center text-muted">Select a student to view a marks report.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="module-card h-100">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Recently Updated Records</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($recentLogs)): ?>
                    <?php foreach ($recentLogs as $log): ?>
                        <div class="border-bottom py-3">
                            <div class="fw-semibold"><?= e(ucwords(str_replace('_', ' ', $log['action']))) ?></div>
                            <div class="small text-muted"><?= e($log['full_name'] ?? 'System') ?> • <?= e(format_datetime($log['created_at'])) ?></div>
                            <div class="small"><?= e($log['entity_type']) ?> #<?= e((string) $log['entity_id']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state p-4 text-center text-muted">No recent activity available.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

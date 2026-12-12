<?php
$fullName = $student['first_name'] . ' ' . $student['last_name'];
$summary = $marksSummary ?? marks_summary($marks);
$age = age_from_date($student['date_of_birth'] ?? null);
?>
<div class="profile-hero module-card mb-4">
    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="avatar-circle avatar-lg <?= e(avatar_class($student['roll_number'])) ?>" aria-hidden="true"><?= e(initials($student['first_name'], $student['last_name'])) ?></span>
            <div>
                <h2 class="section-title mb-1"><?= e($fullName) ?> <span class="ms-1 align-middle fs-6"><?= status_badge($student['status']) ?></span></h2>
                <p class="list-summary mb-0">
                    <i class="bi bi-person-vcard me-1"></i><?= e($student['roll_number']) ?>
                    <span class="mx-1">•</span><i class="bi bi-building me-1"></i><?= e($student['department_name']) ?>
                    <span class="mx-1">•</span><i class="bi bi-diagram-3 me-1"></i><?= e($student['class_name']) ?> (Sem <?= e((string) $student['semester_number']) ?> <?= e($student['section']) ?>)
                </p>
            </div>
        </div>
        <div class="d-flex gap-2 d-print-none">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()" title="Print this student record">
                <i class="bi bi-printer me-1"></i>Print
            </button>
            <?php if (has_permission('students.edit')): ?>
                <a href="<?= e(url('student_edit', ['id' => $student['id']])) ?>" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Edit Student</a>
            <?php endif; ?>
            <a href="<?= e(url('students')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stats-card mini-stat h-100 p-3">
            <div class="small text-uppercase text-muted fw-semibold">Enrolled Subjects</div>
            <div class="fs-3 fw-bold"><?= e((string) count($enrollments)) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stats-card mini-stat h-100 p-3">
            <div class="small text-uppercase text-muted fw-semibold">Marks Published</div>
            <div class="fs-3 fw-bold"><?= e((string) $summary['graded']) ?><span class="fs-6 text-muted"> / <?= e((string) $summary['subjects']) ?></span></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stats-card mini-stat h-100 p-3">
            <div class="small text-uppercase text-muted fw-semibold">Average Score</div>
            <div class="fs-3 fw-bold"><?= $summary['average'] !== null ? e(number_format($summary['average'], 1)) . '%' : '<span class="text-muted">-</span>' ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stats-card mini-stat h-100 p-3">
            <div class="small text-uppercase text-muted fw-semibold">Overall Grade</div>
            <div class="fs-3 fw-bold"><?= e($summary['grade']) ?></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="module-card h-100">
            <div class="card-header card-header-clean p-4">
                <h3 class="h5 mb-0"><i class="bi bi-person-lines-fill me-2"></i>Profile Details</h3>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0 profile-details">
                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7"><?= status_badge($student['status']) ?></dd>
                    <dt class="col-sm-5">Gender</dt>
                    <dd class="col-sm-7"><?= e($student['gender'] ?: '-') ?></dd>
                    <dt class="col-sm-5">Date of Birth</dt>
                    <dd class="col-sm-7"><?= e(format_date($student['date_of_birth'])) ?><?php if ($age !== null): ?> <span class="text-muted small">(<?= e((string) $age) ?> yrs)</span><?php endif; ?></dd>
                    <dt class="col-sm-5">Admission</dt>
                    <dd class="col-sm-7"><?= e(format_date($student['admission_date'])) ?></dd>
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7 text-break">
                        <?php if (!empty($student['email'])): ?>
                            <a href="mailto:<?= e($student['email']) ?>"><?= e($student['email']) ?></a>
                        <?php else: ?>
                            <span class="text-muted">Not provided</span>
                        <?php endif; ?>
                    </dd>
                    <dt class="col-sm-5">Phone</dt>
                    <dd class="col-sm-7">
                        <?php if (!empty($student['phone'])): ?>
                            <a href="tel:<?= e($student['phone']) ?>"><?= e($student['phone']) ?></a>
                        <?php else: ?>
                            <span class="text-muted">Not provided</span>
                        <?php endif; ?>
                    </dd>
                    <dt class="col-sm-5">Address</dt>
                    <dd class="col-sm-7"><?= !empty($student['address']) ? nl2br(e($student['address'])) : '<span class="text-muted">Not provided</span>' ?></dd>
                    <dt class="col-sm-5">Portal Login</dt>
                    <dd class="col-sm-7">
                        <?php if (!empty($student['login_username'])): ?>
                            <i class="bi bi-person-check text-success me-1"></i><?= e($student['login_username']) ?>
                            <?php if (($student['login_status'] ?? 'active') !== 'active'): ?><span class="badge bg-secondary ms-1"><?= e(ucfirst($student['login_status'])) ?></span><?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">Not linked</span>
                        <?php endif; ?>
                    </dd>
                    <dt class="col-sm-5">Record Created</dt>
                    <dd class="col-sm-7"><?= e(format_date($student['created_at'] ?? null)) ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="module-card mb-4">
            <div class="card-header card-header-clean p-4 d-flex justify-content-between align-items-center">
                <h3 class="h5 mb-0"><i class="bi bi-journal-check me-2"></i>Enrollments</h3>
                <span class="badge bg-light text-dark border"><?= e((string) count($enrollments)) ?> total</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Enrolled At</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($enrollments)): ?>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td><?= e($enrollment['subject_name']) ?> <div class="small text-muted"><?= e($enrollment['subject_code']) ?></div></td>
                                    <td><?= status_badge($enrollment['status']) ?></td>
                                    <td><?= e(format_datetime($enrollment['enrolled_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted"><i class="bi bi-journal-x d-block fs-4 mb-1"></i>No enrollments found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="module-card">
            <div class="card-header card-header-clean p-4 d-flex justify-content-between align-items-center">
                <h3 class="h5 mb-0"><i class="bi bi-award me-2"></i>Marks</h3>
                <?php if ($summary['pending'] > 0): ?>
                    <span class="badge bg-warning text-dark"><?= e((string) $summary['pending']) ?> pending</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Marks</th>
                            <th style="min-width: 160px;">Score</th>
                            <th>Grade</th>
                            <th>Teacher</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($marks)): ?>
                            <?php foreach ($marks as $mark): ?>
                                <?php $percent = percentage_of($mark['marks_obtained'], $mark['max_marks']); ?>
                                <tr>
                                    <td><?= e($mark['subject_name']) ?><?php if (!empty($mark['subject_code'])): ?> <div class="small text-muted"><?= e($mark['subject_code']) ?></div><?php endif; ?></td>
                                    <td class="text-nowrap"><?= e($mark['marks_obtained'] !== null ? $mark['marks_obtained'] . ' / ' . $mark['max_marks'] : 'Pending') ?></td>
                                    <td>
                                        <?php if ($percent !== null): ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 8px;" role="progressbar" aria-valuenow="<?= e((string) $percent) ?>" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar <?= e(progress_class($percent)) ?>" style="width: <?= e((string) min(100, $percent)) ?>%"></div>
                                                </div>
                                                <span class="small fw-semibold text-nowrap"><?= e(number_format($percent, 1)) ?>%</span>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">Not graded yet</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($mark['grade'] ?? '-') ?></td>
                                    <td><?= e($mark['teacher_name'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted"><i class="bi bi-clipboard-x d-block fs-4 mb-1"></i>No marks available.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<p class="d-none d-print-block small text-muted mt-4">Printed on <?= e(date('d M Y h:i A')) ?> from the Student Management System.</p>

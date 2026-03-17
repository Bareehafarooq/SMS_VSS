<div class="d-flex flex-column h-100">
    <div class="mb-4">
        <div class="badge badge-soft px-3 py-2 mb-3">SMS</div>
        <h2 class="h5 text-white mb-1">Student Management</h2>
        <p class="text-white-50 small mb-0">Secure PHP + MySQL academic administration portal.</p>
    </div>

    <nav class="nav flex-column mb-4">
        <?php if (has_permission('dashboard.view')): ?>
            <a class="nav-link <?= route_is('dashboard') ? 'active' : '' ?>" href="<?= e(url('dashboard')) ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
        <?php endif; ?>

        <?php if (has_permission('users.manage')): ?>
            <a class="nav-link <?= route_is(['users', 'user_create', 'user_edit']) ? 'active' : '' ?>" href="<?= e(url('users')) ?>">
                <i class="bi bi-people me-2"></i>Users
            </a>
        <?php endif; ?>

        <?php if (has_permission('students.view')): ?>
            <a class="nav-link <?= route_is(['students', 'student_create', 'student_view', 'student_edit']) ? 'active' : '' ?>" href="<?= e(url('students')) ?>">
                <i class="bi bi-person-lines-fill me-2"></i>Students
            </a>
        <?php endif; ?>

        <?php if (has_permission('departments.manage')): ?>
            <a class="nav-link <?= route_is(['departments', 'department_create', 'department_edit']) ? 'active' : '' ?>" href="<?= e(url('departments')) ?>">
                <i class="bi bi-building me-2"></i>Departments
            </a>
        <?php endif; ?>

        <?php if (has_permission('classes.manage')): ?>
            <a class="nav-link <?= route_is(['classes', 'class_create', 'class_edit']) ? 'active' : '' ?>" href="<?= e(url('classes')) ?>">
                <i class="bi bi-diagram-3 me-2"></i>Classes
            </a>
        <?php endif; ?>

        <?php if (has_permission('subjects.manage')): ?>
            <a class="nav-link <?= route_is(['subjects', 'subject_create', 'subject_edit']) ? 'active' : '' ?>" href="<?= e(url('subjects')) ?>">
                <i class="bi bi-journal-bookmark me-2"></i>Subjects
            </a>
        <?php endif; ?>

        <?php if (has_permission('teacher_assignments.manage')): ?>
            <a class="nav-link <?= route_is('teacher_assignments') ? 'active' : '' ?>" href="<?= e(url('teacher_assignments')) ?>">
                <i class="bi bi-person-workspace me-2"></i>Teacher Assignments
            </a>
        <?php endif; ?>

        <?php if (has_permission('enrollments.manage')): ?>
            <a class="nav-link <?= route_is('enrollments') ? 'active' : '' ?>" href="<?= e(url('enrollments')) ?>">
                <i class="bi bi-journal-check me-2"></i>Enrollments
            </a>
        <?php endif; ?>

        <?php if (has_permission('marks.manage')): ?>
            <a class="nav-link <?= route_is('marks') ? 'active' : '' ?>" href="<?= e(url('marks')) ?>">
                <i class="bi bi-pencil-square me-2"></i>Marks Entry
            </a>
        <?php endif; ?>

        <?php if (has_permission('reports.view')): ?>
            <a class="nav-link <?= route_is('reports') ? 'active' : '' ?>" href="<?= e(url('reports')) ?>">
                <i class="bi bi-bar-chart-line me-2"></i>Reports
            </a>
        <?php endif; ?>
    </nav>

    <div class="mt-auto">
        <a class="nav-link <?= route_is('profile') ? 'active' : '' ?>" href="<?= e(url('profile')) ?>">
            <i class="bi bi-person-circle me-2"></i>My Profile
        </a>
        <?php if (!empty($appConfig['developer']['github']) || !empty($appConfig['developer']['linkedin'])): ?>
            <div class="mt-4 pt-3 border-top border-light border-opacity-10">
                <div class="small text-uppercase text-white-50 fw-semibold mb-2">Developer</div>
                <?php if (!empty($appConfig['developer']['github'])): ?>
                    <a class="nav-link" href="<?= e($appConfig['developer']['github']) ?>" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-github me-2"></i>GitHub
                    </a>
                <?php endif; ?>
                <?php if (!empty($appConfig['developer']['linkedin'])): ?>
                    <a class="nav-link" href="<?= e($appConfig['developer']['linkedin']) ?>" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-linkedin me-2"></i>LinkedIn
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

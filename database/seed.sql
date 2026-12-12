USE student_management_system;

INSERT INTO roles (name, slug, description) VALUES
('Admin', 'admin', 'Full access to manage the whole system.'),
('Staff / Registrar', 'staff', 'Can manage student records, classes, departments, subjects, and enrollments.'),
('Teacher', 'teacher', 'Can view assigned students and enter marks for assigned classes and subjects.'),
('Student', 'student', 'Can view own profile, enrollments, and marks.');

INSERT INTO permissions (name, slug, description) VALUES
('View Dashboard', 'dashboard.view', 'Access the dashboard.'),
('Manage Users', 'users.manage', 'Create, update, deactivate, and reset users.'),
('View Students', 'students.view', 'View student lists and detail pages.'),
('Create Students', 'students.create', 'Create student records.'),
('Edit Students', 'students.edit', 'Update student records.'),
('Delete Students', 'students.delete', 'Soft delete student records.'),
('Export Students', 'students.export', 'Export student records to CSV.'),
('Manage Departments', 'departments.manage', 'Create and update departments.'),
('Manage Classes', 'classes.manage', 'Create and update classes.'),
('Manage Subjects', 'subjects.manage', 'Create and update subjects.'),
('Manage Teacher Assignments', 'teacher_assignments.manage', 'Assign teachers to classes and subjects.'),
('Manage Enrollments', 'enrollments.manage', 'Create and update enrollments.'),
('Manage Marks', 'marks.manage', 'Create and update marks for authorized students.'),
('View Reports', 'reports.view', 'Access reporting pages.'),
('View Own Profile', 'profile.view_own', 'Access the personal profile page.');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
CROSS JOIN permissions p
WHERE r.slug = 'admin';

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug IN (
    'dashboard.view',
    'students.view',
    'students.create',
    'students.edit',
    'students.export',
    'departments.manage',
    'classes.manage',
    'subjects.manage',
    'teacher_assignments.manage',
    'enrollments.manage',
    'reports.view',
    'profile.view_own'
)
WHERE r.slug = 'staff';

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug IN (
    'dashboard.view',
    'students.view',
    'marks.manage',
    'profile.view_own'
)
WHERE r.slug = 'teacher';

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug IN (
    'dashboard.view',
    'profile.view_own'
)
WHERE r.slug = 'student';

-- ---------------------------------------------------------------------------
-- No demo users, departments, classes, subjects, students or marks are seeded.
-- After the database is created, make your own administrator account with:
--     docker compose exec app php database/reset_data.php
-- then add everything else from inside the application.
-- ---------------------------------------------------------------------------

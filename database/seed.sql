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

INSERT INTO users (role_id, full_name, username, email, password_hash, status) VALUES
((SELECT id FROM roles WHERE slug = 'admin'), 'System Administrator', 'admin', 'admin@sms.local', '$2y$12$BCccuZTOVEb5/Qds/Ka0Gu9zQXpkKVV9AsIHBWVXIKqDf10KPDwtC', 'active'),
((SELECT id FROM roles WHERE slug = 'staff'), 'Registrar Officer', 'registrar', 'staff@sms.local', '$2y$12$m3kpC4TYq3bIIG2mjq4zJe.unD5FwZkdFrJqBa5tyHJrMst71AqP2', 'active'),
((SELECT id FROM roles WHERE slug = 'teacher'), 'Priya Sharma', 'teacher1', 'teacher@sms.local', '$2y$12$lAB08VgNFuZWwcs5TI/V7eydpzb14KLkvPtl2SZPQHr3iWlsc.o4q', 'active'),
((SELECT id FROM roles WHERE slug = 'student'), 'Aarav Patel', 'student1', 'student@sms.local', '$2y$12$ELQlmA.QAyECwLihl9/HhelkL07Ni..niYo61CKsCWx42ryWTjBqW', 'active');

INSERT INTO departments (name, code, description, status) VALUES
('Computer Science', 'CSE', 'Computer science and software engineering programs.', 'active'),
('Business Administration', 'BBA', 'Management and business administration program.', 'active'),
('Electrical Engineering', 'EEE', 'Electrical and electronics engineering program.', 'active');

INSERT INTO classes (department_id, name, semester_number, section, academic_year, status) VALUES
((SELECT id FROM departments WHERE code = 'CSE'), 'BSc Computer Science', 1, 'A', '2025-2026', 'active'),
((SELECT id FROM departments WHERE code = 'CSE'), 'BSc Computer Science', 2, 'A', '2025-2026', 'active'),
((SELECT id FROM departments WHERE code = 'BBA'), 'Bachelor of Business Administration', 1, 'B', '2025-2026', 'active'),
((SELECT id FROM departments WHERE code = 'EEE'), 'BTech Electrical Engineering', 1, 'A', '2025-2026', 'active');

INSERT INTO subjects (department_id, class_id, name, code, credit_hours, status) VALUES
((SELECT id FROM departments WHERE code = 'CSE'), 1, 'Programming Fundamentals', 'CSE101', 4.0, 'active'),
((SELECT id FROM departments WHERE code = 'CSE'), 1, 'Database Systems', 'CSE102', 3.0, 'active'),
((SELECT id FROM departments WHERE code = 'CSE'), 2, 'Data Structures', 'CSE201', 4.0, 'active'),
((SELECT id FROM departments WHERE code = 'BBA'), 3, 'Principles of Management', 'BBA101', 3.0, 'active'),
((SELECT id FROM departments WHERE code = 'EEE'), 4, 'Electrical Circuits', 'EEE101', 4.0, 'active');

INSERT INTO students (user_id, roll_number, first_name, last_name, date_of_birth, gender, email, phone, address, department_id, class_id, admission_date, status) VALUES
((SELECT id FROM users WHERE username = 'student1'), 'CSE25001', 'Aarav', 'Patel', '2005-02-14', 'Male', 'aarav.patel@student.local', '9876543210', 'Ahmedabad, Gujarat', (SELECT id FROM departments WHERE code = 'CSE'), 1, '2025-07-01', 'active'),
(NULL, 'CSE25002', 'Ishita', 'Verma', '2005-06-09', 'Female', 'ishita.verma@student.local', '9876500011', 'Lucknow, Uttar Pradesh', (SELECT id FROM departments WHERE code = 'CSE'), 1, '2025-07-01', 'active'),
(NULL, 'CSE25003', 'Rahul', 'Nair', '2004-11-21', 'Male', 'rahul.nair@student.local', '9876500012', 'Kochi, Kerala', (SELECT id FROM departments WHERE code = 'CSE'), 2, '2024-07-01', 'active'),
(NULL, 'BBA25001', 'Naina', 'Kapoor', '2005-03-18', 'Female', 'naina.kapoor@student.local', '9876500013', 'Delhi, India', (SELECT id FROM departments WHERE code = 'BBA'), 3, '2025-07-01', 'active'),
(NULL, 'EEE25001', 'Karan', 'Singh', '2005-08-30', 'Male', 'karan.singh@student.local', '9876500014', 'Jaipur, Rajasthan', (SELECT id FROM departments WHERE code = 'EEE'), 4, '2025-07-01', 'active');

INSERT INTO teacher_assignments (teacher_user_id, class_id, subject_id, assigned_by) VALUES
((SELECT id FROM users WHERE username = 'teacher1'), 1, (SELECT id FROM subjects WHERE code = 'CSE101'), (SELECT id FROM users WHERE username = 'admin')),
((SELECT id FROM users WHERE username = 'teacher1'), 1, (SELECT id FROM subjects WHERE code = 'CSE102'), (SELECT id FROM users WHERE username = 'admin'));

INSERT INTO enrollments (student_id, class_id, subject_id, enrolled_by, status) VALUES
((SELECT id FROM students WHERE roll_number = 'CSE25001'), 1, (SELECT id FROM subjects WHERE code = 'CSE101'), (SELECT id FROM users WHERE username = 'registrar'), 'active'),
((SELECT id FROM students WHERE roll_number = 'CSE25001'), 1, (SELECT id FROM subjects WHERE code = 'CSE102'), (SELECT id FROM users WHERE username = 'registrar'), 'active'),
((SELECT id FROM students WHERE roll_number = 'CSE25002'), 1, (SELECT id FROM subjects WHERE code = 'CSE101'), (SELECT id FROM users WHERE username = 'registrar'), 'active'),
((SELECT id FROM students WHERE roll_number = 'CSE25002'), 1, (SELECT id FROM subjects WHERE code = 'CSE102'), (SELECT id FROM users WHERE username = 'registrar'), 'active'),
((SELECT id FROM students WHERE roll_number = 'CSE25003'), 2, (SELECT id FROM subjects WHERE code = 'CSE201'), (SELECT id FROM users WHERE username = 'registrar'), 'active'),
((SELECT id FROM students WHERE roll_number = 'BBA25001'), 3, (SELECT id FROM subjects WHERE code = 'BBA101'), (SELECT id FROM users WHERE username = 'registrar'), 'active'),
((SELECT id FROM students WHERE roll_number = 'EEE25001'), 4, (SELECT id FROM subjects WHERE code = 'EEE101'), (SELECT id FROM users WHERE username = 'registrar'), 'active');

INSERT INTO marks (enrollment_id, teacher_user_id, marks_obtained, max_marks, grade, remarks) VALUES
((SELECT e.id FROM enrollments e JOIN students s ON s.id = e.student_id JOIN subjects sub ON sub.id = e.subject_id WHERE s.roll_number = 'CSE25001' AND sub.code = 'CSE101'), (SELECT id FROM users WHERE username = 'teacher1'), 86.00, 100.00, 'A', 'Strong logic and lab performance.'),
((SELECT e.id FROM enrollments e JOIN students s ON s.id = e.student_id JOIN subjects sub ON sub.id = e.subject_id WHERE s.roll_number = 'CSE25001' AND sub.code = 'CSE102'), (SELECT id FROM users WHERE username = 'teacher1'), 92.00, 100.00, 'A+', 'Excellent database design work.'),
((SELECT e.id FROM enrollments e JOIN students s ON s.id = e.student_id JOIN subjects sub ON sub.id = e.subject_id WHERE s.roll_number = 'CSE25002' AND sub.code = 'CSE101'), (SELECT id FROM users WHERE username = 'teacher1'), 78.00, 100.00, 'B', 'Good progress, needs more practice on loops.');

INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details) VALUES
((SELECT id FROM users WHERE username = 'admin'), 'seed', 'users', (SELECT id FROM users WHERE username = 'admin'), JSON_OBJECT('message', 'Seeded administrator account.')),
((SELECT id FROM users WHERE username = 'registrar'), 'seed', 'students', (SELECT id FROM students WHERE roll_number = 'CSE25001'), JSON_OBJECT('message', 'Seeded initial student records.'));

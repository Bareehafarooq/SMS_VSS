# Student Management System

A complete PHP 8 + MySQL 8 student management system built with secure authentication, Role-Based Access Control (RBAC), validated CRUD workflows, academic record handling, and admin-friendly reporting.

- Live Demo: https://web-production-81406.up.railway.app
- GitHub: https://github.com/archeearjun/student-management-system

## Project Overview

This project is designed for academic and administrative use cases where different users need different levels of access.

- Admins can manage users, students, departments, classes, subjects, enrollments, and reports.
- Staff / registrars can manage student records and academic data, but cannot manage system users.
- Teachers can view assigned students and update marks only for class-subject combinations they are assigned to.
- Students can log in and view only their own profile, enrollments, and marks.

The application uses beginner-readable plain PHP with modular controllers, models, reusable helpers, PDO prepared statements, CSRF protection, session authentication, and audit logging.

## Screenshots

### Login

![Login](assets/screenshots/login.png)

### Dashboard

![Dashboard](assets/screenshots/dashboard.png)

### Students

![Students](assets/screenshots/students.png)

### Marks Entry

![Marks Entry](assets/screenshots/marks.png)

## Features

- Secure login and logout with hashed passwords
- Session-based authentication with session regeneration on login
- Basic login throttling using the `login_attempts` table
- Server-side RBAC enforcement with reusable permission guards
- User management with role assignment, activation/deactivation, and password reset
- Student CRUD with validation, soft delete, search, filters, pagination, and CSV export
- Department, class, and subject management
- Teacher assignment management for controlled mark entry
- Enrollment workflows with duplicate prevention
- Marks entry with subject authorization checks for teachers
- Student self-service profile, enrollments, and marks view
- Dashboard summary cards and recent activity
- Reports for students by department, students by class, marks by student, and recent updates
- Audit log recording for key create, update, delete, login, and logout actions

## Tech Stack

- PHP 8+
- MySQL 8+
- PDO with prepared statements
- HTML5, CSS3, JavaScript
- Bootstrap 5
- Bootstrap Icons
- PHP sessions
- `password_hash()` / `password_verify()`

## Folder Structure

```text
student-management-system/
├── assets/
│   ├── css/app.css              # Custom dashboard and auth styling
│   └── js/app.js                # Client-side validation and confirm prompts
├── config/
│   ├── app.php                  # Application settings and database defaults
│   ├── database.php             # Central PDO connection
│   └── routes.php               # Route-to-controller action map
├── controllers/                 # Route handlers for each module
├── database/
│   ├── schema.sql               # Relational schema
│   └── seed.sql                 # Roles, permissions, users, and sample academic data
├── includes/
│   ├── auth.php                 # Authentication helpers and permission helpers
│   ├── bootstrap.php            # App bootstrap, session init, shared includes
│   ├── csrf.php                 # CSRF token generation and validation
│   ├── helpers.php              # Rendering, redirect, flash, formatting helpers
│   └── validation.php           # Shared validation helpers
├── middleware/
│   ├── auth.php                 # Guest/auth guards
│   └── permission.php           # Permission and role guards
├── models/                      # Database access functions for each entity/module
├── public/
│   ├── index.php                # Front controller used by the root index
│   └── uploads/profile-images/  # Reserved for future image upload support
├── views/                       # Layouts, partials, auth pages, CRUD pages, reports
├── index.php                    # Root entry point
└── README.md
```

## Key Files

- `index.php`: Root entry point that forwards all requests into the app.
- `public/index.php`: Resolves the current route and runs the matching controller action.
- `includes/bootstrap.php`: Starts the session, loads helpers, models, controllers, and central app wiring.
- `includes/auth.php`: Handles current-user lookup, login attempts, logout, and permission checks.
- `middleware/permission.php`: Blocks unauthorized access on the server side.
- `models/StudentModel.php`: Student search, pagination, role-aware visibility, CRUD, and reporting queries.
- `models/EnrollmentModel.php`: Enrollment queries, teacher assignment checks, and enrollment validation helpers.
- `models/MarkModel.php`: Mark upsert logic and marks report queries.
- `controllers/*.php`: Each module's GET/POST logic, validation, audit logging, and redirects.
- `views/layouts/app.php`: Main dashboard layout with sidebar navigation and logout form.
- `database/schema.sql`: Table definitions, keys, indexes, and constraints.
- `database/seed.sql`: Seeded roles, permissions, users, departments, classes, subjects, students, and marks.

## Database Setup

1. Create a MySQL database server instance on XAMPP, WAMP, or LAMP.
2. Update database credentials in `config/app.php` if your local MySQL username/password differs from the defaults.
3. Import the schema:

```sql
SOURCE /path/to/student-management-system/database/schema.sql;
```

4. Import the seed data:

```sql
SOURCE /path/to/student-management-system/database/seed.sql;
```

If you prefer phpMyAdmin, import `database/schema.sql` first and then `database/seed.sql`.

## How to Run on XAMPP / WAMP / LAMP

1. Copy the project folder into your web root.
   - XAMPP: `htdocs/student-management-system`
   - WAMP: `www/student-management-system`
   - LAMP: `/var/www/html/student-management-system`
2. Ensure Apache and MySQL are running.
3. Edit `config/app.php` if needed:
   - `host`
   - `port`
   - `name`
   - `user`
   - `pass`
4. Import the SQL files in order:
   - `database/schema.sql`
   - `database/seed.sql`
5. Open the application:

```text
http://localhost/student-management-system/
```

## Railway / Render Deployment Notes

This repository now includes a `Dockerfile`, so Railway or Render can build it directly from GitHub without needing local XAMPP.

Set these environment variables on the deployment platform:

- `SMS_DB_HOST`
- `SMS_DB_PORT`
- `SMS_DB_NAME`
- `SMS_DB_USER`
- `SMS_DB_PASS`

General deployment flow:

1. Create a MySQL service on Railway or Render.
2. Connect this GitHub repository.
3. Let the platform build using the included `Dockerfile`.
4. Add the database environment variables from your hosted MySQL instance.
5. Import `database/schema.sql` and `database/seed.sql` into the hosted database.
6. Open the generated service URL and test login with the seeded accounts.

## Default Seeded Users and Credentials

| Role | Username | Email | Password |
|------|----------|-------|----------|
| Admin | `admin` | `admin@sms.local` | `Admin@123` |
| Staff / Registrar | `registrar` | `staff@sms.local` | `Staff@123` |
| Teacher | `teacher1` | `teacher@sms.local` | `Teacher@123` |
| Student | `student1` | `student@sms.local` | `Student@123` |

## RBAC Summary

- Admin:
  - Full access to all modules
  - Can manage users and all academic records
- Staff / Registrar:
  - Can manage students, departments, classes, subjects, teacher assignments, enrollments, and reports
  - Cannot manage system users
- Teacher:
  - Can view only assigned students
  - Can save marks only for assigned class-subject pairs
  - Cannot manage users or delete students
- Student:
  - Can view own profile, enrollments, and marks only
  - Cannot edit privileged academic/admin data

## Security Features

- Prepared statements via PDO on all database operations
- Escaped output with `htmlspecialchars`
- CSRF tokens on state-changing forms
- Password hashing with `password_hash()` and verification with `password_verify()`
- Session-based auth with `session_regenerate_id(true)` on login
- Login throttling using recent failed attempts
- Server-side permission guards on protected routes
- Soft delete for student records
- Audit log entries for key actions
- Generic error handling to avoid exposing raw SQL or stack traces to users

## Validation Coverage

- Required field checks across all forms
- Email validation
- Phone format validation
- Date validation
- Semester and credit range validation
- Mark range validation and max-mark check
- Unique checks for username, email, department code, subject code, and roll number
- Department/class and class/subject relationship consistency checks
- Duplicate enrollment prevention
- Duplicate teacher assignment prevention

## Sample Test Checklist

### Authentication

- Open `/` while logged out and confirm it redirects to the login page.
- Log in with `admin / Admin@123` and confirm dashboard access.
- Enter the wrong password repeatedly and confirm login throttling starts after repeated failures.
- Log out and confirm protected pages redirect back to login.

### RBAC

- Log in as `registrar` and confirm the Users menu is hidden and `/index.php?route=users` shows access denied.
- Log in as `teacher1` and confirm `/index.php?route=students` shows only assigned students.
- As `teacher1`, try manually opening `/index.php?route=enrollments` and confirm access denied.
- Log in as `student1` and confirm the sidebar only exposes the personal dashboard/profile context.
- As `student1`, try `/index.php?route=students` or `/index.php?route=users` and confirm access denied.

### Student CRUD

- Create a new student with valid data and confirm it appears in the list.
- Try creating a student with a duplicate roll number and confirm validation blocks it.
- Edit a student and confirm the updated values persist.
- Soft delete a student and confirm it disappears from the active listing.
- Search by roll number, name, and department and confirm filtered results.

### Academic Flow

- Create a department, class, and subject and confirm they appear in their respective lists.
- Create a teacher assignment and confirm the teacher can see it on the dashboard/profile.
- Create an enrollment and confirm duplicate enrollment attempts are blocked.
- Log in as `teacher1`, enter marks for an assigned subject, and confirm the update is saved.
- Try to enter marks for a non-assigned subject as `teacher1` and confirm access is denied.
- Log in as `student1` and confirm only that student's marks are visible.

### Reports and Audit

- Open Reports as Admin or Staff and verify department/class counts load.
- Generate a marks report for a selected student.
- Check the dashboard recent activity list after create/update/delete operations.

## Future Improvements

- Attendance module
- Profile image upload for student profiles
- Self-service password recovery flow
- Dark mode toggle
- Printable transcript / PDF export
- More granular permission editor in the admin area

## Notes

- The application expects PHP 8+ and MySQL 8+.
- The seeded data is intended for local/demo use only. Change the default passwords before real deployment.
- The system uses a query-string router for simplicity: `index.php?route=...`.

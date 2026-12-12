# Dockerized Student Management System

ITL-422 Virtual Systems and Services – Semester Project (BSIT 8, Fall 2026), Bahria University Islamabad.

A PHP 8.2 + MySQL 8.0 Student Management System deployed as a two-container Docker Compose application, with resource limits, health checks, persistent storage, and a tested database backup and disaster-recovery process.

## Architecture

| Component | Details |
|---|---|
| `sms_app` | PHP 8.2 CLI container, built-in server on port **8080**, limit 0.50 CPU / 512 MB |
| `sms_database` | MySQL 8.0 container, internal port 3306 (not published to the host), limit 1 CPU / 1 GB |
| `sms_network` | Docker bridge network; the app reaches MySQL at hostname `db` |
| `mysql_data` | Named volume mounted at `/var/lib/mysql` (data survives container restarts and re-creation) |
| Health checks | App: HTTP request every 30 s · DB: `mysqladmin ping` every 10 s · app starts only after the DB is healthy |
| Backup / restore | `scripts/backup.ps1` and `scripts/restore.ps1` (PowerShell) |

## Requirements

- Docker Desktop (Windows, macOS or Linux) with Docker Compose v2
- PowerShell (for the backup and restore scripts)

## First-time setup

```powershell
# 1. Create your environment file and set your own passwords
copy .env.example .env

# 2. Build and start both containers
docker compose up -d --build

# 3. Wait until both containers report "healthy"
docker compose ps

# 4. Create the first administrator account (asks for name, username, email, password)
docker compose exec app php database/reset_data.php
```

Open **http://localhost:8080** and sign in with the administrator account you created.

The database starts empty (only roles and permissions are created). Add data from inside the application in this order: Departments → Classes → Subjects → Users → Students → Teacher Assignments → Enrollments → Marks.

To give a student access to the portal, create a user with the **Student** role, then open the student record → **Edit** → **Student Portal Login** and link the account.

## Everyday commands

| Purpose | Command |
|---|---|
| Start | `docker compose up -d` |
| Rebuild after code changes | `docker compose up -d --build app` |
| Status / health | `docker compose ps` |
| Logs | `docker compose logs app --tail 30` |
| Stop (data is kept) | `docker compose stop` or `docker compose down` |
| Verify resource limits | `docker inspect sms_app --format "{{.HostConfig.NanoCpus}} {{.HostConfig.Memory}}"` |

> Never run `docker compose down -v` unless you intend to delete the database volume and all data.

## Backup and disaster recovery

```powershell
# Create a timestamped SQL backup in .\backups\
.\scripts\backup.ps1

# Restore a backup into a separate test database (restoring over the live database is blocked)
.\scripts\restore.ps1 -BackupFile ".\backups\<backup-file>.sql" -TargetDatabase "student_management_recovery_test"
```

The target test database must exist before restoring. Verify the restore by comparing record counts (e.g. students, users, classes) between the live and restored databases.

## Clean start

`database/reset_data.php` deletes all application data (users, students, departments, classes, subjects, enrollments, marks, logs) and creates one new administrator. Roles and permissions are kept. Run a backup first if you may need the old data.

```powershell
docker compose exec app php database/reset_data.php
```

## Application features

- Role-based access for Admin, Staff, Teacher and Student
- Dashboard with clickable statistics, students-by-status and students-per-department charts, and quick actions
- Student list with status filter chips, sortable columns, search (name, roll number, email, department) and department-aware class filter
- Student profile with summary tiles (subjects, average score, overall grade), marks progress bars and a print view
- Linking student records to Student-role login accounts
- Enrollments, teacher assignments, marks entry, reports and CSV export
- Times shown in Pakistan Standard Time (PHP and MySQL sessions kept in sync)

## Project structure

```
compose.yaml          Docker Compose services, network, volume, limits, health checks
Dockerfile            Application image
.env.example          Environment variable template (copy to .env)
scripts/              backup.ps1, restore.ps1
database/             schema.sql, seed.sql (roles/permissions), reset_data.php
config/ controllers/ models/ views/ includes/ middleware/ assets/ public/
```

## Acknowledgement

The PHP application, including its `Dockerfile`, is based on the open-source Student Management System by Archee Arjun: https://github.com/archeearjun/student-management-system

Work done for this project: Docker Compose deployment (networking, named volume, health checks, resource limits, environment configuration), database backup and restore scripts with failure and recovery testing, and application changes (dashboard and student-management improvements, student login linking, new interface theme, clean-start setup, and fixes for the timezone/login-lockout issue and the student profile error).

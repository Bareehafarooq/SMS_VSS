
# Student Management System - Database Restore Script

param(
    [Parameter(Mandatory = $true)]
    [string]$BackupFile,

    [Parameter(Mandatory = $true)]
    [string]$TargetDatabase
)

$ErrorActionPreference = "Stop"

# Move to project root
$ProjectRoot = Split-Path -Parent $PSScriptRoot
Set-Location $ProjectRoot

# Validate database name
if ($TargetDatabase -notmatch '^[A-Za-z0-9_]+$') {
    Write-Host "ERROR: Invalid database name." -ForegroundColor Red
    exit 1
}

# Read environment settings
$EnvFile = Join-Path $ProjectRoot ".env"

if (-not (Test-Path $EnvFile)) {
    Write-Host "ERROR: .env file not found." -ForegroundColor Red
    exit 1
}

$EnvLines = Get-Content $EnvFile

$RootPasswordLine = $EnvLines |
    Where-Object { $_ -match '^MYSQL_ROOT_PASSWORD=' } |
    Select-Object -First 1

$DatabaseLine = $EnvLines |
    Where-Object { $_ -match '^MYSQL_DATABASE=' } |
    Select-Object -First 1

if (-not $RootPasswordLine -or -not $DatabaseLine) {
    Write-Host "ERROR: Required database settings are missing." -ForegroundColor Red
    exit 1
}

$RootPassword = $RootPasswordLine.Substring("MYSQL_ROOT_PASSWORD=".Length)
$OriginalDatabase = $DatabaseLine.Substring("MYSQL_DATABASE=".Length)

# Protect the original database
if ($TargetDatabase -eq $OriginalDatabase) {
    Write-Host "ERROR: Direct restoration to the original database is blocked." -ForegroundColor Red
    Write-Host "Use a separate test database first." -ForegroundColor Yellow
    exit 1
}

# Validate backup file
if (-not (Test-Path -LiteralPath $BackupFile -PathType Leaf)) {
    Write-Host "ERROR: Backup file not found." -ForegroundColor Red
    exit 1
}

$BackupFile = (Resolve-Path -LiteralPath $BackupFile).Path

if ((Get-Item -LiteralPath $BackupFile).Length -eq 0) {
    Write-Host "ERROR: Backup file is empty." -ForegroundColor Red
    exit 1
}

$ContainerBackup = "/tmp/student_management_restore.sql"

try {
    Write-Host "Copying backup into database container..."

    docker cp $BackupFile "sms_database:$ContainerBackup"

    if ($LASTEXITCODE -ne 0) {
        throw "Could not copy backup into database container."
    }

    Write-Host "Restoring database: $TargetDatabase"

    docker compose exec -T -e "MYSQL_PWD=$RootPassword" db sh -c "mysql --binary-mode=1 -uroot $TargetDatabase < $ContainerBackup"

    if ($LASTEXITCODE -ne 0) {
        throw "Database restore failed."
    }

    Write-Host "Database restore completed successfully!" -ForegroundColor Green
}
catch {
    Write-Host $_.Exception.Message -ForegroundColor Red
    exit 1
}
finally {
    docker compose exec -T db rm -f $ContainerBackup 2>$null
}

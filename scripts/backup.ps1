
# Student Management System - Database Backup Script

$ErrorActionPreference = "Stop"

# Move to the project root directory
$ProjectRoot = Split-Path -Parent $PSScriptRoot
Set-Location $ProjectRoot

# Check that the environment file exists
$EnvFile = Join-Path $ProjectRoot ".env"

if (-not (Test-Path $EnvFile)) {
    Write-Host "ERROR: .env file not found." -ForegroundColor Red
    exit 1
}

# Read MySQL root password from .env
$RootPasswordLine = Get-Content $EnvFile |
    Where-Object { $_ -match '^MYSQL_ROOT_PASSWORD=' } |
    Select-Object -First 1

if (-not $RootPasswordLine) {
    Write-Host "ERROR: MySQL root password not found in .env." -ForegroundColor Red
    exit 1
}

$RootPassword = $RootPasswordLine.Substring("MYSQL_ROOT_PASSWORD=".Length)

# Create backups directory if it does not exist
$BackupDirectory = Join-Path $ProjectRoot "backups"
New-Item -ItemType Directory -Force -Path $BackupDirectory | Out-Null

# Generate timestamped backup filename
$Timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$BackupFile = Join-Path $BackupDirectory "student_management_$Timestamp.sql"

# Prepare Docker process
$ProcessInfo = New-Object System.Diagnostics.ProcessStartInfo
$ProcessInfo.FileName = "docker"
$ProcessInfo.Arguments = "compose exec -T -e MYSQL_PWD=`"$RootPassword`" db mysqldump -uroot student_management_system"
$ProcessInfo.UseShellExecute = $false
$ProcessInfo.RedirectStandardOutput = $true
$ProcessInfo.RedirectStandardError = $true
$ProcessInfo.CreateNoWindow = $true

$Process = New-Object System.Diagnostics.Process
$Process.StartInfo = $ProcessInfo

try {
    Write-Host "Creating database backup..."

    [void]$Process.Start()

    $ErrorTask = $Process.StandardError.ReadToEndAsync()

    # Preserve the SQL dump as raw bytes
    $OutputStream = [System.IO.File]::Create($BackupFile)
    try {
        $Process.StandardOutput.BaseStream.CopyTo($OutputStream)
    }
    finally {
        $OutputStream.Dispose()
    }

    $Process.WaitForExit()
    $ErrorMessage = $ErrorTask.Result

    if ($Process.ExitCode -ne 0) {
        throw "Backup failed: $ErrorMessage"
    }

    if ((Get-Item $BackupFile).Length -eq 0) {
        throw "Backup file is empty."
    }

    Write-Host "Backup completed successfully!" -ForegroundColor Green
    Write-Host "File: $BackupFile"
    Write-Host "Size: $((Get-Item $BackupFile).Length) bytes"
}
catch {
    if (Test-Path $BackupFile) {
        Remove-Item $BackupFile -Force
    }

    Write-Host $_.Exception.Message -ForegroundColor Red
    exit 1
}
finally {
    $Process.Dispose()
}

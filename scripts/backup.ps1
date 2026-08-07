<# backup.ps1 — production database + file backup for books-laravel.

Usage (PowerShell 7):
    .\scripts\backup.ps1
    .\scripts\backup.ps1 -Keep 14

Creates timestamped backups under BACKUP_ROOT (default: ..\backups relative to
the app root, i.e. C:\xampp2\htdocs\books1\backups). Prunes folders older than
-Keep days. Set DB creds via env vars if they differ from the defaults below.
#>
param(
    [int]$Keep = 14
)

$ErrorActionPreference = 'Stop'

$AppRoot   = Split-Path -Parent $PSScriptRoot
$BackupRoot = Join-Path (Split-Path -Parent $AppRoot) 'backups'
$DbHost    = $env:DB_HOST
if (-not $DbHost) { $DbHost = '127.0.0.1' }
$DbUser    = $env:DB_USERNAME
if (-not $DbUser) { $DbUser = 'root' }
$DbPass    = $env:DB_PASSWORD
$DbName    = $env:DB_DATABASE
if (-not $DbName) { $DbName = 'acc' }

$MysqlDump = Get-Command mysqldump -ErrorAction SilentlyContinue
if (-not $MysqlDump) { $MysqlDump = Get-Command 'C:\xampp2\mysql\bin\mysqldump.exe' -ErrorAction SilentlyContinue }
if (-not $MysqlDump) { throw 'mysqldump not found on PATH' }

$Stamp   = Get-Date -Format 'yyyyMMdd-HHmmss'
$Dest    = Join-Path $BackupRoot $Stamp
New-Item -ItemType Directory -Path $Dest -Force | Out-Null

Write-Host "Backing up to $Dest"

$sql = Join-Path $Dest "$DbName.sql"
$env:MYSQL_PWD = $DbPass
& $MysqlDump.Source -h $DbHost -u $DbUser --single-transaction --routines --triggers $DbName | Set-Content $sql -Encoding UTF8
Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
$sqlZip = Join-Path $Dest "$DbName.sql.zip"
Compress-Archive -Path $sql -DestinationPath $sqlZip -CompressionLevel Optimal
Remove-Item $sql -Force
Write-Host "Database dump: $sqlZip"

$AppData = @(
    (Join-Path $AppRoot 'storage\app'),
    (Join-Path $AppRoot 'public\uploads')
)
$filesZip = Join-Path $Dest 'app-files.zip'
foreach ($dir in $AppData) {
    if (Test-Path $dir) {
        Compress-Archive -Path (Join-Path $dir '*') -DestinationPath $filesZip -Update
    }
}
Write-Host "App files: $filesZip"

# Prune old backups
Get-ChildItem $BackupRoot -Directory -ErrorAction SilentlyContinue |
    Where-Object { $_.Name -match '^\d{8}-\d{6}$' -and (Get-Date).Subtract($_.LastWriteTime).Days -gt $Keep } |
    Remove-Item -Recurse -Force

Write-Host "Backup complete. Pruned backups older than $Keep days."

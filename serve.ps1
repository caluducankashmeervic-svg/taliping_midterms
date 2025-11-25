# Ensure we're in the right directory
Set-Location $PSScriptRoot

# Create cache files if they don't exist
$packagesPath = "bootstrap\cache\packages.php"
$servicesPath = "bootstrap\cache\services.php"

if (-not (Test-Path $packagesPath)) {
    "<?php return [];" | Out-File -FilePath $packagesPath -Encoding UTF8 -NoNewline
}

if (-not (Test-Path $servicesPath)) {
    "<?php return [];" | Out-File -FilePath $servicesPath -Encoding UTF8 -NoNewline
}

# Start the Laravel server
Write-Host "Starting Laravel development server..." -ForegroundColor Green
php artisan serve

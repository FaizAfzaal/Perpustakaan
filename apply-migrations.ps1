# PowerShell helper: runs migrations and clears caches for this Laravel project
Set-Location -Path (Split-Path -Path $MyInvocation.MyCommand.Definition -Parent)

Write-Host "Running migrations..."
php artisan migrate

if ($LASTEXITCODE -ne 0) {
    Write-Host "php artisan migrate failed with exit code $LASTEXITCODE" -ForegroundColor Red
    exit $LASTEXITCODE
}

Write-Host "Clearing caches..."
php artisan optimize:clear

Write-Host "Regenerating autoload files..."
composer dump-autoload

Write-Host "Done. Open your site and verify the error is resolved." -ForegroundColor Green

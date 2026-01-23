# dev.ps1 - Lanzar entorno de desarrollo completo

Write-Host "Starting development environment..." -ForegroundColor Green
Write-Host ""

# Servidor web
Write-Host "Starting web server on http://localhost:8000..." -ForegroundColor Cyan
Start-Process powershell -ArgumentList "-NoExit", "-Command", "composer start-server"

# Watch tests
Write-Host "Starting test watcher..." -ForegroundColor Cyan
Start-Process powershell -ArgumentList "-NoExit", "-Command", "composer watch-tests"

# Watch lint
Write-Host "Starting lint watcher..." -ForegroundColor Cyan
Start-Process powershell -ArgumentList "-NoExit", "-Command", "composer watch-lint"

Write-Host ""
Write-Host "Development environment running!" -ForegroundColor Green
Write-Host "- Server: http://localhost:8000" -ForegroundColor Yellow
Write-Host "- Tests: watching..." -ForegroundColor Yellow
Write-Host "- Lint: watching..." -ForegroundColor Yellow
Write-Host ""
Write-Host "Close the PowerShell windows to stop." -ForegroundColor Red
Write-Host "Watching tests and src for changes..." -ForegroundColor Green
Write-Host "Press Ctrl+C to stop" -ForegroundColor Yellow
Write-Host ""

# Ejecutar tests una vez al inicio
& composer test

$lastHash = ""

while ($true) {
    # Obtener todos los archivos PHP de src y tests
    $files = Get-ChildItem -Recurse -Filter *.php -Path src, tests
    
    # Crear hash de los timestamps
    $currentHash = ($files | ForEach-Object { $_.LastWriteTime.Ticks }) -join ""
    
    if ($currentHash -ne $lastHash -and $lastHash -ne "") {
        Clear-Host
        Write-Host "Change detected! Running tests..." -ForegroundColor Yellow
        Write-Host ""
        
        & composer test
        
        Write-Host ""
        Write-Host "Waiting for changes..." -ForegroundColor Green
    }
    
    $lastHash = $currentHash
    Start-Sleep -Milliseconds 500
}
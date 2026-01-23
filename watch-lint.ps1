while ($true) {
    $files = Get-ChildItem -Recurse -Filter *.php src
    foreach ($f in $files) {
        $mtime = $f.LastWriteTime
        Start-Sleep -Milliseconds 200
        if ($f.LastWriteTime -ne $mtime) {
            php vendor/bin/pint --test
            php vendor/bin/phpstan analyse
        }
    }
}

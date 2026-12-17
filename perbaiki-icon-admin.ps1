
$folders = @(
    "resources\views\admin",
    "resources\views\dashboard",
    "resources\views\layouts"
)

$files = foreach ($folder in $folders) {
    if (Test-Path $folder) {
        Get-ChildItem $folder -Recurse -Filter *.blade.php
    }
}

$map = @(
    @{ Old = 0x2302; New = '&#127968;' },
    @{ Old = 0x2659; New = '&#128101;' },
    @{ Old = 0x2661; New = '&#127978;' },
    @{ Old = 0x25A7; New = '&#128230;' },
    @{ Old = 0x25A4; New = '&#128450;&#65039;' },
    @{ Old = 0x25A3; New = '&#128717;&#65039;' },
    @{ Old = 0xFF04; New = '&#128179;' },
    @{ Old = 0xFF05; New = '&#128176;' }
)

$count = 0

foreach ($file in $files) {
    $content = [System.IO.File]::ReadAllText($file.FullName)
    $original = $content

    foreach ($item in $map) {
        $old = [string][char]$item.Old
        $content = $content.Replace($old, $item.New)
    }

    if ($content -ne $original) {
        Copy-Item $file.FullName "$($file.FullName).backup-icons" -Force
        [System.IO.File]::WriteAllText(
            $file.FullName,
            $content,
            (New-Object System.Text.UTF8Encoding($false))
        )
        $count++
        Write-Host "Diperbarui: $($file.Name)"
    }
}

Write-Host "Total file diperbarui: $count" -ForegroundColor Green

& "C:\laragon\bin\php\php-8.4.28-Win32-vs17-x64\php.exe" artisan view:clear

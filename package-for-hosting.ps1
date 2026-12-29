# Deste Çiçekçilik — Canlı Hosting Dağıtım Paketi Hazırlayıcı (PowerShell)
# Bu betik, projeyi canlı sunucuya yüklenmeye hazır temiz bir ZIP paketine dönüştürür.

Write-Host "==========================================================" -ForegroundColor Green
Write-Host " Deste Çiçekçilik — Canlı Hosting Paketi Hazırlanıyor... " -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green

$projectDir = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectDir

$phpBin = "C:\laragon\bin\php\php-8.4.25-Win32-vs17-x64\php.exe"
if (-not (Test-Path $phpBin)) {
    $phpBin = "php"
}

# 1. Vite Asset Derlemesi
Write-Host "`n[1/5] Vite üretim varlıkları derleniyor (npm run build)..." -ForegroundColor Cyan
npm run build

# 2. Canlı MySQL SQL Dump Üretimi
Write-Host "`n[2/5] Canlı MySQL SQL dökümü alınıyor (php artisan deste:export-sql)..." -ForegroundColor Cyan
& $phpBin artisan deste:export-sql

# 3. Görsellerin public/storage Senkronu
Write-Host "`n[3/5] Ürün ve Buket WebP görselleri public/storage altına senkronize ediliyor..." -ForegroundColor Cyan
$sourceImgDir = Join-Path $projectDir "storage\app\public\products"
$targetImgDir = Join-Path $projectDir "public\storage\products"

if (Test-Path $sourceImgDir) {
    if (-not (Test-Path $targetImgDir)) {
        New-Item -ItemType Directory -Path $targetImgDir -Force | Out-Null
    }
    Copy-Item -Path "$sourceImgDir\*.webp" -Destination $targetImgDir -Force
    Write-Host "   ✓ Ürün WebP görselleri public/storage/products klasörüne kopyalandı." -ForegroundColor Green
}

$sourceBouquetDir = Join-Path $projectDir "storage\app\public\bouquet"
$targetBouquetDir = Join-Path $projectDir "public\storage\bouquet"

if (Test-Path $sourceBouquetDir) {
    if (-not (Test-Path $targetBouquetDir)) {
        New-Item -ItemType Directory -Path $targetBouquetDir -Force | Out-Null
    }
    Copy-Item -Path "$sourceBouquetDir\*.webp" -Destination $targetBouquetDir -Force
    Write-Host "   ✓ Buket WebP görselleri public/storage/bouquet klasörüne kopyalandı." -ForegroundColor Green
}

# 4. Geçici Önbellekleri Temizle
Write-Host "`n[4/5] Geçici yerel önbellekler sıfırlanıyor..." -ForegroundColor Cyan
& $phpBin artisan deste:clear-cache

# 5. Dağıtım Paketi ZIP Oluşturma
Write-Host "`n[5/5] Canlı dağıtım ZIP paketi oluşturuluyor..." -ForegroundColor Cyan
$zipFile = Join-Path (Split-Path $projectDir -Parent) "deste-cicekcilik-canli-yayin.zip"
if (Test-Path $zipFile) {
    Remove-Item $zipFile -Force
}

# Sırlar (.env), veritabanı, loglar ve oturumlar pakete girmez.
$packageDir = Join-Path ([System.IO.Path]::GetTempPath()) "deste-canli-paket"
if (Test-Path $packageDir) {
    Remove-Item $packageDir -Recurse -Force
}
$excludeDirs = '.git', 'node_modules', '.github', 'tests', 'storage\logs', 'storage\framework\sessions', 'storage\framework\page-cache' |
    ForEach-Object { Join-Path $projectDir $_ }
robocopy $projectDir $packageDir /E /NFL /NDL /NJH /NJS /NP /XD $excludeDirs /XF '.env' '.env.*' '*.sqlite' '*.sql' '*.log' | Out-Null
foreach ($klasor in 'storage\logs', 'storage\framework\sessions', 'storage\framework\page-cache') {
    New-Item -ItemType Directory -Path (Join-Path $packageDir $klasor) -Force | Out-Null
}
Copy-Item (Join-Path $projectDir '.env.example') $packageDir

Compress-Archive -Path (Get-ChildItem -Path $packageDir -Force).FullName -DestinationPath $zipFile -CompressionLevel Optimal
Remove-Item $packageDir -Recurse -Force

Write-Host "`n==========================================================" -ForegroundColor Green
Write-Host " ✓ Canlı Yayın Paketi Başarıyla Hazırlandı!" -ForegroundColor Green
Write-Host " Paket Konumu: $zipFile" -ForegroundColor Yellow
Write-Host " SQL dökümü ve .env pakete girmez; dökümü phpMyAdmin'den ayrıca yükleyin." -ForegroundColor Yellow
Write-Host "==========================================================" -ForegroundColor Green

# ============================================================
# FD Group – Image Compression Script
# ============================================================
# This script compresses large JPEG/PNG images across the
# FD Group website using PowerShell + ImageMagick (magick.exe)
#
# REQUIREMENTS:
# - ImageMagick must be installed: https://imagemagick.org/script/download.php#windows
# - Run this script from PowerShell as Administrator
#
# USAGE:
# 1. Install ImageMagick
# 2. Open PowerShell in the project root: d:\FD_GROUP\FD_GROUP_TST
# 3. Run: .\compress-images.ps1
# ============================================================

$ErrorActionPreference = "Continue"
$projectRoot = "d:\FD_GROUP\FD_GROUP_TST"

# Check for ImageMagick
$magick = Get-Command "magick" -ErrorAction SilentlyContinue
if (-not $magick) {
    Write-Host "ERROR: ImageMagick not found. Please install it from:" -ForegroundColor Red
    Write-Host "https://imagemagick.org/script/download.php#windows" -ForegroundColor Yellow
    exit 1
}

Write-Host "ImageMagick found: $($magick.Source)" -ForegroundColor Green
Write-Host ""

# ---- Settings ----
$jpegQuality = 75      # JPEG quality (75 is a good balance of quality vs size)
$maxWidth    = 1920    # Max image width in pixels (resize if larger)
$maxHeight   = 1080    # Max image height
$convertToWebP = $true # Also generate .webp versions

$stats = @{
    "scanned"   = 0
    "skipped"   = 0
    "compressed"= 0
    "saved_kb"  = 0
}

# ---- Find all large images (>100KB) ----
$imageExtensions = @("*.jpg", "*.jpeg", "*.png")
$allImages = @()
foreach ($ext in $imageExtensions) {
    $allImages += Get-ChildItem -Path $projectRoot -Recurse -Filter $ext -File |
        Where-Object { $_.Length -gt 100KB }
}

Write-Host "Found $($allImages.Count) images larger than 100KB to process." -ForegroundColor Cyan
Write-Host "---------------------------------------------------"

foreach ($img in $allImages) {
    $stats.scanned++
    $originalSize = [math]::Round($img.Length / 1KB, 1)
    
    Write-Host "Processing: $($img.Name) ($originalSize KB)" -NoNewline
    
    try {
        # Compress in-place: resize if too large, optimize quality
        & magick "$($img.FullName)" `
            -resize "${maxWidth}x${maxHeight}>" `
            -quality $jpegQuality `
            -strip `
            -interlace Plane `
            "$($img.FullName)"
        
        $newSize = [math]::Round((Get-Item $img.FullName).Length / 1KB, 1)
        $savedKB = $originalSize - $newSize
        $stats.compressed++
        $stats.saved_kb += $savedKB
        
        Write-Host " → $newSize KB (saved $savedKB KB)" -ForegroundColor Green
        
        # ---- Generate WebP version ----
        if ($convertToWebP) {
            $webpPath = [System.IO.Path]::ChangeExtension($img.FullName, ".webp")
            & magick "$($img.FullName)" `
                -quality 80 `
                -define webp:method=6 `
                "$webpPath"
            $webpSize = [math]::Round((Get-Item $webpPath).Length / 1KB, 1)
            Write-Host "   → WebP: $($img.BaseName).webp ($webpSize KB)" -ForegroundColor DarkCyan
        }
        
    } catch {
        Write-Host " → ERROR: $_" -ForegroundColor Red
        $stats.skipped++
    }
}

Write-Host ""
Write-Host "====================================================" -ForegroundColor Cyan
Write-Host "COMPRESSION COMPLETE" -ForegroundColor Green
Write-Host "  Scanned  : $($stats.scanned) images"
Write-Host "  Compressed: $($stats.compressed) images"
Write-Host "  Skipped  : $($stats.skipped) images"
Write-Host "  Total saved: $([math]::Round($stats.saved_kb, 0)) KB ($([math]::Round($stats.saved_kb/1024, 2)) MB)"
Write-Host "====================================================" -ForegroundColor Cyan

Write-Host ""
Write-Host "NEXT STEPS after compression:" -ForegroundColor Yellow
Write-Host "1. Update HTML files to use .webp images where browser support is available"
Write-Host "2. Add <picture> elements with WebP + JPEG fallback for maximum compatibility"
Write-Host "3. Example:"
Write-Host '   <picture>'
Write-Host '     <source srcset="image.webp" type="image/webp">'
Write-Host '     <img src="image.jpg" alt="Description" loading="lazy" width="800" height="600">'
Write-Host '   </picture>'

# Run this script AFTER installing cwebp (Google WebP tools)
# Download from: https://developers.google.com/speed/webp/docs/precompiled
# Or install via: winget install Google.WebP

# Set quality (85 = excellent quality with ~70% size reduction)
$QUALITY = 85
$IMG_DIR = "d:\FD_GROUP\FD_GROUP_TST\img"

# Images to convert
$images = @(
    "im_vs_3dp_blog.png",
    "injection_molding_blog.png",
    "injection_molding_body.png",
    "about2.jpg"
)

foreach ($img in $images) {
    $input  = Join-Path $IMG_DIR $img
    $output = [System.IO.Path]::ChangeExtension((Join-Path $IMG_DIR $img), ".webp")

    if (Test-Path $input) {
        & cwebp -q $QUALITY $input -o $output
        $origSize = (Get-Item $input).length / 1KB
        $newSize  = (Get-Item $output).length / 1KB
        Write-Host "Converted: $img  ($([math]::Round($origSize))KB -> $([math]::Round($newSize))KB)"
    } else {
        Write-Host "Skipped (not found): $img"
    }
}

# Also compress the turning-milling-header which is 719KB
$headerImg = Join-Path $IMG_DIR "turning-milling-header_1.webp"
if (Test-Path $headerImg) {
    $recompressed = Join-Path $IMG_DIR "turning-milling-header_1_opt.webp"
    & cwebp -q 80 $headerImg -o $recompressed
    Write-Host "Recompressed: turning-milling-header_1.webp"
}

Write-Host "`nDone! After converting, update references in:"
Write-Host "  - injection-molding-vs-3d-printing.html"
Write-Host "  - what-is-injection-molding.html"
Write-Host "  - init_db.php"
Write-Host "  - blog.php (default fallback image)"

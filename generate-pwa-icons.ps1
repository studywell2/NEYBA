
Add-Type -AssemblyName System.Drawing

$sourcePath = "public\images\brand\neyba-logo.png"
$outputFolder = "public\images\pwa"

$source = [System.Drawing.Image]::FromFile(
    (Resolve-Path $sourcePath).Path
)

try {
    foreach ($size in @(192, 512)) {

        $bitmap = New-Object System.Drawing.Bitmap(
            $size,
            $size,
            [System.Drawing.Imaging.PixelFormat]::Format32bppArgb
        )

        $graphics = [System.Drawing.Graphics]::FromImage($bitmap)

        try {
            $graphics.Clear([System.Drawing.Color]::Transparent)

            $graphics.InterpolationMode =
                [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic

            $graphics.SmoothingMode =
                [System.Drawing.Drawing2D.SmoothingMode]::HighQuality

            $graphics.PixelOffsetMode =
                [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality

            $padding = [int]($size * 0.08)
            $available = $size - (2 * $padding)

            $scale = [Math]::Min(
                $available / $source.Width,
                $available / $source.Height
            )

            $width = [int]($source.Width * $scale)
            $height = [int]($source.Height * $scale)

            $x = [int](($size - $width) / 2)
            $y = [int](($size - $height) / 2)

            $graphics.DrawImage(
                $source,
                $x,
                $y,
                $width,
                $height
            )

            $outputPath = Join-Path $outputFolder "icon-$size.png"

            $bitmap.Save(
                $outputPath,
                [System.Drawing.Imaging.ImageFormat]::Png
            )

            Write-Host "Created: $outputPath"
        }
        finally {
            $graphics.Dispose()
            $bitmap.Dispose()
        }
    }
}
finally {
    $source.Dispose()
}

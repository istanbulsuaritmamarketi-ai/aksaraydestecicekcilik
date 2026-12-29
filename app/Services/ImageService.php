<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImageService
{
    /** Dosyanın içeriğine göre verilen uzantılar; kullanıcının yazdığı dosya adına güvenilmez. */
    private const UZANTILAR = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/heic' => 'heic',
        'image/heif' => 'heif',
        'image/avif' => 'avif',
    ];

    /** @throws ValidationException Dosya görsel değilse. */
    public static function guvenliUzanti(UploadedFile $file): string
    {
        return self::UZANTILAR[(string) $file->getMimeType()] ?? throw ValidationException::withMessages([
            'image' => 'Yalnızca JPG, PNG, WebP, GIF veya HEIC görsel yükleyebilirsiniz.',
        ]);
    }

    /**
     * Ürün fotoğrafını alır, WebP'ye dönüştürür ve 3 boyutta kaydeder:
     * - thumb: 320x320 (Kare, beyaz zemin korumalı, kırpma yok)
     * - card: 800x800 (Kare, vitrin ve mobil retina için kristal netlik, kırpma yok)
     * - detail: max 1600x1600 (Ultra yüksek çözünürlük, orijinal netlik)
     *
     * @return array{original: string, thumb: string, card: string, detail: string}
     */
    public function processProductImage(UploadedFile $file, string $folder = 'products'): array
    {
        $baseName = Str::ulid();
        $disk = Storage::disk('public');
        $directory = trim($folder, '/');
        $disk->makeDirectory($directory);

        // Orijinal dosyayı kaydet
        $originalExt = self::guvenliUzanti($file);
        $originalPath = "{$directory}/{$baseName}_orig.{$originalExt}";
        $disk->put($originalPath, file_get_contents($file->getRealPath()));

        // cPanel doğrudan erişim için public/storage içine de kopyala
        try {
            $publicOrig = public_path('storage/' . $originalPath);
            $dir = dirname($publicOrig);
            if (! is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            @file_put_contents($publicOrig, file_get_contents($file->getRealPath()));
        } catch (\Throwable) {}

        $sourceImage = $this->createImageFromFile($file->getRealPath());

        if (! $sourceImage) {
            // GD okuyamadıysa doğrudan orijinali kullan
            return [
                'original' => $originalPath,
                'thumb' => $originalPath,
                'card' => $originalPath,
                'detail' => $originalPath,
            ];
        }

        $origW = imagesx($sourceImage);
        $origH = imagesy($sourceImage);

        // 1. Thumbnail (320x320 Kare, çiçek kırpılmadan beyaz zemine ortalanır)
        $thumbPath = "{$directory}/{$baseName}_thumb.webp";
        $thumbImg = $this->resizeToSquare($sourceImage, $origW, $origH, 320);
        $this->saveWebp($thumbImg, $disk->path($thumbPath), 85);
        $this->syncToPublic($thumbImg, $thumbPath, 85);
        imagedestroy($thumbImg);

        // 2. Card (640x640 Kare, vitrin ve mobil retina için dengeli boyut, kırpma yok)
        $cardPath = "{$directory}/{$baseName}_card.webp";
        $cardImg = $this->resizeToSquare($sourceImage, $origW, $origH, 640);
        $this->saveWebp($cardImg, $disk->path($cardPath), 80);
        $this->syncToPublic($cardImg, $cardPath, 80);
        imagedestroy($cardImg);

        // 3. Detail (Orantılı max 1200px - hızlı ve net stüdyo görseli)
        $detailPath = "{$directory}/{$baseName}_detail.webp";
        $detailImg = $this->resizeProportional($sourceImage, $origW, $origH, 1200, 1200);
        $this->saveWebp($detailImg, $disk->path($detailPath), 82);
        $this->syncToPublic($detailImg, $detailPath, 82);
        imagedestroy($detailImg);

        imagedestroy($sourceImage);

        return [
            'original' => $originalPath,
            'thumb' => $thumbPath,
            'card' => $cardPath,
            'detail' => $detailPath,
        ];
    }

    /**
     * Kategori veya banner görselini WebP formatında optimize eder
     */
    public function processSingleImage(UploadedFile $file, string $folder, int $maxW = 1000, int $maxH = 1000): string
    {
        $baseName = Str::ulid();
        $disk = Storage::disk('public');
        $directory = trim($folder, '/');
        $disk->makeDirectory($directory);

        $path = "{$directory}/{$baseName}.webp";
        $sourceImage = $this->createImageFromFile($file->getRealPath());

        if (! $sourceImage) {
            $ext = self::guvenliUzanti($file);
            $fallback = "{$directory}/{$baseName}.{$ext}";
            $disk->put($fallback, file_get_contents($file->getRealPath()));

            try {
                $publicDir = public_path($directory);
                if (! is_dir($publicDir)) {
                    @mkdir($publicDir, 0755, true);
                }
                @file_put_contents(public_path($fallback), file_get_contents($file->getRealPath()));
            } catch (\Throwable) {}

            return $fallback;
        }

        $origW = imagesx($sourceImage);
        $origH = imagesy($sourceImage);
        $resized = $this->resizeProportional($sourceImage, $origW, $origH, $maxW, $maxH);

        $this->saveWebp($resized, $disk->path($path), 82);

        try {
            $publicDir = public_path($directory);
            if (! is_dir($publicDir)) {
                @mkdir($publicDir, 0755, true);
            }
            $this->saveWebp($resized, public_path($path), 90);
        } catch (\Throwable) {}

        imagedestroy($resized);
        imagedestroy($sourceImage);

        return $path;
    }

    public function createImageFromFile(string $path): ?\GdImage
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $info = @getimagesize($path);
        if (! $info) {
            return null;
        }

        return match ($info[2]) {
            IMAGETYPE_JPEG => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($path) : null,
            IMAGETYPE_PNG => function_exists('imagecreatefrompng') ? @imagecreatefrompng($path) : null,
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            default => null,
        } ?: null;
    }

    /**
     * Görseli orantısını bozmadan ve ASLA kırpmadan kare tuvalin ortasına yerleştirir.
     * Arka planı saf beyaz (#FFFFFF) yapar.
     */
    public function resizeToSquare(\GdImage $src, int $srcW, int $srcH, int $targetSize): \GdImage
    {
        $dst = imagecreatetruecolor($targetSize, $targetSize);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $targetSize, $targetSize, $white);

        // min() kullanarak görselin hiçbir kısmının kesilmemesini (crop olmamasını) sağlıyoruz
        $scale = min($targetSize / $srcW, $targetSize / $srcH);
        $newW = (int) round($srcW * $scale);
        $newH = (int) round($srcH * $scale);
        $dstX = (int) round(($targetSize - $newW) / 2);
        $dstY = (int) round(($targetSize - $newH) / 2);

        imagecopyresampled($dst, $src, $dstX, $dstY, 0, 0, $newW, $newH, $srcW, $srcH);

        return $dst;
    }

    public function resizeProportional(\GdImage $src, int $srcW, int $srcH, int $maxW, int $maxH): \GdImage
    {
        if ($srcW <= $maxW && $srcH <= $maxH) {
            $dst = imagecreatetruecolor($srcW, $srcH);
            imagecopy($dst, $src, 0, 0, 0, 0, $srcW, $srcH);

            return $dst;
        }

        $scale = min($maxW / $srcW, $maxH / $srcH);
        $newW = (int) round($srcW * $scale);
        $newH = (int) round($srcH * $scale);

        $dst = imagecreatetruecolor($newW, $newH);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $newW, $newH, $white);

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

        return $dst;
    }

    public function saveWebp(\GdImage $img, string $destinationPath, int $quality = 90): bool
    {
        $dir = dirname($destinationPath);
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        if (function_exists('imagewebp')) {
            return @imagewebp($img, $destinationPath, $quality);
        }

        return @imagejpeg($img, $destinationPath, $quality);
    }

    private function syncToPublic(\GdImage $img, string $relativePath, int $quality): void
    {
        try {
            $publicDest = public_path('storage/' . $relativePath);
            $this->saveWebp($img, $publicDest, $quality);
        } catch (\Throwable) {}
    }
}

<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Ürün fotoğrafını alır, WebP'ye dönüştürür ve 3 boyutta kaydeder:
     * - thumb: 320x320 (Kare, beyaz zemin korumalı, kırpma yok)
     * - card: 640x640 (Kare, vitrin için optimize)
     * - detail: max 1200x1200 (Yüksek çözünürlük)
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
        $originalExt = $file->getClientOriginalExtension() ?: 'jpg';
        $originalPath = "{$directory}/{$baseName}_orig.{$originalExt}";
        $disk->put($originalPath, file_get_contents($file->getRealPath()));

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
        $this->saveWebp($thumbImg, $disk->path($thumbPath), 82);
        imagedestroy($thumbImg);

        // 2. Card (640x640 Kare, vitrin ve mobil için kristal netlik)
        $cardPath = "{$directory}/{$baseName}_card.webp";
        $cardImg = $this->resizeToSquare($sourceImage, $origW, $origH, 640);
        $this->saveWebp($cardImg, $disk->path($cardPath), 85);
        imagedestroy($cardImg);

        // 3. Detail (Orantılı max 1200px)
        $detailPath = "{$directory}/{$baseName}_detail.webp";
        $detailImg = $this->resizeProportional($sourceImage, $origW, $origH, 1200, 1200);
        $this->saveWebp($detailImg, $disk->path($detailPath), 88);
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
    public function processSingleImage(UploadedFile $file, string $folder, int $maxW = 800, int $maxH = 800): string
    {
        $baseName = Str::ulid();
        $disk = Storage::disk('public');
        $directory = trim($folder, '/');
        $disk->makeDirectory($directory);

        $path = "{$directory}/{$baseName}.webp";
        $sourceImage = $this->createImageFromFile($file->getRealPath());

        if (! $sourceImage) {
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $fallback = "{$directory}/{$baseName}.{$ext}";
            $disk->put($fallback, file_get_contents($file->getRealPath()));

            // Ayrıca doğrudan public/$directory içine de kaydet (cPanel / symlink bağımsız erişim)
            try {
                $publicDir = public_path($directory);
                if (! is_dir($publicDir)) {
                    @mkdir($publicDir, 0755, true);
                }
                @file_put_contents(public_path($fallback), file_get_contents($file->getRealPath()));
            } catch (\Throwable) {
                // Sessizce devam et
            }

            return $fallback;
        }

        $origW = imagesx($sourceImage);
        $origH = imagesy($sourceImage);
        $resized = $this->resizeProportional($sourceImage, $origW, $origH, $maxW, $maxH);

        $this->saveWebp($resized, $disk->path($path), 85);

        // Ayrıca doğrudan public/$directory içine de kaydet (cPanel / symlink bağımsız erişim)
        try {
            $publicDir = public_path($directory);
            if (! is_dir($publicDir)) {
                @mkdir($publicDir, 0755, true);
            }
            $this->saveWebp($resized, public_path($path), 85);
        } catch (\Throwable) {
            // Sessizce devam et
        }

        imagedestroy($resized);
        imagedestroy($sourceImage);

        return $path;
    }

    private function createImageFromFile(string $path): ?\GdImage
    {
        $info = @getimagesize($path);
        if (! $info) {
            return null;
        }

        return match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            default => null,
        } ?: null;
    }

    private function resizeToSquare(\GdImage $src, int $srcW, int $srcH, int $targetSize): \GdImage
    {
        $dst = imagecreatetruecolor($targetSize, $targetSize);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $targetSize, $targetSize, $white);

        $scale = max($targetSize / $srcW, $targetSize / $srcH);
        $newW = (int) round($srcW * $scale);
        $newH = (int) round($srcH * $scale);
        $dstX = (int) round(($targetSize - $newW) / 2);
        $dstY = (int) round(($targetSize - $newH) / 2);

        imagecopyresampled($dst, $src, $dstX, $dstY, 0, 0, $newW, $newH, $srcW, $srcH);

        return $dst;
    }

    private function resizeProportional(\GdImage $src, int $srcW, int $srcH, int $maxW, int $maxH): \GdImage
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

    private function saveWebp(\GdImage $img, string $destinationPath, int $quality = 85): bool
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
}

<?php

namespace App\Console\Commands;

use App\Models\ProductImage;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class RegenerateProductImages extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'deste:regenerate-images {--product= : Belirli bir ürün ID}';

    /**
     * The console command description.
     */
    protected $description = 'Orijinal fotoğrafları kullanarak tüm ürün görsellerini kristal netlikte (kırpmasız ve yüksek çözünürlüklü) yeniden üretir.';

    public function handle(ImageService $imageService): int
    {
        $this->info('Ürün görselleri kristal netlik için yeniden optimize ediliyor...');

        $query = ProductImage::query();
        if ($productId = $this->option('product')) {
            $query->where('product_id', $productId);
        }

        $images = $query->get();
        $disk = Storage::disk('public');
        $success = 0;
        $skipped = 0;

        $bar = $this->output->createProgressBar($images->count());
        $bar->start();

        foreach ($images as $img) {
            $origPath = $img->original_path;
            if (! $origPath || ! $disk->exists($origPath)) {
                $skipped++;
                $bar->advance();
                continue;
            }

            $realPath = $disk->path($origPath);
            $sourceImage = $imageService->createImageFromFile($realPath);
            if (! $sourceImage) {
                $skipped++;
                $bar->advance();
                continue;
            }

            $origW = imagesx($sourceImage);
            $origH = imagesy($sourceImage);

            // 1. Thumb (320x320)
            if ($img->thumb_path) {
                $thumbImg = $imageService->resizeToSquare($sourceImage, $origW, $origH, 320);
                $imageService->saveWebp($thumbImg, $disk->path($img->thumb_path), 85);
                try {
                    $pubThumb = public_path('storage/' . $img->thumb_path);
                    $imageService->saveWebp($thumbImg, $pubThumb, 85);
                } catch (\Throwable) {}
                imagedestroy($thumbImg);
            }

            // 2. Card (800x800 - Retina & Kristal Netlik)
            if ($img->card_path) {
                $cardImg = $imageService->resizeToSquare($sourceImage, $origW, $origH, 800);
                $imageService->saveWebp($cardImg, $disk->path($img->card_path), 92);
                try {
                    $pubCard = public_path('storage/' . $img->card_path);
                    $imageService->saveWebp($cardImg, $pubCard, 92);
                } catch (\Throwable) {}
                imagedestroy($cardImg);
            }

            // 3. Detail (1600x1600 Proportional - Stüdyo Çözünürlüğü)
            if ($img->detail_path) {
                $detailImg = $imageService->resizeProportional($sourceImage, $origW, $origH, 1600, 1600);
                $imageService->saveWebp($detailImg, $disk->path($img->detail_path), 95);
                try {
                    $pubDetail = public_path('storage/' . $img->detail_path);
                    $imageService->saveWebp($detailImg, $pubDetail, 95);
                } catch (\Throwable) {}
                imagedestroy($detailImg);
            }

            // Orijinal dosyanın da public/storage içinde olduğundan emin ol
            try {
                $pubOrig = public_path('storage/' . $origPath);
                $dir = dirname($pubOrig);
                if (! is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                if (! file_exists($pubOrig)) {
                    @copy($realPath, $pubOrig);
                }
            } catch (\Throwable) {}

            imagedestroy($sourceImage);
            $success++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("✓ Toplam {$success} ürün görseli yüksek çözünürlükte ve kırpılmadan yeniden üretildi.");
        if ($skipped > 0) {
            $this->comment("! {$skipped} görsel orijinal dosyası bulunamadığı için atlandı.");
        }

        return self::SUCCESS;
    }
}

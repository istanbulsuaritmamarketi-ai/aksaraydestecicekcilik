<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportToMysqlCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'deste:export-sql {--path= : Çıktı dosya yolu}';

    /**
     * The console command description.
     */
    protected $description = 'Mevcut veritabanı içeriğini cPanel/Plesk phpMyAdmin için hazır SQL dosyasına aktarır';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $outputPath = $this->option('path') ?: database_path('deste_cicekcilik_canli_dump.sql');

        $this->info("Veritabanı dışa aktarılıyor: {$outputPath}");

        $tables = [
            'users',
            'categories',
            'products',
            'product_variants',
            'product_images',
            'delivery_regions',
            'delivery_time_slots',
            'card_notes',
            'settings',
            'feature_flags',
            'reviews',
            'blog_posts',
            'custom_bouquet_items',
        ];

        $sql = "-- ========================================================\n";
        $sql .= "-- Deste Çiçekçilik — Canlı Hosting phpMyAdmin SQL İçe Aktarım\n";
        $sql .= "-- Tarih: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- ========================================================\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            if (! DB::getSchemaBuilder()->hasTable($table)) {
                continue;
            }

            $rows = DB::table($table)->get();
            $count = $rows->count();
            $this->comment("Tablo işleniyor: {$table} ({$count} kayıt)");

            if ($count === 0) {
                continue;
            }

            $sql .= "-- --------------------------------------------------------\n";
            $sql .= "-- Tablo verileri: {$table}\n";
            $sql .= "-- --------------------------------------------------------\n";

            foreach ($rows as $row) {
                $rowArray = (array) $row;
                $columns = array_keys($rowArray);
                $values = array_values($rowArray);

                $escapedColumns = array_map(fn($col) => "`{$col}`", $columns);
                $escapedValues = array_map(function ($val) {
                    if ($val === null) {
                        return 'NULL';
                    }
                    if (is_numeric($val) && ! is_string($val)) {
                        return $val;
                    }
                    if (is_bool($val)) {
                        return $val ? '1' : '0';
                    }
                    $escaped = str_replace(
                        ["\\", "\0", "\n", "\r", "'", '"', "\x1a"],
                        ["\\\\", "\\0", "\\n", "\\r", "\\'", '\\"', "\\Z"],
                        (string) $val
                    );
                    return "'{$escaped}'";
                }, $values);

                $sql .= "INSERT INTO `{$table}` (" . implode(', ', $escapedColumns) . ") VALUES (" . implode(', ', $escapedValues) . ") ON DUPLICATE KEY UPDATE `id`=`id`;\n";
            }

            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        File::put($outputPath, $sql);

        $this->info("✓ SQL dışa aktarımı tamamlandı: {$outputPath} (" . round(filesize($outputPath) / 1024, 2) . " KB)");

        return self::SUCCESS;
    }
}

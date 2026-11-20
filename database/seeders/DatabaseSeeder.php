<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CoreFoundationSeeder::class,
            CatalogFoundationSeeder::class,
            CardNoteSeeder::class,
            RealCatalogSeeder::class,
        ]);
    }
}

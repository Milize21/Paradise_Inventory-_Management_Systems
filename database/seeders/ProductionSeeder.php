<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

/**
 * Seed minimal untuk produksi: tanpa data demo.
 * Jalankan: php artisan db:seed --class=ProductionSeeder --force
 * Lalu:     php artisan companies:sync-logos
 */
class ProductionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            DivisionSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
        ]);
    }
}

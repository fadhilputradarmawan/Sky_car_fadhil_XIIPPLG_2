<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil semua seeder dalam urutan logis
        $this->call([
            userseeder::class,
            produkseeder::class,
            transaksiseeder::class,
            detail_transaksiseeder::class,
            pesananseeder::class,
        ]);
    }
}

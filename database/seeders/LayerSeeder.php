<?php

namespace Database\Seeders;

use App\Models\MapLayer;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class LayerSeeder extends Seeder
{
    public function run(): void
    {
        Wilayah::query()->select('kategori')->distinct()->pluck('kategori')->each(function ($nama) {
            MapLayer::firstOrCreate(['nama' => $nama], ['warna' => '#167c5a', 'aktif' => true]);
        });
    }
}

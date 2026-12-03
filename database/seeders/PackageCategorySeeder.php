<?php

namespace Database\Seeders;

use App\Models\PackageCategory;
use Illuminate\Database\Seeder;

class PackageCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Inbound', 'slug' => 'inbound', 'description' => 'Paket wisata ke destinasi dalam negeri.'],
            ['name' => 'Outbound', 'slug' => 'outbound', 'description' => 'Paket perjalanan ke destinasi luar negeri.'],
            ['name' => 'Biz Trip', 'slug' => 'biztrip', 'description' => 'Paket perjalanan bisnis, meeting, dan konferensi.'],
            ['name' => 'Transport', 'slug' => 'transport', 'description' => 'Layanan transportasi perjalanan.'],
        ] as $category) {
            PackageCategory::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}

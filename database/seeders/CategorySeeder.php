<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Novel', 'description' => 'Karya sastra fiksi, roman, dan cerita naratif.'],
            ['category_name' => 'Bisnis', 'description' => 'Buku manajemen, kewirausahaan, keuangan, dan pengembangan diri.'],
            ['category_name' => 'Pendidikan', 'description' => 'Buku ajar, pedagogi, dan literatur akademik.'],
            ['category_name' => 'Sains', 'description' => 'Literatur ilmu pengetahuan alam, fisika, biologi, dan astronomi.'],
            ['category_name' => 'Sejarah', 'description' => 'Catatan sejarah dunia, peradaban, dan sejarah Indonesia.'],
            ['category_name' => 'Teknologi', 'description' => 'Pemrograman, rekayasa perangkat lunak, data, dan sistem informasi.'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['category_name' => $category['category_name']],
                ['description' => $category['description']]
            );
        }
    }
}

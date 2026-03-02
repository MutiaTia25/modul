<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            [
                'nama_kategori' => 'Teknologi',
                'deskripsi' => 'Kategori buku tentang teknologi dan pemrograman'
            ],
            [
                'nama_kategori' => 'Sains',
                'deskripsi' => 'Kategori buku tentang ilmu pengetahuan'
            ],
            [
                'nama_kategori' => 'Sastra',
                'deskripsi' => 'Kategori buku tentang karya sastra dan cerita'
            ],
        ]);
    }
}
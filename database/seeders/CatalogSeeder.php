<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\RepositoryItem;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Judul dan penulis di bawah ini fiktif, hanya data uji.
        $catalog = [
            'Pemrograman' => [
                ['Dasar Pemrograman Web', 'Andi Pratama', 5],
                ['Belajar Laravel dari Nol', 'Dewi Lestyani', 3],
                ['Algoritma untuk Pemula', 'Bima Santosa', 4],
                ['Pemrograman PHP Praktis', 'Citra Handayani', 2],
            ],
            'Basis Data' => [
                ['Perancangan Basis Data', 'Eka Wijaya', 3],
                ['Panduan MySQL', 'Fajar Nugraha', 1],
            ],
            'Jaringan' => [
                ['Pengantar Jaringan Komputer', 'Gilang Ramadhan', 2],
                ['Keamanan Jaringan Dasar', 'Hana Permata', 0],
            ],
            'Manajemen' => [
                ['Manajemen Proyek Sistem Informasi', 'Indra Kusuma', 3],
                ['Analisis dan Desain Sistem', 'Joko Susanto', 4],
            ],
        ];

        foreach ($catalog as $categoryName => $books) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($books as [$title, $author, $stock]) {
                Book::withTrashed()->firstOrCreate(['title' => $title], [
                    'category_id' => $category->id,
                    'author' => $author,
                    'publisher' => 'Penerbit Contoh',
                    'publication_year' => 2024,
                    'description' => 'Data buku contoh untuk pengujian.',
                    'stock' => $stock,
                ]);
            }
        }

        $works = [
            'Sistem Informasi Inventaris Berbasis Web',
            'Penerapan Metode Waterfall pada Aplikasi Akademik',
            'Analisis Keamanan Jaringan Nirkabel',
        ];

        foreach ($works as $index => $title) {
            RepositoryItem::firstOrCreate(['external_id' => 'SIM-'.($index + 1)], [
                'title' => '[SIMULASI] '.$title,
                'author' => 'Penulis Contoh '.($index + 1),
                'publication_date' => '2025-08-01',
                'abstract' => 'Metadata simulasi, bukan data repository kampus.',
                'is_simulation' => true,
            ]);
        }
    }
}

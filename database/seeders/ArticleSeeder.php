<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('articles')->insert([
        [
            'judul_artikel' => 'Belajar Laravel',
            'isi_artikel' => 'Laravel adalah framework PHP yang sangat populer untuk pengembangan web.',
            'penulis_artikel' => 'John Doe',
            'status_artikel' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'judul_artikel' => 'Panduan Vue.js',
            'isi_artikel' => 'Vue.js adalah framework JavaScript progresif untuk membangun antarmuka pengguna.',
            'penulis_artikel' => 'Jane Smith',
            'status_artikel' => 'draft',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'judul_artikel' => 'Mengenal Inertia.js',
            'isi_artikel' => 'Inertia.js memungkinkan Anda membangun aplikasi SPA menggunakan server-side routing.',
            'penulis_artikel' => 'Alice Johnson',
            'status_artikel' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]

    ]);
    }
}

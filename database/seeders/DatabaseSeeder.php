<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Pustakawan',
            'email' => 'admin@perpustakaan.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Siswa Teladan',
            'email' => 'siswa@sekolah.com',
            'password' => 'password',
            'role' => 'siswa',
            'nisn' => '1234567890',
            'kelas' => 'XII',
            'jurusan' => 'RPL'
        ]);

        $katFiksi = \App\Models\Category::create(['name' => 'Fiksi', 'slug' => 'fiksi']);
        $katSastra = \App\Models\Category::create(['name' => 'Sastra', 'slug' => 'sastra']);
        $katSelfDev = \App\Models\Category::create(['name' => 'Self Improvement', 'slug' => 'self-improvement']);
        $katSains = \App\Models\Category::create(['name' => 'Sains & Teknologi', 'slug' => 'sains-teknologi']);

        \App\Models\Book::create([
            'title' => 'Laut Bercerita',
            'slug' => 'laut-bercerita',
            'category_id' => $katFiksi->id,
            'author' => 'Leila S. Chudori',
            'description' => 'Sebuah novel tentang persahabatan, cinta, dan pengkhianatan.',
            'cover' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=800&auto=format&fit=crop',
            'stock' => 23,
            'rating' => 4.0,
            'reviews_count' => 39,
            'views' => 120
        ]);

        \App\Models\Book::create([
            'title' => 'Bumi Manusia',
            'slug' => 'bumi-manusia',
            'category_id' => $katSastra->id,
            'author' => 'Pramoedya Ananta Toer',
            'description' => 'Kisah Minke di masa kolonial.',
            'cover' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=800&auto=format&fit=crop',
            'stock' => 15,
            'rating' => 4.8,
            'reviews_count' => 85,
            'views' => 250
        ]);

        \App\Models\Book::create([
            'title' => 'Filosofi Teras',
            'slug' => 'filosofi-teras',
            'category_id' => $katSelfDev->id,
            'author' => 'Henry Manampiring',
            'description' => 'Panduan stoikisme untuk generasi masa kini.',
            'cover' => 'https://images.unsplash.com/photo-1589998059171-988d887df646?q=80&w=800&auto=format&fit=crop',
            'stock' => 10,
            'rating' => 4.5,
            'reviews_count' => 120,
            'views' => 300
        ]);
    }
}

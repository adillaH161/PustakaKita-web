<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Ulasan;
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
        // Create admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin'
        ]);

        // Create petugas user
        User::factory()->create([
            'name' => 'Petugas',
            'email' => 'petugas@example.com',
            'role' => 'petugas'
        ]);

        // Create regular users
        $user1 = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'role' => 'user'
        ]);

        $user2 = User::factory()->create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'role' => 'user'
        ]);

        $user3 = User::factory()->create([
            'name' => 'Ahmad Rahman',
            'email' => 'ahmad@example.com',
            'role' => 'user'
        ]);

        $user4 = User::factory()->create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'role' => 'user'
        ]);

        $user5 = User::factory()->create([
            'name' => 'Raka Wijaya',
            'email' => 'raka@example.com',
            'role' => 'user'
        ]);

        // Seed kategori
        Kategori::create([
            'nama' => 'Fiksi',
            'deskripsi' => 'Buku-buku fiksi dan imajinasi',
            'foto' => 'https://images.unsplash.com/photo-1507842217343-583f20270319?w=500&h=300&fit=crop',
        ]);

        Kategori::create([
            'nama' => 'Fiksi Horor',
            'deskripsi' => 'Cerita-cerita menakutkan dan misterius',
            'foto' => 'https://images.unsplash.com/photo-1507842217343-583f20270319?w=500&h=300&fit=crop',
        ]);

        Kategori::create([
            'nama' => 'Education',
            'deskripsi' => 'Buku-buku edukatif dan pembelajaran',
            'foto' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=500&h=300&fit=crop',
        ]);

        // Seed dummy ulasan for buku_id 1, 2, 3, 4
        Ulasan::create([
            'buku_id' => 1,
            'user_id' => $user1->id,
            'parent_id' => null,
            'rating' => 5,
            'teks' => 'Buku ini sangat bagus! Ceritanya menarik dan membuat saya terpikat dari halaman pertama. Saya merekomendasikan buku ini untuk semua orang yang suka membaca fiksi.'
        ]);

        Ulasan::create([
            'buku_id' => 1,
            'user_id' => $user2->id,
            'parent_id' => null,
            'rating' => 4,
            'teks' => 'Sangat menarik, meski ada beberapa bagian yang terasa lambat. Secara keseluruhan, buku yang wajib dibaca!'
        ]);

        Ulasan::create([
            'buku_id' => 1,
            'user_id' => $user3->id,
            'parent_id' => null,
            'rating' => 5,
            'teks' => 'Masterpiece! Saya tidak bisa berhenti membaca sampai selesai. Ending-nya sangat memuaskan.'
        ]);

        Ulasan::create([
            'buku_id' => 2,
            'user_id' => $user2->id,
            'parent_id' => null,
            'rating' => 4,
            'teks' => 'Buku horor yang seru dan mendebarkan. Cocok untuk yang mencari sensasi ketakutan yang sehat.'
        ]);

        Ulasan::create([
            'buku_id' => 2,
            'user_id' => $user4->id,
            'parent_id' => null,
            'rating' => 3,
            'teks' => 'Lumayan, tapi ada cerita yang terlalu membosankan di bagian tengah.'
        ]);

        Ulasan::create([
            'buku_id' => 3,
            'user_id' => $user1->id,
            'parent_id' => null,
            'rating' => 5,
            'teks' => 'Buku pendidikan yang sangat informatif dan mudah dipahami. Saya belajar banyak hal baru dari buku ini.'
        ]);

        Ulasan::create([
            'buku_id' => 3,
            'user_id' => $user5->id,
            'parent_id' => null,
            'rating' => 4,
            'teks' => 'Konten berkualitas tinggi, meskipun beberapa bagian bisa lebih detail.'
        ]);

        Ulasan::create([
            'buku_id' => 4,
            'user_id' => $user3->id,
            'parent_id' => null,
            'rating' => 5,
            'teks' => 'Fantastis! Buku ini membuka mata saya tentang banyak hal. Sangat direkomendasikan!'
        ]);

        Ulasan::create([
            'buku_id' => 4,
            'user_id' => $user4->id,
            'parent_id' => null,
            'rating' => 4,
            'teks' => 'Bagus sekali, tapi harganya sedikit mahal untuk panjang bukunya.'
        ]);
    }
}


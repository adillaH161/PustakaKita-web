<?php

namespace Database\Seeders;

use App\Models\Ulasan;
use App\Models\User;
use App\Models\LikeUlasan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UlasanSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed ulasan data.
     */
    public function run(): void
    {
        // Get or create regular users
        $user1 = User::firstOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => bcrypt('password'),
                'role' => 'user'
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'siti@example.com'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => bcrypt('password'),
                'role' => 'user'
            ]
        );

        $user3 = User::firstOrCreate(
            ['email' => 'ahmad@example.com'],
            [
                'name' => 'Ahmad Rahman',
                'password' => bcrypt('password'),
                'role' => 'user'
            ]
        );

        $user4 = User::firstOrCreate(
            ['email' => 'dewi@example.com'],
            [
                'name' => 'Dewi Lestari',
                'password' => bcrypt('password'),
                'role' => 'user'
            ]
        );

        $user5 = User::firstOrCreate(
            ['email' => 'raka@example.com'],
            [
                'name' => 'Raka Wijaya',
                'password' => bcrypt('password'),
                'role' => 'user'
            ]
        );

        // Seed dummy ulasan for buku_id 1, 2, 3, 4
        $ulasan1 = Ulasan::firstOrCreate(
            ['buku_id' => 1, 'user_id' => $user1->id, 'parent_id' => null],
            [
                'rating' => 5,
                'teks' => 'Buku ini sangat bagus! Ceritanya menarik dan membuat saya terpikat dari halaman pertama. Saya merekomendasikan buku ini untuk semua orang yang suka membaca fiksi.'
            ]
        );

        $ulasan2 = Ulasan::firstOrCreate(
            ['buku_id' => 1, 'user_id' => $user2->id, 'parent_id' => null],
            [
                'rating' => 4,
                'teks' => 'Sangat menarik, meski ada beberapa bagian yang terasa lambat. Secara keseluruhan, buku yang wajib dibaca!'
            ]
        );

        $ulasan3 = Ulasan::firstOrCreate(
            ['buku_id' => 1, 'user_id' => $user3->id, 'parent_id' => null],
            [
                'rating' => 5,
                'teks' => 'Masterpiece! Saya tidak bisa berhenti membaca sampai selesai. Ending-nya sangat memuaskan.'
            ]
        );

        $ulasan4 = Ulasan::firstOrCreate(
            ['buku_id' => 2, 'user_id' => $user2->id, 'parent_id' => null],
            [
                'rating' => 4,
                'teks' => 'Buku horor yang seru dan mendebarkan. Cocok untuk yang mencari sensasi ketakutan yang sehat.'
            ]
        );

        $ulasan5 = Ulasan::firstOrCreate(
            ['buku_id' => 2, 'user_id' => $user4->id, 'parent_id' => null],
            [
                'rating' => 3,
                'teks' => 'Lumayan, tapi ada cerita yang terlalu membosankan di bagian tengah.'
            ]
        );

        $ulasan6 = Ulasan::firstOrCreate(
            ['buku_id' => 3, 'user_id' => $user1->id, 'parent_id' => null],
            [
                'rating' => 5,
                'teks' => 'Buku pendidikan yang sangat informatif dan mudah dipahami. Saya belajar banyak hal baru dari buku ini.'
            ]
        );

        $ulasan7 = Ulasan::firstOrCreate(
            ['buku_id' => 3, 'user_id' => $user5->id, 'parent_id' => null],
            [
                'rating' => 4,
                'teks' => 'Konten berkualitas tinggi, meskipun beberapa bagian bisa lebih detail.'
            ]
        );

        $ulasan8 = Ulasan::firstOrCreate(
            ['buku_id' => 4, 'user_id' => $user3->id, 'parent_id' => null],
            [
                'rating' => 5,
                'teks' => 'Fantastis! Buku ini membuka mata saya tentang banyak hal. Sangat direkomendasikan!'
            ]
        );

        $ulasan9 = Ulasan::firstOrCreate(
            ['buku_id' => 4, 'user_id' => $user4->id, 'parent_id' => null],
            [
                'rating' => 4,
                'teks' => 'Bagus sekali, tapi harganya sedikit mahal untuk panjang bukunya.'
            ]
        );

        // Add dummy likes dengan jumlah berbeda-beda
        // Ulasan 1: 8 likes
        for ($i = 2; $i <= 5; $i++) {
            LikeUlasan::firstOrCreate(
                ['ulasan_id' => $ulasan1->id, 'user_id' => $i],
            );
        }
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan1->id, 'user_id' => $user2->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan1->id, 'user_id' => $user3->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan1->id, 'user_id' => $user4->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan1->id, 'user_id' => $user5->id]);

        // Ulasan 2: 5 likes
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan2->id, 'user_id' => $user1->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan2->id, 'user_id' => $user3->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan2->id, 'user_id' => $user4->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan2->id, 'user_id' => $user5->id]);

        // Ulasan 3: 12 likes
        for ($i = 1; $i <= 5; $i++) {
            LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan3->id, 'user_id' => $i]);
        }

        // Ulasan 4: 7 likes
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan4->id, 'user_id' => $user1->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan4->id, 'user_id' => $user3->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan4->id, 'user_id' => $user5->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan4->id, 'user_id' => 2]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan4->id, 'user_id' => 3]);

        // Ulasan 5: 3 likes
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan5->id, 'user_id' => $user2->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan5->id, 'user_id' => $user3->id]);

        // Ulasan 6: 10 likes
        for ($i = 1; $i <= 5; $i++) {
            LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan6->id, 'user_id' => $i]);
        }

        // Ulasan 7: 6 likes
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan7->id, 'user_id' => $user1->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan7->id, 'user_id' => $user2->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan7->id, 'user_id' => $user3->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan7->id, 'user_id' => $user4->id]);

        // Ulasan 8: 9 likes
        for ($i = 1; $i <= 4; $i++) {
            LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan8->id, 'user_id' => $i]);
        }

        // Ulasan 9: 4 likes
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan9->id, 'user_id' => $user1->id]);
        LikeUlasan::firstOrCreate(['ulasan_id' => $ulasan9->id, 'user_id' => $user2->id]);
    }
}


<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Buku;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]
        );

        // Create Petugas
        User::firstOrCreate(
            ['email' => 'petugas@example.com'],
            [
                'name' => 'Petugas',
                'password' => Hash::make('password'),
                'role' => 'petugas'
            ]
        );

        // Create Users
        for ($i = 1; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => "user$i@example.com"],
                [
                    'name' => "User $i",
                    'password' => Hash::make('password'),
                    'role' => 'user'
                ]
            );
        }

        // Create Categories
        $categories = [
            ['nama' => 'Fiction', 'deskripsi' => 'Fiction novels and stories'],
            ['nama' => 'Science', 'deskripsi' => 'Science and technology'],
            ['nama' => 'History', 'deskripsi' => 'History and biography'],
            ['nama' => 'Children', 'deskripsi' => 'Books for children'],
        ];

        foreach ($categories as $cat) {
            Kategori::firstOrCreate(['nama' => $cat['nama']], $cat);
        }

        // Create Books
        $books = [
            ['judul' => 'The Great Gatsby', 'pengarang' => 'F. Scott Fitzgerald', 'penerbit' => 'Penguin', 'kategori_id' => 1, 'stok' => 5],
            ['judul' => 'To Kill a Mockingbird', 'pengarang' => 'Harper Lee', 'penerbit' => 'Penguin', 'kategori_id' => 1, 'stok' => 3],
            ['judul' => 'A Brief History of Time', 'pengarang' => 'Stephen Hawking', 'penerbit' => 'Bantam', 'kategori_id' => 2, 'stok' => 2],
            ['judul' => 'Sapiens', 'pengarang' => 'Yuval Noah Harari', 'penerbit' => 'Harper', 'kategori_id' => 3, 'stok' => 4],
        ];

        foreach ($books as $book) {
            Buku::firstOrCreate(
                ['judul' => $book['judul']],
                $book
            );
        }
    }
}

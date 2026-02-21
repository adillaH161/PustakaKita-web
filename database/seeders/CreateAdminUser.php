<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (User::where('email', 'admin@pustakakita.com')->exists()) {
            echo "⚠️  Admin user sudah ada!\n";
            return;
        }

        // Buat admin user
        User::create([
            'name' => 'Administrator PustakaKita',
            'email' => 'admin@pustakakita.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        echo "✅ Admin user berhasil dibuat!\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "Email: admin@pustakakita.com\n";
        echo "Password: password123\n";
        echo "URL: http://localhost:8000/admin-login\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "⚠️  JANGAN LUPA GANTI PASSWORD DI PRODUCTION!\n";
    }
}

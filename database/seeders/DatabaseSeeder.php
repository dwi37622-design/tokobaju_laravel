<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat 3 akun contoh (super admin, admin, pengguna) + produk contoh.
     *
     * PENTING: kode OTP dikirim ke email akun. Agar OTP benar-benar sampai ke
     * email pribadi Anda, isi email asli di file .env:
     *   SEED_SUPERADMIN_EMAIL=emailanda@gmail.com
     *   SEED_ADMIN_EMAIL=emailanda+admin@gmail.com   (alias Gmail, tetap masuk ke inbox yang sama)
     *   SEED_USER_EMAIL=emailanda+user@gmail.com
     */
    public function run(): void
    {
        $password = env('SEED_PASSWORD', 'Tokobaju#2026');

        $accounts = [
            ['Super Admin', env('SEED_SUPERADMIN_EMAIL', 'superadmin@tokobaju.test'), User::ROLE_SUPER_ADMIN],
            ['Admin Toko', env('SEED_ADMIN_EMAIL', 'admin@tokobaju.test'), User::ROLE_ADMIN],
            ['Pengguna Demo', env('SEED_USER_EMAIL', 'pengguna@tokobaju.test'), User::ROLE_PENGGUNA],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            User::updateOrCreate(
                ['email' => strtolower($email)],
                ['name' => $name, 'password' => $password, 'role' => $role]
            );
        }

        $this->call(ProductSeeder::class);
    }
}

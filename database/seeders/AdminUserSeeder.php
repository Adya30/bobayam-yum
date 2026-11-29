<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = 'Admin Bobayam';
        $email = 'admin@bobayam.id';
        $password = 'password';

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ],
        );

        $this->command?->info("Admin berhasil dibuat/diperbarui: {$email}");
    }
}

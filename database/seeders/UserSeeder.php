<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nama' => 'admin', 'label' => 'Administrator'],
            ['nama' => 'sales', 'label' => 'Tim Penjualan'],
            ['nama' => 'manajer_gudang', 'label' => 'Manajer Gudang'],
            ['nama' => 'keuangan', 'label' => 'Staf Keuangan'],
            ['nama' => 'pimpinan', 'label' => 'Pimpinan'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['nama' => $role['nama']],
                ['label' => $role['label']]
            );
        }

        $akun = [
            ['Raka Pratama',    'admin.sei@gmail.com',    'admin'],
            ['Nadia Kusuma',    'sales.sei@gmail.com',    'sales'],
            ['Bagus Santoso',   'gudang.sei@gmail.com',   'manajer_gudang'],
            ['Siti Rahmawati',  'keuangan.sei@gmail.com', 'keuangan'],
            ['Hendra Wijaya',   'pimpinan.sei@gmail.com', 'pimpinan'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $nama,
                    'password' => 'password123',
                    'role_id' => Role::where('nama', $role)->value('id'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}

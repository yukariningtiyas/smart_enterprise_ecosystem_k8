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
            ['Raka Pratama',    'raka.pratama@nusantaraniaga.co.id',    'admin'],
            ['Nadia Kusuma',    'nadia.kusuma@nusantaraniaga.co.id',    'sales'],
            ['Bagus Santoso',   'bagus.santoso@nusantaraniaga.co.id',   'manajer_gudang'],
            ['Siti Rahmawati',  'siti.rahmawati@nusantaraniaga.co.id',  'keuangan'],
            ['Hendra Wijaya',   'hendra.wijaya@nusantaraniaga.co.id',   'pimpinan'],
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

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

        // Hapus akun tambahan jika sebelumnya sempat ter-seed
        User::whereIn('email', [
            'raka.pratama@nusantaraniaga.co.id',
            'nadia.kusuma@nusantaraniaga.co.id',
            'bagus.santoso@nusantaraniaga.co.id',
            'siti.rahmawati@nusantaraniaga.co.id',
            'hendra.wijaya@nusantaraniaga.co.id',
        ])->delete();

        $akun = [
            ['Admin Sistem',  'admin.sei@gmail.com',    'admin'],
            ['Sales Satu',    'sales.sei@gmail.com',    'sales'],
            ['Gudang Satu',   'gudang.sei@gmail.com',   'manajer_gudang'],
            ['Keuangan Satu', 'keuangan.sei@gmail.com', 'keuangan'],
            ['Pimpinan Satu', 'pimpinan.sei@gmail.com', 'pimpinan'],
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

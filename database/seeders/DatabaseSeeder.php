<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Departemen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Departemen
        $departemens = [
            [
                'id_departemen' => 'DEP-DKA',
                'nama_departemen' => 'Departemen Kemahasiswaan & Alumni (DKA)',
                'status' => 'Aktif',
            ],
            [
                'id_departemen' => 'DEP-PSI',
                'nama_departemen' => 'Pengembangan Sistem Informasi (PSI)',
                'status' => 'Aktif',
            ],
            [
                'id_departemen' => 'DEP-DA3',
                'nama_departemen' => 'Administrasi Akademik (DA3)',
                'status' => 'Aktif',
            ],
            [
                'id_departemen' => 'DEP-DPU',
                'nama_departemen' => 'Departemen Pengembangan Usaha (DPU)',
                'status' => 'Aktif',
            ],
            [
                'id_departemen' => 'DEP-DIR',
                'nama_departemen' => 'Direktorat / Direktur',
                'status' => 'Aktif',
            ],
        ];

        foreach ($departemens as $dept) {
            Departemen::updateOrCreate(['id_departemen' => $dept['id_departemen']], $dept);
        }

        // 2. Seed Kategori
        $kategoris = [
            [
                'id_kategori' => 'KAT-ACA',
                'nama_kategori' => 'Akademik & Kurikulum',
                'status' => 'Aktif',
            ],
            [
                'id_kategori' => 'KAT-FAC',
                'nama_kategori' => 'Fasilitas & Sarana Prasarana',
                'status' => 'Aktif',
            ],
            [
                'id_kategori' => 'KAT-SRV',
                'nama_kategori' => 'Layanan & Administrasi',
                'status' => 'Aktif',
            ],
            [
                'id_kategori' => 'KAT-OTH',
                'nama_kategori' => 'Lain-lain',
                'status' => 'Aktif',
            ],
        ];

        foreach ($kategoris as $kat) {
            Kategori::updateOrCreate(['id_kategori' => $kat['id_kategori']], $kat);
        }

        // 3. Seed Default MPM Admin User
        User::updateOrCreate(
            ['id_user' => 'USR-MPM-01'],
            [
                'nim' => '0000000000',
                'nama' => 'Anggota MPM Admin',
                'password' => Hash::make('password123'),
                'role' => 'MPM',
                'status' => 'Aktif',
            ]
        );
    }
}

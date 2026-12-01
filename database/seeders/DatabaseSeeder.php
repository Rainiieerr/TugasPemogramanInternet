<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Admin Sarpras',
            'email' => 'admin@kampus.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $mhs = User::forceCreate([
            'name' => 'Mahasiswa Contoh',
            'email' => 'mahasiswa@kampus.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'email_verified_at' => now(),
        ]);

        $contoh = [
            ['Proyektor tidak menyala', 'Proyektor', 'Gedung A', 'R. 204', 'diterima'],
            ['Lampu koridor mati', 'Lampu', 'Gedung B', 'Lantai 2', 'diproses'],
            ['AC tidak dingin', 'AC', 'Gedung A', 'R. 101', 'diproses'],
            ['Keran toilet bocor', 'Toilet', 'Gedung C', 'Lantai 1', 'selesai'],
        ];

        foreach ($contoh as [$judul, $kategori, $gedung, $ruangan, $status]) {
            Pengaduan::create([
                'user_id' => $mhs->id,
                'judul' => $judul,
                'kategori' => $kategori,
                'gedung' => $gedung,
                'ruangan' => $ruangan,
                'deskripsi' => 'Data contoh untuk percobaan aplikasi.',
                'status' => $status,
            ]);
        }
    }
}

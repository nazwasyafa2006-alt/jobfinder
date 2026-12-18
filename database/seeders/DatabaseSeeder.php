<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Lowongan\Models\Lowongan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Disnaker Bandung',
            'email' => 'admin@jobfinder.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Nazwa Shafa',
            'email' => 'pelamar@jobfinder.id',
            'password' => Hash::make('password123'),
            'role' => 'pelamar',
        ]);

        Lowongan::create([
            'posisi' => 'Fullstack Web Developer',
            'perusahaan' => 'PT Solusi Digital Bandung',
            'lokasi_kerja' => 'Soreang, Kab. Bandung',
            'deskripsi' => 'Mengembangkan aplikasi web berbasis Laravel dan MySQL.',
            'gaji' => 6500000,
        ]);

        Lowongan::create([
            'posisi' => 'Staff Administrasi & Data',
            'perusahaan' => 'CV Karya Mandiri',
            'lokasi_kerja' => 'Dayeuhkolot, Kab. Bandung',
            'deskripsi' => 'Mengelola rekap data operasional dan arsip perusahaan.',
            'gaji' => 4500000,
        ]);
    }
}
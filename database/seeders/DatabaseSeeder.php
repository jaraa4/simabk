<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WargaBelajar;
use App\Models\JadwalBelajar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name' => 'Admin Dinas',
            'email' => 'admin@simabk.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // 2. Guru / Pusat Belajar
        $guru = User::create([
            'name' => 'Guru Pusat Belajar',
            'email' => 'guru@simabk.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'school_id' => 1,
            'email_verified_at' => now(),
        ]);

        // 3. Siswa / Warga Belajar
        $siswaUser = User::create([
            'name' => 'Siswa Budi',
            'email' => 'siswa@simabk.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'school_id' => 1,
            'email_verified_at' => now(),
        ]);

        $siswaInfo = WargaBelajar::create([
            'user_id' => $siswaUser->id,
            'nama' => 'Budi Santoso',
            'nik_nisn' => '1234567890',
            'alamat' => 'Jl. Merdeka No. 10',
            'program_studi' => 'Paket C',
        ]);

        // 4. Jadwal Belajar untuk hari ini
        JadwalBelajar::create([
            'school_id' => 1,
            'nama_program' => 'Matematika Paket C',
            'instruktur' => 'Guru Pusat Belajar',
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
        ]);
        
        JadwalBelajar::create([
            'school_id' => 1,
            'nama_program' => 'Bahasa Indonesia Paket C',
            'instruktur' => 'Guru Pusat Belajar',
            'hari' => 'Senin',
            'jam_mulai' => '10:15:00',
            'jam_selesai' => '12:00:00',
        ]);
    }
}

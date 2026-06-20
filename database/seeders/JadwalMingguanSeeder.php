<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalMingguanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');
        \App\Models\JadwalBelajar::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $jadwal = [
            ['hari' => 'Senin', 'nama_program' => 'Bahasa Indonesia', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00'],
            ['hari' => 'Selasa', 'nama_program' => 'Matematika', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00'],
            ['hari' => 'Rabu', 'nama_program' => 'Bahasa Inggris', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00'],
            ['hari' => 'Kamis', 'nama_program' => 'Ilmu Pengetahuan Alam', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00'],
            ['hari' => 'Jumat', 'nama_program' => 'Pendidikan Kewarganegaraan', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00'],
        ];

        foreach ($jadwal as $j) {
            \App\Models\JadwalBelajar::create([
                'school_id' => 1,
                'nama_program' => $j['nama_program'],
                'hari' => $j['hari'],
                'jam_mulai' => $j['jam_mulai'],
                'jam_selesai' => $j['jam_selesai'],
                'instruktur' => 'Guru Pusat Belajar',
            ]);
        }
    }
}

<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\WargaBelajar::where('nama', 'Aulia Rea Sagita')->first();
$jadwals = App\Models\JadwalBelajar::where('school_id', $user->user->school_id)
    ->where(function($q) use ($user) { 
        $q->where('program_studi', $user->program_studi)
          ->orWhereNull('program_studi')
          ->orWhere('program_studi', ''); 
    })
    ->where('hari', 'Kamis')->get()->toArray();
echo json_encode($jadwals);

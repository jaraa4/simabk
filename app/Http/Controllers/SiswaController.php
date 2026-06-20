<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WargaBelajar;
use App\Models\JadwalBelajar;
use App\Models\Presensi;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index()
    {
        $wargaBelajar = WargaBelajar::where('user_id', auth()->id())->first();
        if (!$wargaBelajar) {
            abort(403, 'Data profil siswa tidak ditemukan.');
        }

        $school_id = auth()->user()->school_id;
        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $hariIni = $hariMap[date('l')];

        $jadwalHariIni = JadwalBelajar::with('materis')
            ->where('school_id', $school_id)
            ->where('hari', $hariIni)
            ->where(function ($query) use ($wargaBelajar) {
                $query->where('program_studi', $wargaBelajar->program_studi)
                      ->orWhereNull('program_studi')
                      ->orWhere('program_studi', '');
            })
            ->orderBy('jam_mulai')
            ->get();

        $semuaJadwalSiswa = JadwalBelajar::with('materis')
            ->where('school_id', $school_id)
            ->where(function ($query) use ($wargaBelajar) {
                $query->where('program_studi', $wargaBelajar->program_studi)
                      ->orWhereNull('program_studi')
                      ->orWhere('program_studi', '');
            })
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        $jadwalMingguan = $semuaJadwalSiswa->groupBy('hari');

        $quizzes = Quiz::whereHas('jadwalBelajar', function($q) use($school_id, $wargaBelajar) {
            $q->where('school_id', $school_id)
              ->where(function ($query) use ($wargaBelajar) {
                  $query->where('program_studi', $wargaBelajar->program_studi)
                        ->orWhereNull('program_studi')
                        ->orWhere('program_studi', '');
              });
        })->with(['results' => function($q) use($wargaBelajar) {
            $q->where('warga_belajar_id', $wargaBelajar->id);
        }])->get();

        $presensiHariIni = Presensi::where('warga_belajar_id', $wargaBelajar->id)
            ->whereIn('jadwal_id', $jadwalHariIni->pluck('id'))
            ->get()
            ->keyBy('jadwal_id');

        $riwayatPresensi = Presensi::where('warga_belajar_id', $wargaBelajar->id)
            ->with('jadwalBelajar')
            ->orderByDesc('created_at')
            ->take(30)
            ->get();

        $totalHadir = $riwayatPresensi->where('status', 'hadir')->count();
        $totalAbsen = $riwayatPresensi->count() - $totalHadir;

        // Pengumuman
        $pengumumanDB = Pengumuman::where('school_id', $school_id)
            ->with('guru')
            ->get();

        $currentYear = date('Y');
        $holidays = Pengumuman::getHolidays($currentYear);

        $pengumuman = $pengumumanDB->concat($holidays)->sortByDesc(function ($item) {
            return $item->tanggal ? $item->tanggal->timestamp : $item->created_at->timestamp;
        })->take(20)->values();

        return view('siswa.dashboard', compact(
            'wargaBelajar', 'jadwalHariIni', 'jadwalMingguan', 'presensiHariIni',
            'quizzes', 'riwayatPresensi', 'totalHadir', 'totalAbsen', 'pengumuman'
        ));
    }

    public function presensiKamera(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal_belajars,id',
            'image'     => 'required|string',
        ]);

        $siswa = WargaBelajar::where('user_id', auth()->id())->firstOrFail();

        $existing = Presensi::where('warga_belajar_id', $siswa->id)
            ->where('jadwal_id', $request->jadwal_id)
            ->first();

        if ($existing) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Anda sudah absen untuk jadwal ini.']);
            }
            return redirect()->back()->with('error', 'Anda sudah absen untuk jadwal ini.');
        }

        Presensi::create([
            'warga_belajar_id' => $siswa->id,
            'jadwal_id'        => $request->jadwal_id,
            'status'           => 'hadir',
            'bukti_foto'       => $request->image,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Anda sudah absen! Keterangan: HADIR']);
        }

        return redirect()->route('siswa.dashboard')->with('success', 'Anda sudah absen! Keterangan: HADIR');
    }

    public function absenKamera(Request $request)
    {
        return $this->presensiKamera($request);
    }

    public function takeQuiz($quiz_id)
    {
        $quiz         = Quiz::with(['questions', 'jadwalBelajar'])->findOrFail($quiz_id);
        $wargaBelajar = auth()->user()->wargaBelajar;

        $hariMap = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
        $hariIni     = $hariMap[date('l')];
        $jamSelesai  = $quiz->jadwalBelajar->jam_selesai;
        $endDateTime = \Carbon\Carbon::parse(date('Y-m-d') . ' ' . $jamSelesai);

        if ($quiz->jadwalBelajar->hari !== $hariIni || now()->greaterThan($endDateTime)) {
            return redirect()->route('siswa.dashboard')->with('error', 'Kuis hanya dapat diakses pada hari kelas berlangsung dan sebelum jam selesai.');
        }

        $result = QuizResult::where('quiz_id', $quiz_id)->where('warga_belajar_id', $wargaBelajar->id)->first();
        if ($result) {
            return redirect()->route('siswa.dashboard')->with('error', 'Anda sudah mengerjakan kuis ini.');
        }

        return view('siswa.take_quiz', compact('quiz'));
    }

    public function submitQuiz(Request $request, $quiz_id)
    {
        $quiz         = Quiz::with(['questions', 'jadwalBelajar'])->findOrFail($quiz_id);
        $wargaBelajar = auth()->user()->wargaBelajar;

        $hariMap = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
        $hariIni     = $hariMap[date('l')];
        $jamSelesai  = $quiz->jadwalBelajar->jam_selesai;
        $endDateTime = \Carbon\Carbon::parse(date('Y-m-d') . ' ' . $jamSelesai);

        if ($quiz->jadwalBelajar->hari !== $hariIni || now()->greaterThan($endDateTime)) {
            return redirect()->route('siswa.dashboard')->with('error', 'Kuis tidak dapat disubmit karena jadwal kelas telah berakhir.');
        }

        $jawabanUser = $request->input('jawaban', []);
        $benar       = 0;
        $total_ganda = 0;
        $ada_esai    = false;

        $result = QuizResult::create([
            'quiz_id'          => $quiz->id,
            'warga_belajar_id' => $wargaBelajar->id,
            'nilai'            => 0,
            'jawaban_benar'    => 0,
            'total_soal'       => $quiz->questions->count(),
            'status'           => 'graded'
        ]);

        foreach ($quiz->questions as $q) {
            $jawabanTeks = $jawabanUser[$q->id] ?? null;
            $skor        = 0;

            if ($q->jenis_soal == 'ganda') {
                $total_ganda++;
                if ($jawabanTeks == $q->jawaban_benar) {
                    $benar++;
                    $skor = 1;
                }
            } else {
                $ada_esai = true;
            }

            \App\Models\QuizAnswer::create([
                'quiz_result_id'   => $result->id,
                'quiz_question_id' => $q->id,
                'jawaban_teks'     => $jawabanTeks,
                'skor'             => $skor
            ]);
        }

        $nilai = $total_ganda > 0 ? round(($benar / $total_ganda) * 100) : 0;
        $result->update([
            'nilai'            => $ada_esai ? 0 : $nilai,
            'status'           => $ada_esai ? 'pending' : 'graded',
            'jawaban_benar'    => $benar,
            'tab_switch_count' => $request->input('tab_switch_count', 0)
        ]);

        if ($ada_esai) {
            return redirect()->route('siswa.dashboard')->with('success_quiz', 'Kuis berhasil diselesaikan. Nilai Anda akan diumumkan setelah essay dikoreksi.');
        }
        return redirect()->route('siswa.dashboard')->with('success_quiz', 'Selamat! Anda telah menyelesaikan kuis dengan Nilai: ' . $nilai);
    }

    public function downloadMateri($id)
    {
        $materi = \App\Models\MateriBelajar::findOrFail($id);
        $path   = str_replace('/storage/', '', $materi->file_path);

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path, $materi->judul_materi . '.' . pathinfo($path, PATHINFO_EXTENSION));
        }
        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }

    public function submitIzin(Request $request)
    {
        $request->validate([
            'jadwal_id'   => 'required|exists:jadwal_belajars,id',
            'status'      => 'required|in:izin,sakit',
            'bukti_surat' => 'required|image|max:5120',
        ]);

        $siswa = WargaBelajar::where('user_id', auth()->id())->firstOrFail();

        $existing = Presensi::where('warga_belajar_id', $siswa->id)
            ->where('jadwal_id', $request->jadwal_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah melakukan presensi untuk jadwal ini.');
        }

        $file   = $request->file('bukti_surat');
        $base64 = 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file));

        Presensi::create([
            'warga_belajar_id' => $siswa->id,
            'jadwal_id'        => $request->jadwal_id,
            'status'           => $request->status,
            'bukti_foto'       => $base64,
        ]);

        $statusText = $request->status == 'izin' ? 'IZIN' : 'SAKIT';
        return redirect()->route('siswa.dashboard')->with('success', 'Pengajuan ' . $statusText . ' berhasil dikirim.');
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'foto_profil'        => 'nullable|image|max:2048',
            'foto_profil_base64' => 'nullable|string',
        ]);

        $wargaBelajar = WargaBelajar::where('user_id', auth()->id())->firstOrFail();

        // Hapus foto lama
        if ($wargaBelajar->foto_profil) {
            $oldPath = str_replace('/storage/', '', $wargaBelajar->foto_profil);
            Storage::disk('public')->delete($oldPath);
        }

        if ($request->filled('foto_profil_base64')) {
            // Handle base64 camera image
            $imageData = $request->input('foto_profil_base64');
            $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            $imageData = base64_decode($imageData);
            
            $fileName = 'profil_' . auth()->id() . '_' . time() . '.jpg';
            Storage::disk('public')->put('profil/' . $fileName, $imageData);
            $wargaBelajar->update(['foto_profil' => '/storage/profil/' . $fileName]);
        } elseif ($request->hasFile('foto_profil')) {
            // Handle file upload
            $file     = $request->file('foto_profil');
            $fileName = 'profil_' . auth()->id() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('profil', $fileName, 'public');
            $wargaBelajar->update(['foto_profil' => '/storage/' . $filePath]);
        } else {
            return redirect()->back()->with('error', 'Silakan pilih file atau ambil foto dari kamera.');
        }

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}

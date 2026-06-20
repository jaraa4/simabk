<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WargaBelajar;
use App\Models\JadwalBelajar;
use App\Models\Presensi;
use App\Models\User;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index()
    {
        $school_id = auth()->user()->school_id;

        $totalSiswa = WargaBelajar::whereHas('user', function($q) use ($school_id) {
            $q->where('school_id', $school_id);
        })->count();

        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $hariIni = $hariMap[date('l')];

        $semuaJadwal = JadwalBelajar::with(['presensis.wargaBelajar', 'quizzes.questions', 'materis'])
            ->where('school_id', $school_id)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        $jadwalHariIni  = $semuaJadwal->where('hari', $hariIni);
        $jadwalMingguan = $semuaJadwal->groupBy('hari');

        $daftarSiswa = WargaBelajar::whereHas('user', function($q) use ($school_id) {
            $q->where('school_id', $school_id);
        })->with('user')->orderBy('nama')->get();

        $rekapNilai = Quiz::whereHas('jadwalBelajar', function($q) use ($school_id) {
            $q->where('school_id', $school_id);
        })->with(['results.wargaBelajar', 'jadwalBelajar'])->get();

        $pengumumanDB = Pengumuman::where('school_id', $school_id)
            ->with('guru')
            ->get();

        $currentYear = date('Y');
        $holidays = Pengumuman::getHolidays($currentYear);

        $pengumuman = $pengumumanDB->concat($holidays)->sortByDesc(function ($item) {
            return $item->tanggal ? $item->tanggal->timestamp : $item->created_at->timestamp;
        })->values();

        return view('guru.dashboard', compact(
            'totalSiswa', 'jadwalHariIni', 'jadwalMingguan',
            'daftarSiswa', 'semuaJadwal', 'rekapNilai', 'pengumuman'
        ));
    }

    public function verifikasiPresensi($id)
    {
        $presensi = Presensi::findOrFail($id);
        $presensi->status = 'hadir';
        $presensi->save();
        return response()->json(['success' => true]);
    }

    public function storeSiswa(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'nik_nisn'      => 'required|string|unique:warga_belajars,nik_nisn',
            'program_studi' => 'required|string',
        ]);

        $user = User::create([
            'name'      => $request->nama,
            'email'     => $request->email,
            'password'  => Hash::make('password'),
            'role'      => 'siswa',
            'school_id' => auth()->user()->school_id,
        ]);

        WargaBelajar::create([
            'user_id'       => $user->id,
            'nama'          => $request->nama,
            'nik_nisn'      => $request->nik_nisn,
            'program_studi' => $request->program_studi,
        ]);

        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan');
    }

    public function storeGuru(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => 'guru',
            'school_id' => auth()->user()->school_id,
        ]);

        return redirect()->back()->with('success', 'Akun guru baru berhasil ditambahkan! 🧑‍🏫✨');
    }

    public function printAbsensi($jadwal_id)
    {
        $jadwal = JadwalBelajar::with(['presensis.wargaBelajar'])->findOrFail($jadwal_id);
        if ($jadwal->school_id != auth()->user()->school_id) abort(403);
        return view('guru.print_absensi', compact('jadwal'));
    }

    public function storeQuiz(Request $request)
    {
        $request->validate([
            'jadwal_belajar_id' => 'required|exists:jadwal_belajars,id',
            'judul'             => 'required|string|max:255',
            'deskripsi'         => 'nullable|string',
            'waktu_menit'       => 'required|integer|min:1'
        ]);
        Quiz::create($request->all());
        return redirect()->back()->with('success', 'Kuis berhasil dibuat!');
    }

    public function storeQuestion(Request $request, $quiz_id)
    {
        $request->validate([
            'jenis_soal' => 'required|in:ganda,esai',
            'pertanyaan' => 'required|string',
        ]);

        if ($request->jenis_soal == 'ganda') {
            $request->validate([
                'opsi_a'        => 'required|string',
                'opsi_b'        => 'required|string',
                'opsi_c'        => 'required|string',
                'opsi_d'        => 'required|string',
                'jawaban_benar' => 'required|in:A,B,C,D',
            ]);
        }

        $data            = $request->only('jenis_soal', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'jawaban_benar');
        $data['quiz_id'] = $quiz_id;
        QuizQuestion::create($data);
        return redirect()->back()->with('success', 'Soal berhasil ditambahkan!');
    }

    public function quizResults($quiz_id)
    {
        $quiz = Quiz::with(['results.wargaBelajar', 'results.answers.quizQuestion', 'jadwalBelajar', 'questions'])->findOrFail($quiz_id);
        if ($quiz->jadwalBelajar->school_id != auth()->user()->school_id) abort(403);
        return view('guru.quiz_results', compact('quiz'));
    }

    public function exportQuizResults($quiz_id)
    {
        $quiz = Quiz::with(['results.wargaBelajar', 'jadwalBelajar'])->findOrFail($quiz_id);
        if ($quiz->jadwalBelajar->school_id != auth()->user()->school_id) abort(403);

        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=rekap_nilai_kuis_' . $quiz_id . '.csv',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0'
        ];

        $callback = function() use ($quiz) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Judul Kuis', $quiz->judul]);
            fputcsv($file, ['Jadwal / Kelas', $quiz->jadwalBelajar->nama_program]);
            fputcsv($file, ['Hari', $quiz->jadwalBelajar->hari]);
            fputcsv($file, []);
            fputcsv($file, ['ID Siswa', 'Nama Siswa', 'NISN', 'Jurusan', 'Jawaban Benar', 'Total Soal', 'Nilai Akhir']);
            foreach ($quiz->results as $result) {
                fputcsv($file, [
                    $result->wargaBelajar->id,
                    $result->wargaBelajar->nama ?? '-',
                    $result->wargaBelajar->nik_nisn ?? '-',
                    $result->wargaBelajar->program_studi ?? '-',
                    $result->jawaban_benar,
                    $result->total_soal,
                    $result->nilai
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function gradeQuiz($result_id)
    {
        $result = \App\Models\QuizResult::with(['quiz.questions', 'answers.quizQuestion', 'wargaBelajar'])->findOrFail($result_id);
        if ($result->quiz->jadwalBelajar->school_id != auth()->user()->school_id) abort(403);
        return view('guru.grade_quiz', compact('result'));
    }

    public function submitGradeQuiz(Request $request, $result_id)
    {
        $result = \App\Models\QuizResult::with('answers.quizQuestion')->findOrFail($result_id);
        if ($result->quiz->jadwalBelajar->school_id != auth()->user()->school_id) abort(403);

        $skor_esai = $request->input('skor', []);
        foreach ($result->answers as $answer) {
            if ($answer->quizQuestion->jenis_soal == 'esai' && isset($skor_esai[$answer->id])) {
                $answer->update(['skor' => intval($skor_esai[$answer->id])]);
            }
        }

        $result->update(['nilai' => $request->nilai_akhir, 'status' => 'graded']);
        return redirect()->route('guru.quiz.results', $result->quiz_id)->with('success', 'Nilai esai & nilai akhir berhasil disimpan!');
    }

    public function storeMateri(Request $request)
    {
        $request->validate([
            'jadwal_belajar_id' => 'required|exists:jadwal_belajars,id',
            'judul_materi'      => 'required|string|max:255',
            'deskripsi'         => 'nullable|string',
            'file_materi'       => 'required|file|max:10240'
        ]);

        $file     = $request->file('file_materi');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('materi', $fileName, 'public');

        \App\Models\MateriBelajar::create([
            'jadwal_belajar_id' => $request->jadwal_belajar_id,
            'judul_materi'      => $request->judul_materi,
            'deskripsi'         => $request->deskripsi,
            'file_path'         => '/storage/' . $filePath,
        ]);

        return redirect()->back()->with('success', 'Materi berhasil diunggah!');
    }

    public function deleteMateri($id)
    {
        $materi = \App\Models\MateriBelajar::findOrFail($id);
        if ($materi->jadwalBelajar->school_id != auth()->user()->school_id) abort(403);
        $path = str_replace('/storage/', '', $materi->file_path);
        Storage::disk('public')->delete($path);
        $materi->delete();
        return redirect()->back()->with('success', 'Materi berhasil dihapus!');
    }

    public function updateQuiz(Request $request, $quiz_id)
    {
        $quiz = Quiz::whereHas('jadwalBelajar', function($q) {
            $q->where('school_id', auth()->user()->school_id);
        })->findOrFail($quiz_id);

        $request->validate([
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'waktu_menit' => 'required|integer|min:1'
        ]);

        $quiz->update($request->only('judul', 'deskripsi', 'waktu_menit'));
        return redirect()->back()->with('success', 'Data kuis berhasil diperbarui!');
    }

    public function deleteQuiz($quiz_id)
    {
        $quiz = Quiz::whereHas('jadwalBelajar', function($q) {
            $q->where('school_id', auth()->user()->school_id);
        })->findOrFail($quiz_id);
        $quiz->delete();
        return redirect()->back()->with('success', 'Kuis berhasil dihapus!');
    }

    public function updateSiswa(Request $request, $id)
    {
        $wargaBelajar = WargaBelajar::whereHas('user', function($q) {
            $q->where('school_id', auth()->user()->school_id);
        })->findOrFail($id);

        $request->validate([
            'nama'          => 'required|string|max:255',
            'nik_nisn'      => 'required|string|unique:warga_belajars,nik_nisn,' . $wargaBelajar->id,
            'program_studi' => 'required|string',
        ]);

        $wargaBelajar->update($request->only('nama', 'nik_nisn', 'program_studi'));
        if ($wargaBelajar->user) {
            $wargaBelajar->user->update(['name' => $request->nama]);
        }
        return redirect()->back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function deleteSiswa($id)
    {
        $wargaBelajar = WargaBelajar::whereHas('user', function($q) {
            $q->where('school_id', auth()->user()->school_id);
        })->findOrFail($id);

        $user = $wargaBelajar->user;
        $wargaBelajar->delete();
        if ($user) $user->delete();
        return redirect()->back()->with('success', 'Siswa berhasil dihapus!');
    }

    public function resetPasswordSiswa($id)
    {
        $wargaBelajar = WargaBelajar::whereHas('user', function($q) {
            $q->where('school_id', auth()->user()->school_id);
        })->findOrFail($id);

        if ($wargaBelajar->user) {
            $wargaBelajar->user->update(['password' => Hash::make('password')]);
        }
        return redirect()->back()->with('success', 'Password "' . $wargaBelajar->nama . '" berhasil direset ke: password');
    }

    public function storePengumuman(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'jenis'   => 'required|in:info,warning,penting,akademik,libur,uas,uts,praktikum',
            'tanggal' => 'nullable|date',
        ]);

        Pengumuman::create([
            'school_id' => auth()->user()->school_id,
            'user_id'   => auth()->id(),
            'judul'     => $request->judul,
            'isi'       => $request->isi,
            'jenis'     => $request->jenis,
            'tanggal'   => $request->tanggal,
        ]);

        return redirect()->back()->with('success', 'Pengumuman berhasil dipublikasikan!');
    }

    public function deletePengumuman($id)
    {
        $pengumuman = Pengumuman::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $pengumuman->delete();
        return redirect()->back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function storeJadwal(Request $request)
    {
        $request->validate([
            'nama_program'  => 'required|string|max:255',
            'hari'          => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'program_studi' => 'nullable|string|max:255',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
            'instruktur'    => 'required|string|max:255',
        ]);

        JadwalBelajar::create([
            'school_id'     => auth()->user()->school_id,
            'nama_program'  => $request->nama_program,
            'hari'          => $request->hari,
            'program_studi' => $request->program_studi,
            'jam_mulai'     => $request->jam_mulai,
            'jam_selesai'   => $request->jam_selesai,
            'instruktur'    => $request->instruktur,
        ]);

        return redirect()->back()->with('success', 'Jadwal pelajaran baru berhasil ditambahkan!');
    }

    public function updateJadwal(Request $request, $id)
    {
        $jadwal = JadwalBelajar::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $request->validate([
            'nama_program'  => 'required|string|max:255',
            'hari'          => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'program_studi' => 'nullable|string|max:255',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
            'instruktur'    => 'required|string|max:255',
        ]);

        $jadwal->update($request->only('nama_program', 'hari', 'program_studi', 'jam_mulai', 'jam_selesai', 'instruktur'));
        return redirect()->back()->with('success', 'Jadwal pelajaran berhasil diperbarui!');
    }

    public function deleteJadwal($id)
    {
        $jadwal = JadwalBelajar::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $jadwal->delete();
        return redirect()->back()->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    public function updateProfil(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|max:2048',
        ]);

        $user = auth()->user();

        // Hapus foto lama
        if ($user->foto_profil) {
            $oldPath = str_replace('/storage/', '', $user->foto_profil);
            \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPath);
        }

        $file     = $request->file('foto_profil');
        $fileName = 'guru_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('profil', $fileName, 'public');

        $user->update(['foto_profil' => '/storage/' . $filePath]);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}

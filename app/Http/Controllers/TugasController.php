<?php

namespace App\Http\Controllers;

use App\Models\JadwalBelajar;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\WargaBelajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    // =====================================================================
    // GURU – list semua tugas yang dibuat
    // =====================================================================
    public function guruIndex()
    {
        $user    = auth()->user();
        $jadwals = JadwalBelajar::where('school_id', $user->school_id)->get();
        $tugas   = Tugas::where('guru_id', $user->id)
                        ->with(['jadwalBelajar', 'submissions'])
                        ->latest()
                        ->get();

        return view('guru.tugas.index', compact('tugas', 'jadwals'));
    }

    // Guru buat tugas baru
    public function guruStore(Request $request)
    {
        $request->validate([
            'judul'             => 'required|string|max:255',
            'deskripsi'         => 'nullable|string',
            'jadwal_belajar_id' => 'required|exists:jadwal_belajars,id',
            'deadline'          => 'required|date|after:today',
        ]);

        Tugas::create([
            'guru_id'           => auth()->id(),
            'jadwal_belajar_id' => $request->jadwal_belajar_id,
            'judul'             => $request->judul,
            'deskripsi'         => $request->deskripsi,
            'deadline'          => $request->deadline,
        ]);

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil dibuat!');
    }

    // Guru hapus tugas
    public function guruDelete($id)
    {
        $tugas = Tugas::where('guru_id', auth()->id())->findOrFail($id);

        // Hapus semua file submission
        foreach ($tugas->submissions as $sub) {
            Storage::disk('public')->delete($sub->file_path);
        }

        $tugas->delete();
        return redirect()->back()->with('success', 'Tugas berhasil dihapus.');
    }

    // =====================================================================
    // GURU – lihat semua submission untuk satu tugas
    // =====================================================================
    public function guruSubmissions($tugas_id)
    {
        $tugas = Tugas::where('guru_id', auth()->id())
                      ->with(['submissions.wargaBelajar', 'jadwalBelajar'])
                      ->findOrFail($tugas_id);

        return view('guru.tugas.submissions', compact('tugas'));
    }

    // =====================================================================
    // GURU – halaman koreksi / beri nilai satu submission
    // =====================================================================
    public function guruGrade($submission_id)
    {
        $submission = TugasSubmission::with(['tugas', 'wargaBelajar'])->findOrFail($submission_id);

        // Pastikan tugas milik guru ini
        abort_if($submission->tugas->guru_id !== auth()->id(), 403);

        return view('guru.tugas.grade', compact('submission'));
    }

    // Guru simpan nilai & feedback
    public function guruGradeSubmit(Request $request, $submission_id)
    {
        $request->validate([
            'nilai'    => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $submission = TugasSubmission::with('tugas')->findOrFail($submission_id);
        abort_if($submission->tugas->guru_id !== auth()->id(), 403);

        $submission->update([
            'nilai'    => $request->nilai,
            'feedback' => $request->feedback,
            'status'   => 'graded',
        ]);

        return redirect()->route('guru.tugas.submissions', $submission->tugas_id)
                         ->with('success', 'Nilai berhasil disimpan!');
    }

    // Download file submission
    public function guruDownload($submission_id)
    {
        $submission = TugasSubmission::with('tugas')->findOrFail($submission_id);
        abort_if($submission->tugas->guru_id !== auth()->id(), 403);

        return Storage::disk('public')->download($submission->file_path, $submission->file_name);
    }

    // =====================================================================
    // SISWA – lihat daftar tugas yang relevan (berdasar jadwal yang diikuti)
    // =====================================================================
    public function siswaIndex()
    {
        $wargaBelajar = auth()->user()->wargaBelajar;

        // Ambil semua jadwal yang punya tugas
        $tugas = Tugas::whereHas('jadwalBelajar')
                      ->with(['jadwalBelajar', 'guru',
                              'submissions' => fn($q) => $q->where('warga_belajar_id', $wargaBelajar->id)])
                      ->latest()
                      ->get();

        return view('siswa.tugas', compact('tugas', 'wargaBelajar'));
    }

    // Siswa kumpul tugas
    public function siswaSubmit(Request $request, $tugas_id)
    {
        $request->validate([
            'file'    => 'required|file|mimes:pdf,zip,jpg,jpeg,png|max:10240',
            'catatan' => 'nullable|string|max:500',
        ]);

        $tugas = Tugas::findOrFail($tugas_id);

        if ($tugas->isDeadlinePassed()) {
            return redirect()->back()->with('error', 'Maaf, deadline tugas ini sudah lewat.');
        }

        $wargaBelajar = auth()->user()->wargaBelajar;

        // Cek sudah submit belum
        $existing = TugasSubmission::where('tugas_id', $tugas_id)
                                   ->where('warga_belajar_id', $wargaBelajar->id)
                                   ->first();

        $file     = $request->file('file');
        $ext      = $file->getClientOriginalExtension();
        $fileName = $file->getClientOriginalName();
        $stored   = $file->storeAs(
            'tugas/' . $tugas_id,
            'wb_' . $wargaBelajar->id . '_' . time() . '.' . $ext,
            'public'
        );

        if ($existing) {
            // Hapus file lama & update
            Storage::disk('public')->delete($existing->file_path);
            $existing->update([
                'file_path' => $stored,
                'file_name' => $fileName,
                'file_type' => $ext,
                'catatan'   => $request->catatan,
                'nilai'     => null,
                'feedback'  => null,
                'status'    => 'submitted',
            ]);
            return redirect()->back()->with('success', 'Tugas berhasil diperbarui!');
        }

        TugasSubmission::create([
            'tugas_id'        => $tugas_id,
            'warga_belajar_id'=> $wargaBelajar->id,
            'file_path'       => $stored,
            'file_name'       => $fileName,
            'file_type'       => $ext,
            'catatan'         => $request->catatan,
            'status'          => 'submitted',
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil dikumpulkan! 🎉');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WargaBelajar;
use App\Models\Presensi;
use App\Models\JadwalBelajar;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $totalSiswa       = WargaBelajar::count();
        $totalGuru        = User::where('role', 'guru')->count();
        $totalJadwal      = JadwalBelajar::count();
        $hadirHariIni     = Presensi::whereDate('created_at', today())->where('status', 'hadir')->count();

        // Chart: Kehadiran 7 hari terakhir
        $labels = [];
        $data   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date     = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::now()->subDays($i)->translatedFormat('D d/M');
            $count    = Presensi::whereDate('created_at', $date)->where('status', 'hadir')->count();
            $data[]   = $count;
        }
        $chartData = ['labels' => $labels, 'data' => $data];

        // Distribusi siswa per jurusan
        $distribusiJurusan = WargaBelajar::selectRaw('program_studi, COUNT(*) as total')
            ->groupBy('program_studi')
            ->orderByDesc('total')
            ->get();

        // Data guru
        $daftarGuru = User::where('role', 'guru')->orderBy('name')->get();

        // Data Jadwal
        $daftarJadwal = JadwalBelajar::orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalJadwal',
            'hadirHariIni', 'chartData', 'distribusiJurusan', 'daftarGuru', 'daftarJadwal'
        ));
    }

    public function storeGuru(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'school_id'  => 'required|integer',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => 'guru',
            'school_id' => $request->school_id,
        ]);

        return redirect()->back()->with('success', 'Akun guru baru berhasil ditambahkan!');
    }

    public function deleteGuru($id)
    {
        $guru = User::where('id', $id)->where('role', 'guru')->firstOrFail();
        $guru->delete();
        return redirect()->back()->with('success', 'Akun guru berhasil dihapus.');
    }

    // ─── CRUD Jadwal ──────────────────────────────────────────────────────────

    public function storeJadwal(Request $request)
    {
        $request->validate([
            'school_id'     => 'required|integer',
            'nama_program'  => 'required|string|max:255',
            'hari'          => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'program_studi' => 'nullable|string|max:255',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
            'instruktur'    => 'required|string|max:255',
        ]);

        JadwalBelajar::create($request->only('school_id', 'nama_program', 'hari', 'program_studi', 'jam_mulai', 'jam_selesai', 'instruktur'));
        return redirect()->back()->with('success', 'Jadwal belajar berhasil ditambahkan!');
    }

    public function updateJadwal(Request $request, $id)
    {
        $jadwal = JadwalBelajar::findOrFail($id);
        $request->validate([
            'nama_program'  => 'required|string|max:255',
            'hari'          => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'program_studi' => 'nullable|string|max:255',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
            'instruktur'    => 'required|string|max:255',
        ]);

        $jadwal->update($request->only('nama_program', 'hari', 'program_studi', 'jam_mulai', 'jam_selesai', 'instruktur'));
        return redirect()->back()->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function deleteJadwal($id)
    {
        $jadwal = JadwalBelajar::findOrFail($id);
        $jadwal->delete();
        return redirect()->back()->with('success', 'Jadwal berhasil dihapus.');
    }

    // ─── Laporan / Export ─────────────────────────────────────────────────────

    public function export()
    {
        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan_presensi.csv',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0'
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nama Siswa', 'Program', 'Hari', 'Status', 'Waktu']);

            $presensis = Presensi::with(['wargaBelajar', 'jadwalBelajar'])->get();

            foreach ($presensis as $p) {
                fputcsv($file, [
                    $p->id,
                    $p->wargaBelajar->nama ?? '-',
                    $p->jadwalBelajar->nama_program ?? '-',
                    $p->jadwalBelajar->hari ?? '-',
                    $p->status,
                    $p->created_at->format('Y-m-d H:i:s')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function laporan(Request $request)
    {
        $dari   = $request->input('dari', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', Carbon::now()->format('Y-m-d'));

        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=rekap_kehadiran_' . $dari . '_sd_' . $sampai . '.csv',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0'
        ];

        $callback = function() use ($dari, $sampai) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama Siswa', 'NISN', 'Program Studi', 'Total Hadir', 'Total Izin', 'Total Sakit', 'Total Absen']);

            $siswaList = WargaBelajar::with(['presensis' => function($q) use ($dari, $sampai) {
                $q->whereBetween('created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59']);
            }])->orderBy('nama')->get();

            foreach ($siswaList as $siswa) {
                $hadir = $siswa->presensis->where('status', 'hadir')->count();
                $izin  = $siswa->presensis->where('status', 'izin')->count();
                $sakit = $siswa->presensis->where('status', 'sakit')->count();
                $absen = $siswa->presensis->count();
                fputcsv($file, [
                    $siswa->nama,
                    $siswa->nik_nisn,
                    $siswa->program_studi,
                    $hadir, $izin, $sakit, $absen
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

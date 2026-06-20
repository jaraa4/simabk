<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') return redirect()->route('admin.dashboard');
    if ($role === 'guru') return redirect()->route('guru.dashboard');
    if ($role === 'alumni') return redirect()->route('alumni.dashboard');
    return redirect()->route('siswa.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
        Route::get('/export', [\App\Http\Controllers\AdminController::class, 'export'])->name('export');
        Route::get('/laporan', [\App\Http\Controllers\AdminController::class, 'laporan'])->name('laporan');
        Route::post('/guru', [\App\Http\Controllers\AdminController::class, 'storeGuru'])->name('guru.store');
        Route::delete('/guru/{id}', [\App\Http\Controllers\AdminController::class, 'deleteGuru'])->name('guru.delete');
        // CRUD Jadwal
        Route::post('/jadwal', [\App\Http\Controllers\AdminController::class, 'storeJadwal'])->name('jadwal.store');
        Route::put('/jadwal/{id}', [\App\Http\Controllers\AdminController::class, 'updateJadwal'])->name('jadwal.update');
        Route::delete('/jadwal/{id}', [\App\Http\Controllers\AdminController::class, 'deleteJadwal'])->name('jadwal.delete');

        // Payment Gateway
        Route::get('/tagihan', [\App\Http\Controllers\PaymentController::class, 'adminIndex'])->name('tagihan.index');
        Route::post('/tagihan', [\App\Http\Controllers\PaymentController::class, 'adminStore'])->name('tagihan.store');
        Route::delete('/tagihan/{id}', [\App\Http\Controllers\PaymentController::class, 'adminDelete'])->name('tagihan.delete');

        // Pengaduan Fasilitas (Admin manage)
        Route::get('/pengaduan', [\App\Http\Controllers\FacilityReportController::class, 'index'])->name('pengaduan.index');
        Route::post('/pengaduan/{id}/status', [\App\Http\Controllers\FacilityReportController::class, 'updateStatus'])->name('pengaduan.status');

        // Tracer Study
        Route::get('/tracer-study', [\App\Http\Controllers\TracerStudyController::class, 'adminIndex'])->name('tracer.index');
    });

    // Guru Routes
    Route::middleware(['role:guru'])->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\GuruController::class, 'index'])->name('dashboard');
        Route::post('/presensi/{id}/verifikasi', [\App\Http\Controllers\GuruController::class, 'verifikasiPresensi'])->name('presensi.verifikasi');
        Route::post('/siswa', [\App\Http\Controllers\GuruController::class, 'storeSiswa'])->name('siswa.store');
        Route::post('/guru-register', [\App\Http\Controllers\GuruController::class, 'storeGuru'])->name('guru.store');
        
        Route::get('/presensi/{jadwal_id}/print', [\App\Http\Controllers\GuruController::class, 'printAbsensi'])->name('presensi.print');
        
        // CRUD Quiz
        Route::post('/quiz', [\App\Http\Controllers\GuruController::class, 'storeQuiz'])->name('quiz.store');
        Route::put('/quiz/{quiz_id}', [\App\Http\Controllers\GuruController::class, 'updateQuiz'])->name('quiz.update');
        Route::delete('/quiz/{quiz_id}', [\App\Http\Controllers\GuruController::class, 'deleteQuiz'])->name('quiz.delete');
        Route::get('/quiz/{quiz_id}/results', [\App\Http\Controllers\GuruController::class, 'quizResults'])->name('quiz.results');
        Route::get('/quiz/{quiz_id}/export', [\App\Http\Controllers\GuruController::class, 'exportQuizResults'])->name('quiz.export');
        Route::post('/quiz/{quiz_id}/question', [\App\Http\Controllers\GuruController::class, 'storeQuestion'])->name('quiz.question.store');
        Route::get('/quiz/grade/{result_id}', [\App\Http\Controllers\GuruController::class, 'gradeQuiz'])->name('quiz.grade');
        Route::post('/quiz/grade/{result_id}', [\App\Http\Controllers\GuruController::class, 'submitGradeQuiz'])->name('quiz.grade.submit');
        
        // CRUD Materi
        Route::post('/materi', [\App\Http\Controllers\GuruController::class, 'storeMateri'])->name('materi.store');
        Route::delete('/materi/{id}', [\App\Http\Controllers\GuruController::class, 'deleteMateri'])->name('materi.delete');
        
        // CRUD Jadwal oleh Guru
        Route::post('/jadwal', [\App\Http\Controllers\GuruController::class, 'storeJadwal'])->name('jadwal.store');
        Route::put('/jadwal/{id}', [\App\Http\Controllers\GuruController::class, 'updateJadwal'])->name('jadwal.update');
        Route::delete('/jadwal/{id}', [\App\Http\Controllers\GuruController::class, 'deleteJadwal'])->name('jadwal.delete');

        // CRUD Siswa
        Route::put('/siswa/{id}', [\App\Http\Controllers\GuruController::class, 'updateSiswa'])->name('siswa.update');
        Route::delete('/siswa/{id}', [\App\Http\Controllers\GuruController::class, 'deleteSiswa'])->name('siswa.delete');
        Route::post('/siswa/{id}/reset-password', [\App\Http\Controllers\GuruController::class, 'resetPasswordSiswa'])->name('siswa.reset-password');
        
        // Pengumuman
        Route::post('/pengumuman', [\App\Http\Controllers\GuruController::class, 'storePengumuman'])->name('pengumuman.store');
        Route::delete('/pengumuman/{id}', [\App\Http\Controllers\GuruController::class, 'deletePengumuman'])->name('pengumuman.delete');

        // Profil
        Route::post('/profil', [\App\Http\Controllers\GuruController::class, 'updateProfil'])->name('profil.update');

        // E-Counseling
        Route::get('/counseling', [\App\Http\Controllers\CounselingController::class, 'guruIndex'])->name('counseling.index');
        Route::patch('/counseling/{id}/status', [\App\Http\Controllers\CounselingController::class, 'guruUpdateStatus'])->name('counseling.status');
        Route::get('/counseling/{id}', [\App\Http\Controllers\CounselingController::class, 'show'])->name('counseling.show');
        Route::post('/counseling/{id}/message', [\App\Http\Controllers\CounselingController::class, 'storeMessage'])->name('counseling.message');
        Route::post('/counseling/guru-bk', [\App\Http\Controllers\CounselingController::class, 'storeGuruBK'])->name('counseling.store-guru');

        // Tagihan Siswa (Guru can manage invoices)
        Route::get('/tagihan', [\App\Http\Controllers\PaymentController::class, 'guruIndex'])->name('tagihan.index');
        Route::post('/tagihan', [\App\Http\Controllers\PaymentController::class, 'guruStore'])->name('tagihan.store');
        Route::delete('/tagihan/{id}', [\App\Http\Controllers\PaymentController::class, 'guruDelete'])->name('tagihan.delete');

        // Pengaduan Fasilitas (Guru view & update status)
        Route::get('/pengaduan', [\App\Http\Controllers\FacilityReportController::class, 'index'])->name('pengaduan.index');
        Route::post('/pengaduan/{id}/status', [\App\Http\Controllers\FacilityReportController::class, 'updateStatus'])->name('pengaduan.status');

        // Tugas
        Route::get('/tugas', [\App\Http\Controllers\TugasController::class, 'guruIndex'])->name('tugas.index');
        Route::post('/tugas', [\App\Http\Controllers\TugasController::class, 'guruStore'])->name('tugas.store');
        Route::delete('/tugas/{id}', [\App\Http\Controllers\TugasController::class, 'guruDelete'])->name('tugas.delete');
        Route::get('/tugas/{tugas_id}/submissions', [\App\Http\Controllers\TugasController::class, 'guruSubmissions'])->name('tugas.submissions');
        Route::get('/tugas/submission/{submission_id}/grade', [\App\Http\Controllers\TugasController::class, 'guruGrade'])->name('tugas.grade');
        Route::post('/tugas/submission/{submission_id}/grade', [\App\Http\Controllers\TugasController::class, 'guruGradeSubmit'])->name('tugas.grade.submit');
        Route::get('/tugas/submission/{submission_id}/download', [\App\Http\Controllers\TugasController::class, 'guruDownload'])->name('tugas.download');
    });

    // Siswa Routes
    Route::middleware(['role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\SiswaController::class, 'index'])->name('dashboard');
        Route::post('/absen', [\App\Http\Controllers\SiswaController::class, 'absenKamera'])->name('absen');
        Route::get('/quiz/{quiz_id}', [\App\Http\Controllers\SiswaController::class, 'takeQuiz'])->name('quiz.take');
        Route::post('/quiz/{quiz_id}', [\App\Http\Controllers\SiswaController::class, 'submitQuiz'])->name('quiz.submit');
        Route::get('/materi/{id}/download', [\App\Http\Controllers\SiswaController::class, 'downloadMateri'])->name('materi.download');
        Route::post('/izin', [\App\Http\Controllers\SiswaController::class, 'submitIzin'])->name('izin');
        Route::post('/profil', [\App\Http\Controllers\SiswaController::class, 'updateProfil'])->name('profil.update');

        // E-Counseling
        Route::get('/counseling', [\App\Http\Controllers\CounselingController::class, 'siswaIndex'])->name('counseling.index');
        Route::post('/counseling', [\App\Http\Controllers\CounselingController::class, 'siswaStore'])->name('counseling.store');
        Route::get('/counseling/{id}', [\App\Http\Controllers\CounselingController::class, 'show'])->name('counseling.show');
        Route::post('/counseling/{id}/message', [\App\Http\Controllers\CounselingController::class, 'storeMessage'])->name('counseling.message');

        // Payment (Tagihan)
        Route::get('/tagihan', [\App\Http\Controllers\PaymentController::class, 'siswaIndex'])->name('tagihan.index');
        Route::post('/tagihan/{id}/bayar', [\App\Http\Controllers\PaymentController::class, 'siswaBayar'])->name('tagihan.bayar');

        // Pengaduan Fasilitas
        Route::get('/pengaduan', [\App\Http\Controllers\FacilityReportController::class, 'index'])->name('pengaduan.index');
        Route::post('/pengaduan', [\App\Http\Controllers\FacilityReportController::class, 'store'])->name('pengaduan.store');

        // Tugas
        Route::get('/tugas', [\App\Http\Controllers\TugasController::class, 'siswaIndex'])->name('tugas.index');
        Route::post('/tugas/{tugas_id}/submit', [\App\Http\Controllers\TugasController::class, 'siswaSubmit'])->name('tugas.submit');
    });

    // (guru pengaduan is now included above in the main guru group)

    // Alumni Routes
    Route::middleware(['role:alumni'])->prefix('alumni')->name('alumni.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\TracerStudyController::class, 'alumniDashboard'])->name('dashboard');
        Route::post('/tracer-study', [\App\Http\Controllers\TracerStudyController::class, 'alumniStore'])->name('tracer.store');
    });
});

require __DIR__.'/auth.php';

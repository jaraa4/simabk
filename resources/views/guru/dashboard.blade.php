<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-gray-800 leading-tight bg-clip-text text-transparent bg-gradient-to-r from-sky-600 to-blue-500">
            {{ __('Dashboard Pengelola (Guru)') }}
        </h2>
    </x-slot>

    <!-- Animated Background Blobs -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-sky-300/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[20%] -right-[10%] w-96 h-96 rounded-full bg-blue-300/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
    </div>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="backdrop-blur-md bg-white/60 border border-green-200 text-sky-700 p-5 rounded-2xl shadow-lg mb-6 flex items-center justify-between transform transition-all duration-500 hover:scale-[1.01] relative z-10" role="alert">
                    <div class="flex items-center gap-4">
                        <div class="bg-sky-100 p-3 rounded-xl"><i class="fas fa-check text-xl text-sky-600"></i></div>
                        <div>
                            <p class="font-bold text-lg">Berhasil!</p>
                            <p class="text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="backdrop-blur-md bg-white/60 border border-red-200 text-red-700 p-5 rounded-2xl shadow-lg mb-6 flex items-center justify-between transform transition-all duration-500 hover:scale-[1.01] relative z-10" role="alert">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-3 rounded-xl"><i class="fas fa-exclamation-triangle text-xl text-red-600"></i></div>
                        <div>
                            <p class="font-bold text-lg">Gagal Menyimpan</p>
                            <ul class="list-disc pl-5 mt-1 text-sm font-medium">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- BENTO GRID TOP -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative z-10">
                <!-- Statistik -->
                <div class="col-span-1 bg-white/80 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
                    <div class="absolute -right-10 -top-10 bg-gradient-to-br from-sky-400 to-blue-400 w-40 h-40 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700 opacity-40"></div>
                    <div class="flex flex-col justify-between h-full relative z-10">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-gray-500 font-extrabold uppercase tracking-widest text-xs">Total Siswa Aktif</h3>
                            <div class="bg-gradient-to-br from-sky-600 to-blue-600 p-3 rounded-2xl text-white shadow-lg shadow-sky-500/30">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                        </div>
                        <p class="text-6xl font-black text-gray-900 drop-shadow-sm">{{ $totalSiswa }}</p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="col-span-1 md:col-span-2 bg-gradient-to-br from-sky-700 via-sky-600 to-blue-700 rounded-[2rem] p-8 shadow-xl text-white flex flex-col justify-center relative overflow-hidden group/actions">
                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20"></div>
                    <div class="absolute -bottom-20 -left-20 bg-white/20 w-64 h-64 rounded-full blur-3xl transform group-hover/actions:translate-x-10 transition-transform duration-700"></div>
                    
                    <h3 class="text-2xl font-black mb-6 relative z-10 drop-shadow-md">Aksi Cepat</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 relative z-10">
                        <button onclick="bukaModalProfilGuru()" class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl py-4 px-4 font-bold transition-all duration-300 hover:-translate-y-1 flex flex-col items-center justify-center gap-3 shadow-lg hover:shadow-xl">
                            <div class="bg-white/20 p-3 rounded-full">
                                @if(auth()->user()->foto_profil)
                                    <img src="{{ asset(auth()->user()->foto_profil) }}" class="w-8 h-8 rounded-full object-cover">
                                @else
                                    <i class="fas fa-camera text-xl"></i>
                                @endif
                            </div>
                            <span class="text-xs uppercase tracking-wider text-center">Foto<br>Profil</span>
                        </button>
                        <button onclick="bukaModalSiswa()" class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl py-4 px-4 font-bold transition-all duration-300 hover:-translate-y-1 flex flex-col items-center justify-center gap-3 shadow-lg hover:shadow-xl">
                            <div class="bg-white/20 p-3 rounded-full"><i class="fas fa-user-plus text-xl"></i></div>
                            <span class="text-xs uppercase tracking-wider text-center">Tambah<br>Siswa</span>
                        </button>
                        <button onclick="bukaModalGuru()" class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl py-4 px-4 font-bold transition-all duration-300 hover:-translate-y-1 flex flex-col items-center justify-center gap-3 shadow-lg hover:shadow-xl">
                            <div class="bg-white/20 p-3 rounded-full"><i class="fas fa-user-tie text-xl"></i></div>
                            <span class="text-xs uppercase tracking-wider text-center">Tambah<br>Guru</span>
                        </button>
                        <button onclick="bukaModalKuis()" class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl py-4 px-4 font-bold transition-all duration-300 hover:-translate-y-1 flex flex-col items-center justify-center gap-3 shadow-lg hover:shadow-xl">
                            <div class="bg-white/20 p-3 rounded-full"><i class="fas fa-question-circle text-xl"></i></div>
                            <span class="text-xs uppercase tracking-wider text-center">Buat<br>Kuis</span>
                        </button>
                        <button onclick="bukaModalMateri()" class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl py-4 px-4 font-bold transition-all duration-300 hover:-translate-y-1 flex flex-col items-center justify-center gap-3 shadow-lg hover:shadow-xl">
                            <div class="bg-white/20 p-3 rounded-full"><i class="fas fa-upload text-xl"></i></div>
                            <span class="text-xs uppercase tracking-wider text-center">Upload<br>Materi</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ✨ FITUR BARU: BENTO GRID GURU --}}
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-5">
                    <div class="bg-gradient-to-br from-violet-500 to-purple-600 text-white p-3 rounded-2xl shadow-lg shadow-violet-500/30">
                        <i class="fas fa-star text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">✨ Fitur Terbaru</h3>
                        <p class="text-sm text-gray-400">Akses cepat ke layanan unggulan SIMABK untuk Guru</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    {{-- 🩺 E-Counseling & Pojok Curhat --}}
                    <a href="{{ route('guru.counseling.index') }}"
                        class="group relative overflow-hidden rounded-[2rem] bg-white/80 border border-white/50 p-7 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 block text-gray-800">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-indigo-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="absolute bottom-3 right-4 opacity-5 text-[6rem] leading-none pointer-events-none">🩺</div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="mb-4 w-14 h-14 bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center shadow-inner text-3xl flex-shrink-0">
                                🩺
                            </div>
                            <h4 class="text-xl font-black text-indigo-950 mb-2">E-Counseling & Konseling</h4>
                            <p class="text-gray-500 text-sm leading-relaxed flex-1">Terima dan kelola pengajuan konseling dari siswa. Tambah konselor BK/Psikolog baru.</p>
                            <div class="mt-5 grid grid-cols-3 gap-2 text-xs font-bold text-indigo-950">
                                <div class="bg-indigo-50/70 border border-indigo-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-hourglass-half block mb-1 text-indigo-600"></i>
                                    Menunggu
                                </div>
                                <div class="bg-indigo-50/70 border border-indigo-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-comments block mb-1 text-indigo-600"></i>
                                    Chat Aktif
                                </div>
                                <div class="bg-indigo-50/70 border border-indigo-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-user-plus block mb-1 text-indigo-600"></i>
                                    Tambah BK
                                </div>
                            </div>
                            <div class="mt-5 flex items-center gap-1.5 text-xs font-bold text-indigo-700 bg-indigo-100/80 group-hover:bg-indigo-200 border border-indigo-200/50 rounded-full px-3.5 py-1.5 w-fit transition-colors">
                                <i class="fas fa-arrow-right text-[10px]"></i> Buka Konseling
                            </div>
                        </div>
                    </a>

                    {{-- 📢 Pengaduan Fasilitas --}}
                    <a href="{{ route('guru.pengaduan.index') }}"
                        class="group relative overflow-hidden rounded-[2rem] bg-white/80 border border-white/50 p-7 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 block text-gray-800">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-orange-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="absolute bottom-3 right-4 opacity-5 text-[6rem] leading-none pointer-events-none">🔧</div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="mb-4 w-14 h-14 bg-orange-50 border border-orange-100 text-orange-600 rounded-2xl flex items-center justify-center shadow-inner text-3xl flex-shrink-0">
                                📢
                            </div>
                            <h4 class="text-xl font-black text-orange-950 mb-2">Pengaduan Fasilitas</h4>
                            <p class="text-gray-500 text-sm leading-relaxed flex-1">Pantau laporan kerusakan fasilitas dari siswa. Lihat status perbaikan secara real-time.</p>
                            <div class="mt-5 grid grid-cols-3 gap-2 text-xs font-bold text-orange-950">
                                <div class="bg-orange-50/70 border border-orange-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-eye block mb-1 text-orange-600"></i>
                                    Pantau
                                </div>
                                <div class="bg-orange-50/70 border border-orange-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-map-marker-alt block mb-1 text-orange-600"></i>
                                    Lokasi
                                </div>
                                <div class="bg-orange-50/70 border border-orange-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-clock block mb-1 text-orange-600"></i>
                                    Status
                                </div>
                            </div>
                            <div class="mt-5 flex items-center gap-1.5 text-xs font-bold text-orange-700 bg-orange-100/80 group-hover:bg-orange-200 border border-orange-200/50 rounded-full px-3.5 py-1.5 w-fit transition-colors">
                                <i class="fas fa-arrow-right text-[10px]"></i> Lihat Laporan Siswa
                            </div>
                        </div>
                    </a>

                    {{-- 💰 Tagihan Siswa --}}
                    <a href="{{ route('guru.tagihan.index') }}"
                        class="group relative overflow-hidden rounded-[2rem] bg-white/80 border border-white/50 p-7 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 block text-gray-800">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-emerald-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="absolute bottom-3 right-4 opacity-5 text-[6rem] leading-none pointer-events-none">💰</div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="mb-4 w-14 h-14 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center shadow-inner text-3xl flex-shrink-0">
                                💰
                            </div>
                            <h4 class="text-xl font-black text-emerald-950 mb-2">Kelola Tagihan Siswa</h4>
                            <p class="text-gray-500 text-sm leading-relaxed flex-1">Buat tagihan SPP atau pembayaran lain untuk siswa, pantau status lunasnya.</p>
                            <div class="mt-5 grid grid-cols-3 gap-2 text-xs font-bold text-emerald-950">
                                <div class="bg-emerald-50/70 border border-emerald-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-plus-circle block mb-1 text-emerald-600"></i>
                                    Buat
                                </div>
                                <div class="bg-emerald-50/70 border border-emerald-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-check-circle block mb-1 text-emerald-600"></i>
                                    Lunas
                                </div>
                                <div class="bg-emerald-50/70 border border-emerald-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-exclamation-circle block mb-1 text-emerald-600"></i>
                                    Tunggakan
                                </div>
                            </div>
                            <div class="mt-5 flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-100/80 group-hover:bg-emerald-200 border border-emerald-200/50 rounded-full px-3.5 py-1.5 w-fit transition-colors">
                                <i class="fas fa-arrow-right text-[10px]"></i> Kelola Tagihan
                            </div>
                        </div>
                    </a>

                    {{-- 📋 Tugas Siswa --}}
                    <a href="{{ route('guru.tugas.index') }}"
                        class="group relative overflow-hidden rounded-[2rem] bg-white/80 border border-white/50 p-7 shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 block text-gray-800">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-violet-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="absolute bottom-3 right-4 opacity-5 text-[6rem] leading-none pointer-events-none">📋</div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="mb-4 w-14 h-14 bg-violet-50 border border-violet-100 text-violet-600 rounded-2xl flex items-center justify-center shadow-inner text-3xl flex-shrink-0">
                                📋
                            </div>
                            <h4 class="text-xl font-black text-violet-950 mb-2">Tugas Siswa</h4>
                            <p class="text-gray-500 text-sm leading-relaxed flex-1">Buat tugas, lihat submission siswa (PDF/ZIP/Foto), dan berikan nilai serta feedback.</p>
                            <div class="mt-5 grid grid-cols-3 gap-2 text-xs font-bold text-violet-950">
                                <div class="bg-violet-50/70 border border-violet-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-plus-circle block mb-1 text-violet-600"></i>
                                    Buat
                                </div>
                                <div class="bg-violet-50/70 border border-violet-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-folder-open block mb-1 text-violet-600"></i>
                                    Koreksi
                                </div>
                                <div class="bg-violet-50/70 border border-violet-100/30 rounded-xl px-2 py-2 text-center">
                                    <i class="fas fa-star block mb-1 text-violet-600"></i>
                                    Nilai
                                </div>
                            </div>
                            <div class="mt-5 flex items-center gap-1.5 text-xs font-bold text-violet-700 bg-violet-100/80 group-hover:bg-violet-200 border border-violet-200/50 rounded-full px-3.5 py-1.5 w-fit transition-colors">
                                <i class="fas fa-arrow-right text-[10px]"></i> Kelola Tugas
                            </div>
                        </div>
                    </a>

                </div>{{-- end grid --}}
            </div>{{-- end bento section --}}

            <!-- JADWAL DAN ABSENSI -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-gradient-to-br from-sky-600 to-blue-500 text-white p-3 rounded-2xl shadow-lg shadow-sky-400/30">
                        <i class="fas fa-calendar-check text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Jadwal & Presensi Hari Ini</h3>
                </div>
                
                @if($jadwalHariIni->count() > 0)
                    <div class="space-y-8">
                        @foreach($jadwalHariIni as $jadwal)
                            <div class="bg-gray-50/80 hover:bg-white rounded-[2rem] p-6 border border-gray-100 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group/jadwal">
                                <div class="absolute left-0 top-0 bottom-0 w-2 bg-gradient-to-b from-sky-400-dark to-green-400 group-hover/jadwal:w-3 transition-all duration-300"></div>
                                
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 pb-6 border-b border-gray-200/60 ml-4">
                                    <div>
                                        <h4 class="font-black text-2xl text-gray-900 mb-2">{{ $jadwal->nama_program }}</h4>
                                        <div class="flex flex-wrap gap-3">
                                            <span class="text-xs font-bold text-gray-600 bg-white px-3 py-1.5 rounded-xl shadow-sm border border-gray-100 flex items-center gap-1.5"><i class="far fa-clock text-sky-700"></i> {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</span>
                                            <span class="text-xs font-bold text-sky-700 bg-green-50 px-3 py-1.5 rounded-xl shadow-sm border border-green-100 flex items-center gap-1.5"><i class="fas fa-chalkboard-teacher text-sky-600"></i> {{ $jadwal->instruktur }}</span>
                                        </div>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('guru.presensi.print', $jadwal->id) }}" target="_blank" class="bg-white border-2 border-sky-400 text-sky-700 hover:bg-sky-500 hover:text-white font-bold py-2.5 px-5 rounded-xl transition duration-300 shadow-sm flex items-center gap-2">
                                            <i class="fas fa-print"></i> Cetak
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <!-- Kolom Presensi -->
                                    <div>
                                        <h5 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide">Daftar Presensi Masuk</h5>
                                        <div class="overflow-hidden rounded-xl border border-gray-200">
                                            <table class="w-full text-sm text-left">
                                                <thead class="bg-gray-100 text-gray-600">
                                                    <tr>
                                                        <th class="px-4 py-3">Siswa</th>
                                                        <th class="px-4 py-3">Waktu</th>
                                                        <th class="px-4 py-3 text-center">Status</th>
                                                        <th class="px-4 py-3 text-center">Bukti</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-100 bg-white">
                                                    @forelse($jadwal->presensis as $presensi)
                                                        <tr class="hover:bg-gray-50">
                                                            <td class="px-4 py-3 font-medium text-gray-800">{{ $presensi->wargaBelajar->nama ?? '-' }}</td>
                                                            <td class="px-4 py-3 text-gray-500">{{ $presensi->created_at->format('H:i') }}</td>
                                                            <td class="px-4 py-3 text-center">
                                                                @if($presensi->status == 'izin')
                                                                    <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-1 rounded-lg">Izin</span>
                                                                @elseif($presensi->status == 'sakit')
                                                                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-lg">Sakit</span>
                                                                @else
                                                                    <span class="bg-sky-100 text-sky-700 text-xs font-bold px-2 py-1 rounded-lg">Hadir</span>
                                                                @endif
                                                            </td>
                                                            <td class="px-4 py-3 text-center">
                                                                <button onclick="lihatBukti('{{ $presensi->bukti_foto }}', {{ $presensi->id }}, '{{ addslashes($presensi->wargaBelajar->nama ?? 'Siswa') }}', '{{ $presensi->created_at->format('H:i') }}')" class="text-sky-700 bg-sky-200/50 hover:bg-sky-500 hover:text-white p-2 rounded-lg transition duration-200" title="Verifikasi Foto">
                                                                    <i class="fas {{ in_array($presensi->status, ['izin', 'sakit']) ? 'fa-file-alt' : 'fa-camera' }}"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="px-4 py-6 text-center text-gray-400">Belum ada yang absen.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Kolom Kuis -->
                                    <div>
                                        <h5 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide">Kuis Terkait Kelas Ini</h5>
                                        <div class="space-y-3">
                                            @forelse($jadwal->quizzes as $kuis)
                                                <div class="bg-white border border-gray-200 rounded-xl p-4 flex justify-between items-center shadow-sm">
                                                    <div>
                                                        <h6 class="font-bold text-gray-800">{{ $kuis->judul }}</h6>
                                                        <p class="text-xs text-gray-500">{{ $kuis->questions->count() }} Soal • {{ $kuis->waktu_menit }} Menit</p>
                                                    </div>
                                                    <div class="flex gap-2 flex-wrap justify-end">
                                                        <a href="{{ route('guru.quiz.results', $kuis->id) }}" class="bg-sky-100 text-sky-700 hover:bg-sky-500 hover:text-white px-3 py-1.5 rounded-lg text-sm font-semibold transition shadow-sm flex items-center gap-1">
                                                            <i class="fas fa-chart-bar"></i> Nilai
                                                        </a>
                                                        <button onclick="bukaModalSoal({{ $kuis->id }}, '{{ $kuis->judul }}')" class="bg-accent text-sky-700 hover:bg-sky-700 hover:text-white px-3 py-1.5 rounded-lg text-sm font-semibold transition shadow-sm flex items-center gap-1">
                                                            <i class="fas fa-plus-circle"></i> Tambah Soal
                                                        </button>
                                                        <button onclick="editQuiz({{ $kuis }})" class="bg-blue-100 text-blue-600 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded-lg text-sm transition shadow-sm flex items-center gap-1">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <form action="{{ route('guru.quiz.delete', $kuis->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kuis ini?');">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="bg-red-100 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg text-sm transition shadow-sm flex items-center gap-1">
                                                                <i class="fas fa-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-6 text-center text-gray-400">
                                                    Belum ada kuis untuk jadwal ini.<br>
                                                    <button onclick="bukaModalKuis()" class="text-sky-700 font-medium mt-2 hover:underline">Buat kuis pertama</button>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>

                                    <!-- Kolom Materi -->
                                    <div>
                                        <h5 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide">Materi Kelas Ini</h5>
                                        <div class="space-y-3">
                                            @forelse($jadwal->materis as $materi)
                                                <div class="bg-white border border-gray-200 rounded-xl p-4 flex justify-between items-center shadow-sm">
                                                    <div>
                                                        <h6 class="font-bold text-gray-800">{{ $materi->judul_materi }}</h6>
                                                        @if($materi->deskripsi)
                                                            <p class="text-xs text-gray-500 truncate max-w-[150px]">{{ $materi->deskripsi }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="flex gap-2 flex-wrap justify-end">
                                                        <a href="{{ asset($materi->file_path) }}" target="_blank" class="bg-blue-100 text-blue-600 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded-lg text-sm transition shadow-sm flex items-center gap-1">
                                                            <i class="fas fa-download"></i> Unduh
                                                        </a>
                                                        <form action="{{ route('guru.materi.delete', $materi->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus materi ini?');">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="bg-red-100 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg text-sm transition shadow-sm flex items-center gap-1">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-6 text-center text-gray-400">
                                                    Belum ada materi untuk jadwal ini.<br>
                                                    <button onclick="bukaModalMateri()" class="text-sky-700 font-medium mt-2 hover:underline">Unggah materi</button>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-gray-400 py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
                        <p>Tidak ada jadwal kelas untuk hari ini.</p>
                    </div>
                @endif
            </div>

            <!-- JADWAL MINGGUAN -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative z-10">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 text-white p-3 rounded-2xl shadow-lg shadow-blue-500/30">
                            <i class="fas fa-calendar-week text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Jadwal Kelas Mingguan</h3>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <button onclick="bukaModalJadwal()" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-indigo-600 hover:to-blue-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs transition-all duration-300 flex items-center gap-1.5 shadow-md transform hover:-translate-y-0.5">
                            <i class="fas fa-plus"></i> Tambah Jadwal
                        </button>
                        <span class="bg-blue-50 text-blue-600 text-xs font-black uppercase tracking-widest px-4 py-2.5 rounded-xl border border-blue-100">{{ $semuaJadwal->count() }} Kelas</span>
                    </div>
                </div>

                @if($jadwalMingguan->isEmpty())
                    <div class="text-center text-gray-400 py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <i class="fas fa-calendar-times text-4xl mb-3 opacity-50"></i>
                        <p>Belum ada jadwal kelas mingguan. Hubungi admin untuk mengatur jadwal.</p>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach($jadwalMingguan as $hari => $jadwalPerHari)
                        @php
                            $hariIniServer = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'][date('l')];
                            $isToday = ($hari === $hariIniServer);
                        @endphp
                        <div class="rounded-[1.5rem] border {{ $isToday ? 'border-blue-300 shadow-lg shadow-blue-100' : 'border-gray-100' }} overflow-hidden">
                            <!-- Header Hari -->
                            <div class="flex items-center justify-between px-6 py-4 {{ $isToday ? 'bg-gradient-to-r from-blue-500 to-indigo-500 text-white' : 'bg-gray-50 text-gray-700' }}">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-calendar-day text-lg {{ $isToday ? 'text-white' : 'text-blue-400' }}"></i>
                                    <h4 class="font-black text-lg tracking-tight">{{ $hari }}</h4>
                                    @if($isToday)
                                        <span class="bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full border border-white/30">Hari Ini</span>
                                    @endif
                                </div>
                                <span class="text-xs font-bold {{ $isToday ? 'text-white/80' : 'text-gray-400' }} uppercase tracking-wider">{{ $jadwalPerHari->count() }} kelas</span>
                            </div>

                            <!-- Daftar Jadwal Per Hari -->
                            <div class="divide-y divide-gray-100 bg-white">
                                @foreach($jadwalPerHari as $jadwal)
                                <div class="p-5 hover:bg-gray-50 transition-colors duration-200">
                                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                        <div>
                                            <h5 class="font-black text-gray-900 text-base mb-1">{{ $jadwal->nama_program }}</h5>
                                            <div class="flex flex-wrap gap-2">
                                                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1 rounded-lg flex items-center gap-1.5">
                                                    <i class="far fa-clock text-blue-400"></i>
                                                    {{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                                                </span>
                                                <span class="text-xs font-semibold text-sky-700 bg-green-50 px-3 py-1 rounded-lg flex items-center gap-1.5 border border-green-100">
                                                    <i class="fas fa-chalkboard-teacher text-green-500"></i>
                                                    {{ $jadwal->instruktur }}
                                                </span>
                                                @if($jadwal->program_studi)
                                                    <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-3 py-1 rounded-lg flex items-center gap-1.5 border border-indigo-100">
                                                        <i class="fas fa-graduation-cap text-indigo-500"></i>
                                                        {{ $jadwal->program_studi }}
                                                    </span>
                                                @else
                                                    <span class="text-xs font-semibold text-gray-700 bg-gray-50 px-3 py-1 rounded-lg flex items-center gap-1.5 border border-gray-200">
                                                        <i class="fas fa-globe text-gray-500"></i>
                                                        Umum
                                                    </span>
                                                @endif
                                                @if($jadwal->quizzes->count() > 0)
                                                    <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-3 py-1 rounded-lg flex items-center gap-1.5 border border-purple-100">
                                                        <i class="fas fa-question-circle text-purple-500"></i>
                                                        {{ $jadwal->quizzes->count() }} Kuis
                                                    </span>
                                                @endif
                                                @if($jadwal->materis->count() > 0)
                                                    <span class="text-xs font-semibold text-orange-700 bg-orange-50 px-3 py-1 rounded-lg flex items-center gap-1.5 border border-orange-100">
                                                        <i class="fas fa-book text-orange-500"></i>
                                                        {{ $jadwal->materis->count() }} Materi
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex gap-2 flex-wrap">
                                            @if($isToday)
                                            <a href="{{ route('guru.presensi.print', $jadwal->id) }}" target="_blank"
                                                class="bg-white border-2 border-blue-400 text-blue-600 hover:bg-blue-500 hover:text-white font-bold py-2 px-4 rounded-xl transition duration-300 shadow-sm flex items-center gap-2 text-sm">
                                                <i class="fas fa-print"></i> Cetak
                                            </a>
                                            @endif
                                            <button onclick="editJadwal({{ $jadwal }})" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white py-2 px-3 rounded-xl transition duration-300 shadow-sm flex items-center gap-1.5 font-bold text-sm" title="Edit Jam / Detail Kelas">
                                                <i class="fas fa-edit"></i> Edit Jam
                                            </button>
                                            <form action="{{ route('guru.jadwal.delete', $jadwal->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini? Semua kuis dan materi terkait juga akan terhapus.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white py-2 px-3 rounded-xl transition duration-300 shadow-sm flex items-center gap-1.5 font-bold text-sm" title="Hapus Jadwal">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                            <button onclick="bukaModalKuis({{ $jadwal->id }})" class="bg-purple-50 text-purple-600 hover:bg-purple-600 hover:text-white py-2 px-3 rounded-xl transition duration-300 shadow-sm flex items-center gap-1.5 font-bold text-sm">
                                                <i class="fas fa-plus-circle"></i> Kuis
                                            </button>
                                            <button onclick="bukaModalMateri({{ $jadwal->id }})" class="bg-orange-50 text-orange-600 hover:bg-orange-600 hover:text-white py-2 px-3 rounded-xl transition duration-300 shadow-sm flex items-center gap-1.5 font-bold text-sm">
                                                <i class="fas fa-upload"></i> Materi
                                            </button>
                                        </div>
                                    </div>

                                    @if($jadwal->quizzes->count() > 0 || $jadwal->materis->count() > 0)
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 pt-4 border-t border-gray-100">
                                        @if($jadwal->quizzes->count() > 0)
                                        <div>
                                            <h6 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Kuis</h6>
                                            <div class="space-y-1.5">
                                                @foreach($jadwal->quizzes as $kuis)
                                                <div class="bg-purple-50/50 border border-purple-100 rounded-xl p-3 flex justify-between items-center">
                                                    <div>
                                                        <p class="font-bold text-gray-800 text-sm">{{ $kuis->judul }}</p>
                                                        <p class="text-xs text-gray-500">{{ $kuis->questions->count() }} Soal • {{ $kuis->waktu_menit }} Mnt</p>
                                                    </div>
                                                    <div class="flex gap-1.5">
                                                        <a href="{{ route('guru.quiz.results', $kuis->id) }}" class="bg-white border border-gray-200 text-sky-700 hover:bg-sky-500 hover:text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold transition shadow-sm">
                                                            <i class="fas fa-chart-bar"></i>
                                                        </a>
                                                        <button onclick="bukaModalSoal({{ $kuis->id }}, '{{ addslashes($kuis->judul) }}')" class="bg-white border border-gray-200 text-purple-600 hover:bg-purple-600 hover:text-white px-2.5 py-1.5 rounded-lg text-xs transition shadow-sm">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                        <button onclick="editQuiz({{ $kuis }})" class="bg-white border border-gray-200 text-blue-600 hover:bg-blue-600 hover:text-white px-2.5 py-1.5 rounded-lg text-xs transition shadow-sm">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <form action="{{ route('guru.quiz.delete', $kuis->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kuis ini?');">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="bg-white border border-gray-200 text-red-500 hover:bg-red-500 hover:text-white px-2.5 py-1.5 rounded-lg text-xs transition shadow-sm">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        @if($jadwal->materis->count() > 0)
                                        <div>
                                            <h6 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Materi</h6>
                                            <div class="space-y-1.5">
                                                @foreach($jadwal->materis as $materi)
                                                <div class="bg-orange-50/50 border border-orange-100 rounded-xl p-3 flex justify-between items-center">
                                                    <div>
                                                        <p class="font-bold text-gray-800 text-sm">{{ $materi->judul_materi }}</p>
                                                        @if($materi->deskripsi)
                                                            <p class="text-xs text-gray-500 truncate max-w-[150px]">{{ $materi->deskripsi }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="flex gap-1.5">
                                                        <a href="{{ asset($materi->file_path) }}" target="_blank" class="bg-white border border-gray-200 text-blue-600 hover:bg-blue-600 hover:text-white px-2.5 py-1.5 rounded-lg text-xs transition shadow-sm">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                        <form action="{{ route('guru.materi.delete', $materi->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus materi ini?');">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="bg-white border border-gray-200 text-red-500 hover:bg-red-500 hover:text-white px-2.5 py-1.5 rounded-lg text-xs transition shadow-sm">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- DAFTAR SEMUA SISWA -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-violet-500 to-purple-600 text-white p-3 rounded-2xl shadow-lg shadow-violet-500/30">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Daftar Semua Siswa</h3>
                    </div>
                    
                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <div class="relative flex-1 md:flex-none">
                            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" id="searchSiswa" onkeyup="filterSiswa()" placeholder="Cari nama / NISN..."
                                class="pl-11 pr-4 py-3 rounded-2xl border-gray-200 focus:border-violet-500 focus:ring focus:ring-violet-500/20 text-sm w-full md:w-64 bg-gray-50 focus:bg-white transition shadow-sm font-medium">
                        </div>
                        <button onclick="bukaModalSiswa()" class="bg-gradient-to-r from-violet-600 to-purple-600 hover:from-purple-600 hover:to-violet-600 text-white px-5 py-3 rounded-2xl font-bold text-sm transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 whitespace-nowrap border border-violet-500">
                            <i class="fas fa-user-plus"></i> Tambah Siswa
                        </button>
                    </div>
                </div>

                @if($daftarSiswa->count() > 0)
                <div class="overflow-hidden rounded-2xl border border-gray-100 shadow-sm">
                    <table class="w-full text-left border-collapse" id="tableSiswa">
                        <thead>
                            <tr class="bg-gray-50/80 backdrop-blur-sm border-b border-gray-200 text-gray-500 text-xs uppercase tracking-widest">
                                <th class="px-6 py-4 font-black">No</th>
                                <th class="px-6 py-4 font-black">Nama Siswa</th>
                                <th class="px-6 py-4 font-black">NISN / NIK</th>
                                <th class="px-6 py-4 font-black">Jurusan</th>
                                <th class="px-6 py-4 font-black">Email</th>
                                <th class="px-6 py-4 font-black text-center">Status</th>
                                <th class="px-6 py-4 font-black text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50" id="bodyTableSiswa">
                            @foreach($daftarSiswa as $idx => $siswa)
                            <tr class="hover:bg-gray-50 transition siswa-row">
                                <td class="px-5 py-3.5 text-gray-400 font-medium">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-sky-400 to-primary-dark flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                            {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-gray-800 siswa-nama">{{ $siswa->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-gray-600 siswa-nisn">{{ $siswa->nik_nisn }}</td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $jurusanColor = match(true) {
                                            str_contains($siswa->program_studi, 'Farmasi') => 'bg-emerald-100 text-emerald-700',
                                            str_contains($siswa->program_studi, 'Keperawatan') => 'bg-sky-100 text-sky-700',
                                            str_contains($siswa->program_studi, 'Teknologi') || str_contains($siswa->program_studi, 'Komputer') => 'bg-violet-100 text-violet-700',
                                            str_contains($siswa->program_studi, 'Rekayasa') => 'bg-indigo-100 text-indigo-700',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $jurusanColor }}">
                                        {{ $siswa->program_studi }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-gray-500">{{ $siswa->user->email ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="bg-sky-100 text-sky-700 text-xs font-bold px-2.5 py-1 rounded-full">
                                        <i class="fas fa-circle text-[6px] mr-1 align-middle"></i>Aktif
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="editSiswa({{ $siswa }})" class="text-blue-500 bg-blue-50 hover:bg-blue-500 hover:text-white p-2 rounded-lg transition" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('guru.siswa.reset-password', $siswa->id) }}" method="POST" class="inline" onsubmit="return confirm('Reset password siswa ini ke: password ?')">
                                            @csrf
                                            <button type="submit" class="text-yellow-600 bg-yellow-50 hover:bg-yellow-500 hover:text-white p-2 rounded-lg transition" title="Reset Password">
                                                <i class="fas fa-key"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('guru.siswa.delete', $siswa->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa ini beserta seluruh datanya?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 bg-red-50 hover:bg-red-500 hover:text-white p-2 rounded-lg transition" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- No result row -->
                    <div id="noSiswaResult" class="hidden py-10 text-center text-gray-400">
                        <i class="fas fa-search text-2xl mb-2 opacity-50"></i>
                        <p class="font-medium">Siswa tidak ditemukan.</p>
                    </div>
                </div>
                @else
                <div class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <i class="fas fa-user-slash text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada siswa terdaftar.</p>
                    <button onclick="bukaModalSiswa()" class="mt-4 bg-sky-700 text-white px-5 py-2 rounded-xl font-bold text-sm hover:bg-text-dark transition">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Siswa Pertama
                    </button>
                </div>
                @endif
            </div>

            <!-- REKAP NILAI KUIS -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-gradient-to-br from-purple-500 to-indigo-600 text-white p-3 rounded-2xl shadow-lg shadow-purple-500/30">
                        <i class="fas fa-chart-bar text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Rekap Nilai Semua Kuis</h3>
                </div>
                @if($rekapNilai->count() > 0)
                <div class="space-y-4">
                    @foreach($rekapNilai as $quiz)
                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-3">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $quiz->judul }}</h4>
                                <p class="text-xs text-gray-500">{{ $quiz->jadwalBelajar->nama_program ?? '-' }} • {{ $quiz->jadwalBelajar->hari ?? '-' }}</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('guru.quiz.results', $quiz->id) }}" class="bg-purple-100 text-purple-700 hover:bg-purple-600 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <a href="{{ route('guru.quiz.export', $quiz->id) }}" class="bg-emerald-100 text-emerald-700 hover:bg-emerald-600 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1">
                                    <i class="fas fa-download"></i> CSV
                                </a>
                            </div>
                        </div>
                        @if($quiz->results->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="bg-white rounded-xl p-3 text-center border border-gray-100">
                                <p class="text-2xl font-black text-gray-800">{{ $quiz->results->count() }}</p>
                                <p class="text-xs text-gray-500 font-medium">Peserta</p>
                            </div>
                            <div class="bg-white rounded-xl p-3 text-center border border-gray-100">
                                <p class="text-2xl font-black text-emerald-600">{{ round($quiz->results->avg('nilai')) }}</p>
                                <p class="text-xs text-gray-500 font-medium">Rata-rata</p>
                            </div>
                            <div class="bg-white rounded-xl p-3 text-center border border-gray-100">
                                <p class="text-2xl font-black text-blue-600">{{ $quiz->results->max('nilai') }}</p>
                                <p class="text-xs text-gray-500 font-medium">Tertinggi</p>
                            </div>
                            <div class="bg-white rounded-xl p-3 text-center border border-gray-100">
                                <p class="text-2xl font-black text-red-500">{{ $quiz->results->min('nilai') }}</p>
                                <p class="text-xs text-gray-500 font-medium">Terendah</p>
                            </div>
                        </div>
                        @else
                        <p class="text-sm text-gray-400 italic">Belum ada siswa yang mengerjakan kuis ini.</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <i class="fas fa-chart-pie text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-400 font-medium">Belum ada kuis yang dibuat.</p>
                </div>
                @endif
            </div>

            <!-- PENGUMUMAN -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative z-10">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-rose-500 to-pink-600 text-white p-3 rounded-2xl shadow-lg shadow-rose-500/30">
                            <i class="fas fa-bullhorn text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Papan Pengumuman & Kalender Akademik</h3>
                    </div>
                    <button onclick="bukaModalPengumuman()" class="bg-gradient-to-r from-rose-500 to-pink-500 hover:from-pink-500 hover:to-rose-500 text-white px-5 py-3 rounded-2xl font-bold text-sm transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-plus"></i> Buat Pengumuman
                    </button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Column 1: Kalender Widget -->
                    <div class="lg:col-span-5 bg-gray-50/70 backdrop-blur-sm rounded-3xl p-6 border border-gray-150 relative">
                        <div class="flex items-center justify-between mb-4">
                            <button id="prev-month-btn" type="button" class="w-8 h-8 flex items-center justify-center rounded-xl bg-white hover:bg-gray-100 text-gray-600 transition shadow-sm border border-gray-200/50"><i class="fas fa-chevron-left text-xs"></i></button>
                            <h4 id="calendar-month-year" class="font-extrabold text-gray-800">Juni 2026</h4>
                            <button id="next-month-btn" type="button" class="w-8 h-8 flex items-center justify-center rounded-xl bg-white hover:bg-gray-100 text-gray-600 transition shadow-sm border border-gray-200/50"><i class="fas fa-chevron-right text-xs"></i></button>
                        </div>
                        
                        <div class="grid grid-cols-7 gap-1 text-center text-xs font-bold text-gray-400 border-b border-gray-200/60 pb-2">
                            <span>S</span><span>S</span><span>R</span><span>K</span><span>J</span><span>S</span><span>M</span>
                        </div>
                        
                        <div id="calendar-days-grid" class="grid grid-cols-7 gap-1 text-center text-sm font-semibold mt-3">
                            <!-- JS will inject cells here -->
                        </div>

                        <!-- Legend/Keterangan -->
                        <div class="mt-6 pt-4 border-t border-gray-200/60 flex flex-wrap gap-3 text-[10px] font-bold text-gray-500">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Hari Libur
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span> Akademik/Ujian
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Penting/Info
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Feed Pengumuman -->
                    <div class="lg:col-span-7 flex flex-col">
                        <!-- Filter Active Bar -->
                        <div id="filter-active-bar" class="hidden items-center justify-between bg-rose-50 border border-rose-100 rounded-2xl p-4 mb-4 text-sm font-bold text-rose-700 transition-all">
                            <span id="filter-active-text"><i class="far fa-calendar-check mr-2"></i>Menampilkan pengumuman tanggal: 12 Juni 2026</span>
                            <button id="reset-filter-btn" type="button" class="text-xs bg-rose-250 hover:bg-rose-200 px-3 py-1.5 rounded-xl transition">Hapus Filter</button>
                        </div>

                        <div id="announcement-list-container" class="space-y-3 max-h-[380px] overflow-y-auto pr-1">
                            @forelse($pengumuman as $peng)
                            @php
                                $pengColor = [
                                    'info' => 'border-blue-200 bg-blue-50/50 hover:bg-blue-50 text-blue-900',
                                    'warning' => 'border-amber-200 bg-amber-50/50 hover:bg-amber-50 text-amber-900',
                                    'penting' => 'border-red-200 bg-red-50/50 hover:bg-red-50 text-red-900',
                                    'akademik' => 'border-indigo-200 bg-indigo-50/50 hover:bg-indigo-50 text-indigo-900',
                                    'libur' => 'border-emerald-200 bg-emerald-50/50 hover:bg-emerald-50 text-emerald-900',
                                    'uas' => 'border-rose-200 bg-rose-50/50 hover:bg-rose-50 text-rose-900',
                                    'uts' => 'border-orange-200 bg-orange-50/50 hover:bg-orange-50 text-orange-900',
                                    'praktikum' => 'border-purple-200 bg-purple-50/50 hover:bg-purple-50 text-purple-900'
                                ];
                                $pengIcon = [
                                    'info' => 'fas fa-info-circle text-blue-500',
                                    'warning' => 'fas fa-exclamation-triangle text-amber-500',
                                    'penting' => 'fas fa-fire text-red-500',
                                    'akademik' => 'fas fa-calendar-alt text-indigo-500',
                                    'libur' => 'fas fa-umbrella-beach text-emerald-500',
                                    'uas' => 'fas fa-file-signature text-rose-500',
                                    'uts' => 'fas fa-file-alt text-orange-500',
                                    'praktikum' => 'fas fa-flask text-purple-500'
                                ];
                                $pengLabel = [
                                    'info' => 'Info',
                                    'warning' => 'Peringatan',
                                    'penting' => 'Penting',
                                    'akademik' => 'Tanggal Akademik',
                                    'libur' => 'Hari Libur Nasional',
                                    'uas' => 'UAS',
                                    'uts' => 'UTS',
                                    'praktikum' => 'Ujian Praktikum'
                                ];
                                $pc = $pengColor[$peng->jenis] ?? 'border-gray-200 bg-gray-50';
                                $pi = $pengIcon[$peng->jenis] ?? 'fas fa-bell text-gray-500';
                                $pl = $pengLabel[$peng->jenis] ?? 'Pengumuman';
                                $pDateStr = $peng->tanggal ? $peng->tanggal->format('Y-m-d') : $peng->created_at->format('Y-m-d');
                                $displayDate = $peng->tanggal ? $peng->tanggal->translatedFormat('d M Y') : $peng->created_at->translatedFormat('d M Y');
                            @endphp
                            <div class="announcement-item border {{ $pc }} rounded-2xl p-5 flex justify-between items-start gap-4 transition duration-200 hover:shadow-md cursor-pointer" data-date="{{ $pDateStr }}">
                                <div class="flex gap-3 items-start">
                                    <div class="mt-1"><i class="{{ $pi }} text-xl"></i></div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">
                                            <span class="text-[10px] uppercase font-extrabold px-2 py-0.5 rounded-md border border-current mr-1.5 bg-white inline-block shadow-sm align-middle">{{ $pl }}</span>
                                            <span class="align-middle text-sm sm:text-base">{{ $peng->judul }}</span>
                                        </h4>
                                        <p class="text-sm text-gray-600 mt-1.5 leading-relaxed">{{ $peng->isi }}</p>
                                        <div class="flex flex-wrap gap-3 mt-3 text-[10px] font-bold text-gray-400">
                                            <span><i class="far fa-user mr-1"></i> {{ $peng->is_auto ? 'Sistem' : ($peng->guru->name ?? 'Guru') }}</span>
                                            <span><i class="far fa-calendar-alt mr-1"></i> {{ $displayDate }}</span>
                                            @if(!$peng->is_auto)
                                            <span><i class="far fa-clock mr-1"></i> Diposting {{ $peng->created_at->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if(!$peng->is_auto)
                                <form action="{{ route('guru.pengumuman.delete', $peng->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition"><i class="fas fa-times"></i></button>
                                </form>
                                @endif
                            </div>
                            @empty
                            <div class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                                <i class="fas fa-bell-slash text-4xl text-gray-300 mb-3"></i>
                                <p class="text-gray-400 font-medium">Belum ada pengumuman.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Calendar JavaScript Data and Scripts -->
                <div id="calendar-data" class="hidden" data-events='@json($pengumuman->map(function($p) { return ["tanggal" => ($p->tanggal ? $p->tanggal->format("Y-m-d") : $p->created_at->format("Y-m-d")), "judul" => $p->judul, "jenis" => $p->jenis]; }))'></div>
            </div>

        </div>
    </div>

    <!-- SEMUA MODAL DI BAWAH INI -->
    
    <!-- Modal Bukti Foto Aesthetic -->
    <div id="fotoModal" class="fixed inset-0 bg-gray-900/90 hidden items-center justify-center z-50 backdrop-blur-md transition-all duration-300">
        <div class="relative w-full max-w-sm">
            <!-- Decorative Blobs behind the card -->
            <div class="absolute -top-10 -left-10 w-32 h-32 bg-primary rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-pulse"></div>
            <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-green-400 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-pulse" style="animation-delay: 1s;"></div>
            
            <div class="bg-white rounded-[2rem] p-2 shadow-2xl transform transition-transform scale-95 relative z-10 border border-white/40 group">
                <!-- Inner Card -->
                <div class="bg-gray-50 rounded-[1.8rem] overflow-hidden shadow-inner">
                    <div class="flex justify-between items-center p-4 bg-white border-b border-gray-100">
                        <div>
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Verifikasi Presensi</h3>
                            <h4 id="modalNamaSiswa" class="text-lg font-extrabold text-gray-800">Nama Siswa</h4>
                        </div>
                        <button onclick="closeModal()" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-red-100 hover:text-red-500 transition duration-300">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="relative aspect-video w-full bg-gray-900 flex items-center justify-center overflow-hidden">
                        <img id="buktiFotoImg" src="" alt="Bukti Foto" class="w-full h-full object-cover hidden transform transition duration-700 group-hover:scale-105">
                        
                        <!-- Overlay gradient for aesthetic -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-80 pointer-events-none"></div>
                        
                        <!-- Waktu overlay -->
                        <div class="absolute bottom-4 left-4 flex items-center gap-2 text-white pointer-events-none">
                            <div class="bg-sky-700/80 backdrop-blur-sm p-2 rounded-full shadow-lg">
                                <i class="fas fa-clock text-sm"></i>
                            </div>
                            <span id="modalWaktuAbsen" class="font-medium text-sm drop-shadow-md">Waktu Absen</span>
                        </div>
                        
                        <div id="fotoPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-white/50 bg-gray-800 hidden">
                            <i class="fas fa-image text-4xl mb-2 opacity-50"></i>
                            <span class="text-sm font-medium">Tidak ada foto selfie</span>
                        </div>
                    </div>
                    
                    <div class="p-4 bg-white flex justify-end gap-3 rounded-b-[1.8rem]">
                        <input type="hidden" id="verifikasiPresensiId">
                        <button onclick="closeModal()" class="px-5 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                        <button onclick="verifikasiHadir()" class="px-5 py-2.5 bg-sky-700 text-white font-bold rounded-xl hover:bg-text-dark transition shadow-lg flex items-center gap-2">
                            <i class="fas fa-check-circle"></i> Verifikasi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Modal Tambah Siswa -->
    <div id="siswaModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-3xl p-8 max-w-lg w-full shadow-2xl transform transition-transform scale-95">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800" id="siswaModalTitle">Tambah Siswa Baru</h3>
                <button onclick="tutupModalSiswa()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form id="siswaForm" action="{{ route('guru.siswa.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="siswaMethod" value="POST">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Aktif</label>
                    <input type="email" name="email" required class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">NIK / NISN</label>
                        <input type="text" name="nik_nisn" required class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                        <select name="program_studi" required class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                            <option value="Farmasi Klinis & Komunitas">Farmasi Klinis & Komunitas</option>
                            <option value="Asisten Keperawatan">Asisten Keperawatan</option>
                            <option value="Teknologi Laboratorium Medik">Teknologi Laboratorium Medik</option>
                            <option value="Teknik Komputer & Jaringan">Teknik Komputer & Jaringan</option>
                            <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                        </select>
                    </div>
                </div>
                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalSiswa()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-sky-700 text-white font-bold rounded-xl hover:bg-opacity-90 shadow-lg transition">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Guru -->
    <div id="guruModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-3xl p-8 max-w-lg w-full shadow-2xl transform transition-transform scale-95">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Tambah Guru Baru</h3>
                <button onclick="tutupModalGuru()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('guru.guru.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso, S.Pd." class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required placeholder="Contoh: budi@school.com" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi (Password)</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition text-sm" minlength="6">
                </div>
                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalGuru()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-sky-700 text-white font-bold rounded-xl hover:bg-opacity-90 shadow-lg transition">Daftarkan Guru</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Buat Kuis Baru -->
    <div id="kuisModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl transform transition-transform scale-95">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800" id="kuisModalTitle">Buat Kuis Baru</h3>
                <button onclick="tutupModalKuis()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form id="kuisForm" action="{{ route('guru.quiz.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="kuisMethod" value="POST">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Jadwal Kelas</label>
                    <select name="jadwal_belajar_id" id="kuisJadwalSelect" required class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                        @forelse($semuaJadwal as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_program }} - {{ $j->hari }} ({{ substr($j->jam_mulai,0,5) }}-{{ substr($j->jam_selesai,0,5) }})</option>
                        @empty
                            <option disabled>Belum ada jadwal tersedia</option>
                        @endforelse
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Kuis</label>
                    <input type="text" name="judul" required placeholder="Contoh: Evaluasi Bab 1" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" rows="2" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Durasi Pengerjaan (Menit)</label>
                    <input type="number" name="waktu_menit" value="30" required min="1" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                </div>
                
                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalKuis()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-sky-700 text-white font-bold rounded-xl hover:bg-opacity-90 shadow-lg transition">Simpan Kuis</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Buat Materi Baru -->
    <div id="materiModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl transform transition-transform scale-95">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800" id="materiModalTitle">Unggah Materi Baru</h3>
                <button onclick="tutupModalMateri()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form id="materiForm" action="{{ route('guru.materi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Jadwal Kelas</label>
                    <select name="jadwal_belajar_id" id="materiJadwalSelect" required class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                        @forelse($semuaJadwal as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_program }} - {{ $j->hari }} ({{ substr($j->jam_mulai,0,5) }}-{{ substr($j->jam_selesai,0,5) }})</option>
                        @empty
                            <option disabled>Belum ada jadwal tersedia</option>
                        @endforelse
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Materi</label>
                    <input type="text" name="judul_materi" required placeholder="Contoh: Modul 1" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" rows="2" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">File Materi (Max 10MB)</label>
                    <input type="file" name="file_materi" required class="w-full rounded-xl border border-gray-300 p-2 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                </div>
                
                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalMateri()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-sky-700 text-white font-bold rounded-xl hover:bg-opacity-90 shadow-lg transition">Unggah Materi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Soal -->
    <div id="soalModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-3xl p-8 max-w-xl w-full shadow-2xl h-auto max-h-[90vh] overflow-y-auto transform transition-transform scale-95">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800" id="soalModalTitle">Tambah Soal</h3>
                <button onclick="tutupModalSoal()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form id="soalForm" action="" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Soal</label>
                    <select name="jenis_soal" id="jenisSoalSelect" onchange="toggleJenisSoal()" required class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                        <option value="ganda">Pilihan Ganda</option>
                        <option value="esai">Esai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pertanyaan</label>
                    <textarea name="pertanyaan" required rows="3" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition" placeholder="Tulis soal di sini..."></textarea>
                </div>
                <div id="pilihanGandaContainer" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Opsi A</label>
                            <input type="text" name="opsi_a" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Opsi B</label>
                            <input type="text" name="opsi_b" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Opsi C</label>
                            <input type="text" name="opsi_c" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Opsi D</label>
                            <input type="text" name="opsi_d" class="w-full rounded-xl border-gray-300 focus:border-sky-400 focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1 text-sky-700">Jawaban Benar</label>
                        <select name="jawaban_benar" class="w-full rounded-xl border-2 border-sky-400 focus:border-sky-400-dark focus:ring focus:ring-primary/20 bg-accent text-sky-700 font-bold transition">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                </div>
                
                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalSoal()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-sky-700 text-white font-bold rounded-xl hover:bg-opacity-90 shadow-lg transition">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pengumuman -->
    <div id="pengumumanModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-3xl p-8 max-w-lg w-full shadow-2xl transform transition-all scale-95 mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Buat Pengumuman</h3>
                <button onclick="tutupModalPengumuman()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('guru.pengumuman.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Pengumuman</label>
                    <input type="text" name="judul" required placeholder="Contoh: Jadwal Ujian Semester" class="w-full rounded-xl border-gray-300 focus:border-rose-400 focus:ring focus:ring-rose-100 bg-gray-50 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Isi Pengumuman</label>
                    <textarea name="isi" required rows="4" placeholder="Tulis isi pengumuman di sini..." class="w-full rounded-xl border-gray-300 focus:border-rose-400 focus:ring focus:ring-rose-100 bg-gray-50 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis</label>
                    <select name="jenis" class="w-full rounded-xl border-gray-300 focus:border-rose-400 focus:ring focus:ring-rose-100 bg-gray-50 text-sm">
                        <option value="info">ℹ️ Info</option>
                        <option value="warning">⚠️ Peringatan</option>
                        <option value="penting">🔥 Penting</option>
                        <option value="akademik">📅 Tanggal Akademik</option>
                        <option value="libur">🏖️ Hari Libur Nasional</option>
                        <option value="uas">📝 UAS (Ujian Akhir Semester)</option>
                        <option value="uts">📄 UTS (Ujian Tengah Semester)</option>
                        <option value="praktikum">🧪 Ujian Praktikum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Kegiatan / Akademik (Opsional)</label>
                    <input type="date" name="tanggal" class="w-full rounded-xl border-gray-300 focus:border-rose-400 focus:ring focus:ring-rose-100 bg-gray-50 text-sm">
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalPengumuman()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-rose-500 text-white font-bold rounded-xl hover:bg-rose-600 shadow-lg transition">Publikasikan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Jadwal (Guru) -->
    <div id="jadwalModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-3xl p-8 max-w-lg w-full shadow-2xl transform transition-all scale-95 mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 id="jadwalModalTitle" class="text-2xl font-bold text-gray-800">Edit Jadwal Pelajaran</h3>
                <button onclick="tutupModalJadwal()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form id="jadwalForm" action="" method="POST" class="space-y-4">
                @csrf
                <span id="jadwalMethodField"></span>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Hari</label>
                        <select name="hari" id="jf_hari" required class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                            <option value="">-- Pilih Hari --</option>
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                <option value="{{ $hari }}">{{ $hari }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan / Program Studi</label>
                        <select name="program_studi" id="jf_program_studi" class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                            <option value="">-- Umum / Semua Jurusan --</option>
                            <option value="Farmasi Klinis & Komunitas">Farmasi Klinis & Komunitas</option>
                            <option value="Asisten Keperawatan">Asisten Keperawatan</option>
                            <option value="Teknologi Laboratorium Medik">Teknologi Laboratorium Medik</option>
                            <option value="Teknik Komputer & Jaringan">Teknik Komputer & Jaringan</option>
                            <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Program / Kelas</label>
                    <input type="text" name="nama_program" id="jf_nama_program" required placeholder="Contoh: Farmasi Klinis XII A" class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jf_jam_mulai" required class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="jf_jam_selesai" required class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Instruktur</label>
                    <input type="text" name="instruktur" id="jf_instruktur" required placeholder="Nama Guru / Instruktur" class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                </div>
                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalJadwal()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 text-white font-bold rounded-xl hover:bg-amber-600 shadow-lg transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Profil Guru -->
    <div id="profilGuruModal" class="fixed inset-0 bg-gray-900/90 hidden items-center justify-center z-50 backdrop-blur-xl transition-opacity">
        <div class="bg-white rounded-[2.5rem] p-8 max-w-md w-full shadow-2xl relative overflow-hidden transform transition-all scale-95 opacity-0" id="profilGuruModalContent">
            <div class="flex justify-between items-center mb-6 relative z-10">
                <h3 class="text-2xl font-black text-gray-800 tracking-tight">Update Foto Profil</h3>
                <button onclick="tutupModalProfilGuru()" class="w-12 h-12 bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded-full flex items-center justify-center text-gray-500 transition-colors duration-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="{{ route('guru.profil.update') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Foto Baru</label>
                    <div class="relative group">
                        <input type="file" name="foto_profil" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center group-hover:border-sky-600 group-hover:bg-sky-50 transition-colors duration-300">
                            <i class="fas fa-user-circle text-4xl text-gray-400 mb-2 group-hover:text-sky-600"></i>
                            <p class="text-sm font-bold text-gray-600">Ketuk untuk memilih foto</p>
                            <p class="text-xs text-gray-400 mt-1">Maks. 2MB (JPG/PNG)</p>
                        </div>
                    </div>
                </div>
                <button type="submit" class="w-full mt-4 bg-gradient-to-r from-sky-600 to-blue-600 text-white hover:from-blue-700 hover:to-sky-600 font-black py-4 rounded-2xl shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-lg flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Simpan Foto
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function showModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.children[0].classList.remove('scale-95', 'opacity-0');
                modal.children[0].classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function hideModal(id) {
            const modal = document.getElementById(id);
            modal.children[0].classList.remove('scale-100', 'opacity-100');
            modal.children[0].classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        function bukaModalProfilGuru() {
            showModal('profilGuruModal');
        }

        function tutupModalProfilGuru() {
            hideModal('profilGuruModal');
        }

        // Modal Kuis
        function bukaModalKuis(jadwalId = null) { 
            document.getElementById('kuisModalTitle').innerText = 'Buat Kuis Baru';
            document.getElementById('kuisMethod').value = 'POST';
            document.getElementById('kuisForm').action = '{{ route("guru.quiz.store") }}';
            document.getElementById('kuisForm').reset();
            const jadwalSelect = document.getElementById('kuisJadwalSelect');
            if (jadwalSelect) {
                jadwalSelect.parentElement.style.display = 'block';
                if (jadwalId) jadwalSelect.value = jadwalId;
            }
            showModal('kuisModal'); 
        }
        function editQuiz(kuis) {
            document.getElementById('kuisModalTitle').innerText = 'Edit Data Kuis';
            document.getElementById('kuisMethod').value = 'PUT';
            document.getElementById('kuisForm').action = '/guru/quiz/' + kuis.id;
            
            document.querySelector('#kuisForm input[name="judul"]').value = kuis.judul;
            document.querySelector('#kuisForm textarea[name="deskripsi"]').value = kuis.deskripsi || '';
            document.querySelector('#kuisForm input[name="waktu_menit"]').value = kuis.waktu_menit;
            
            // Hide jadwal selection on edit
            const jadwalSelect = document.getElementById('kuisJadwalSelect');
            if (jadwalSelect) jadwalSelect.parentElement.style.display = 'none';
            
            showModal('kuisModal');
        }
        function tutupModalKuis() { hideModal('kuisModal'); }

        // Modal Materi
        function bukaModalMateri(jadwalId = null) {
            document.getElementById('materiForm').reset();
            const jadwalSelect = document.getElementById('materiJadwalSelect');
            if (jadwalSelect && jadwalId) jadwalSelect.value = jadwalId;
            showModal('materiModal');
        }
        function tutupModalMateri() { hideModal('materiModal'); }

        // Modal Siswa
        function bukaModalSiswa() { 
            document.getElementById('siswaModalTitle').innerText = 'Tambah Siswa Baru';
            document.getElementById('siswaMethod').value = 'POST';
            document.getElementById('siswaForm').action = '{{ route("guru.siswa.store") }}';
            document.getElementById('siswaForm').reset();
            document.querySelector('#siswaForm input[name="email"]').parentElement.style.display = 'block';
            document.querySelector('#siswaForm input[name="email"]').required = true;
            showModal('siswaModal'); 
        }
        function editSiswa(siswa) {
            document.getElementById('siswaModalTitle').innerText = 'Edit Data Siswa';
            document.getElementById('siswaMethod').value = 'PUT';
            document.getElementById('siswaForm').action = '/guru/siswa/' + siswa.id;
            
            document.querySelector('#siswaForm input[name="nama"]').value = siswa.nama;
            document.querySelector('#siswaForm input[name="nik_nisn"]').value = siswa.nik_nisn;
            document.querySelector('#siswaForm select[name="program_studi"]').value = siswa.program_studi;
            
            // Hide email field on edit
            document.querySelector('#siswaForm input[name="email"]').parentElement.style.display = 'none';
            document.querySelector('#siswaForm input[name="email"]').required = false;
            
            showModal('siswaModal');
        }
        function tutupModalSiswa() { hideModal('siswaModal'); }

        // Modal Guru
        function bukaModalGuru() { showModal('guruModal'); }
        function tutupModalGuru() { hideModal('guruModal'); }

        function toggleJenisSoal() {
            const val = document.getElementById('jenisSoalSelect').value;
            const container = document.getElementById('pilihanGandaContainer');
            const inputs = container.querySelectorAll('input, select');
            
            if (val === 'esai') {
                container.style.display = 'none';
                inputs.forEach(i => i.required = false);
            } else {
                container.style.display = 'block';
                inputs.forEach(i => i.required = true);
            }
        }

        // Modal Soal
        function bukaModalSoal(quizId, quizTitle) {
            document.getElementById('soalModalTitle').innerText = 'Tambah Soal: ' + quizTitle;
            document.getElementById('soalForm').action = '/guru/quiz/' + quizId + '/question';
            document.getElementById('soalForm').reset();
            toggleJenisSoal();
            showModal('soalModal');
        }
        function tutupModalSoal() { hideModal('soalModal'); }

        // Modal Foto Presensi
        function lihatBukti(base64, presensiId, namaSiswa, waktu) {
            const img = document.getElementById('buktiFotoImg');
            const placeholder = document.getElementById('fotoPlaceholder');
            document.getElementById('verifikasiPresensiId').value = presensiId;
            document.getElementById('modalNamaSiswa').innerText = namaSiswa || 'Siswa Tidak Diketahui';
            document.getElementById('modalWaktuAbsen').innerText = waktu ? `Hadir pukul ${waktu} WIB` : '';

            if(base64 && base64.startsWith('data:image')) {
                img.src = base64;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            showModal('fotoModal');
        }
        function closeModal() { hideModal('fotoModal'); }
        
        // Filter Tabel Siswa
        function filterSiswa() {
            const input = document.getElementById('searchSiswa').value.toLowerCase();
            const rows = document.querySelectorAll('.siswa-row');
            let found = 0;
            rows.forEach(row => {
                const nama = row.querySelector('.siswa-nama')?.textContent.toLowerCase() || '';
                const nisn = row.querySelector('.siswa-nisn')?.textContent.toLowerCase() || '';
                if (nama.includes(input) || nisn.includes(input)) {
                    row.style.display = '';
                    found++;
                } else {
                    row.style.display = 'none';
                }
            });
            document.getElementById('noSiswaResult').classList.toggle('hidden', found > 0);
        }

        function verifikasiHadir() {
            const id = document.getElementById('verifikasiPresensiId').value;
            
            fetch(`/guru/presensi/${id}/verifikasi`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Presensi berhasil diverifikasi sebagai Hadir!');
                    window.location.reload();
                } else {
                    alert('Gagal memverifikasi.');
                }
            })
            .catch(error => console.error('Error:', error));
        }
        // Modal Pengumuman
        function bukaModalPengumuman() {
            const m = document.getElementById('pengumumanModal');
            m.classList.remove('hidden'); m.classList.add('flex');
            setTimeout(() => m.children[0].classList.replace('scale-95','scale-100'), 10);
        }
        function tutupModalPengumuman() {
            const m = document.getElementById('pengumumanModal');
            m.children[0].classList.replace('scale-100','scale-95');
            setTimeout(() => { m.classList.add('hidden'); m.classList.remove('flex'); }, 200);
        }
        document.getElementById('pengumumanModal').addEventListener('click', function(e) {
            if (e.target === this) tutupModalPengumuman();
        });

        // Modal Jadwal (Guru)
        const storeJadwalUrl = '{{ route("guru.jadwal.store") }}';

        function bukaModalJadwal() {
            document.getElementById('jadwalModalTitle').textContent = 'Tambah Jadwal Baru';
            document.getElementById('jadwalForm').action = storeJadwalUrl;
            document.getElementById('jadwalMethodField').innerHTML = '';
            document.getElementById('jf_hari').value = '';
            document.getElementById('jf_program_studi').value = '';
            document.getElementById('jf_nama_program').value = '';
            document.getElementById('jf_jam_mulai').value = '';
            document.getElementById('jf_jam_selesai').value = '';
            document.getElementById('jf_instruktur').value = '{{ auth()->user()->name }}';
            showModal('jadwalModal');
        }

        function editJadwal(jadwal) {
            document.getElementById('jadwalModalTitle').textContent = 'Edit Jadwal Pelajaran';
            document.getElementById('jadwalForm').action = '/guru/jadwal/' + jadwal.id;
            document.getElementById('jadwalMethodField').innerHTML = '@csrf <input type="hidden" name="_method" value="PUT">';
            document.getElementById('jf_hari').value = jadwal.hari;
            document.getElementById('jf_program_studi').value = jadwal.program_studi || '';
            document.getElementById('jf_nama_program').value = jadwal.nama_program;
            document.getElementById('jf_jam_mulai').value = jadwal.jam_mulai;
            document.getElementById('jf_jam_selesai').value = jadwal.jam_selesai;
            document.getElementById('jf_instruktur').value = jadwal.instruktur;
            showModal('jadwalModal');
        }

        function tutupModalJadwal() {
            hideModal('jadwalModal');
        }

        document.getElementById('jadwalModal').addEventListener('click', function(e) {
            if (e.target === this) tutupModalJadwal();
        });

        // ==========================================
        // ✨ INTERACTIVE CALENDAR WIDGET & FILTERING
        // ==========================================
        const monthNames = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        
        let currentCalYear = new Date().getFullYear();
        let currentCalMonth = new Date().getMonth(); // 0-11
        let activeFilterDate = null;
        
        const calendarDataEl = document.getElementById('calendar-data');
        const rawEvents = calendarDataEl ? JSON.parse(calendarDataEl.getAttribute('data-events') || '[]') : [];
        
        const eventsMap = {};
        rawEvents.forEach(evt => {
            if (!eventsMap[evt.tanggal]) {
                eventsMap[evt.tanggal] = [];
            }
            eventsMap[evt.tanggal].push(evt);
        });

        function renderCalendar(year, month) {
            const grid = document.getElementById('calendar-days-grid');
            const monthYearTitle = document.getElementById('calendar-month-year');
            if (!grid || !monthYearTitle) return;
            
            grid.innerHTML = '';
            monthYearTitle.textContent = `${monthNames[month]} ${year}`;
            
            // First day of month
            const firstDay = new Date(year, month, 1);
            // Day of week starting Monday (0 = Monday, 6 = Sunday)
            const startDayIndex = (firstDay.getDay() + 6) % 7;
            
            // Days in month
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            
            // Add blank cells
            for (let i = 0; i < startDayIndex; i++) {
                const blank = document.createElement('div');
                blank.className = 'py-2';
                grid.appendChild(blank);
            }
            
            // Add day cells
            for (let day = 1; day <= daysInMonth; day++) {
                const cell = document.createElement('div');
                const dateString = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                
                cell.className = 'py-2 rounded-xl text-gray-700 font-bold hover:bg-rose-50 cursor-pointer transition relative flex flex-col items-center justify-center';
                cell.textContent = day;
                cell.dataset.date = dateString;
                
                // Highlight today
                const today = new Date();
                if (today.getFullYear() === year && today.getMonth() === month && today.getDate() === day) {
                    cell.classList.add('ring-2', 'ring-rose-400', 'ring-offset-2');
                }
                
                // Check if date has events
                if (eventsMap[dateString]) {
                    const dotsContainer = document.createElement('div');
                    dotsContainer.className = 'flex justify-center gap-0.5 mt-0.5 absolute bottom-1 w-full';
                    
                    const types = new Set(eventsMap[dateString].map(e => e.jenis));
                    types.forEach(t => {
                        const dot = document.createElement('span');
                        if (t === 'libur') {
                            dot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500';
                        } else if (t === 'akademik' || t === 'uas' || t === 'uts' || t === 'praktikum') {
                            dot.className = 'w-1.5 h-1.5 rounded-full bg-indigo-500';
                        } else {
                            dot.className = 'w-1.5 h-1.5 rounded-full bg-rose-500';
                        }
                        dotsContainer.appendChild(dot);
                    });
                    cell.appendChild(dotsContainer);
                }
                
                // Highlight if active filter matches
                if (activeFilterDate === dateString) {
                    cell.classList.remove('text-gray-700');
                    cell.classList.add('bg-rose-500', 'text-white', 'hover:bg-rose-600');
                }
                
                // Handle day click
                cell.addEventListener('click', () => {
                    filterAnnouncementsByDate(dateString);
                });
                
                grid.appendChild(cell);
            }
        }

        function filterAnnouncementsByDate(dateString) {
            activeFilterDate = dateString;
            renderCalendar(currentCalYear, currentCalMonth);
            
            const d = new Date(dateString);
            const formattedDate = `${d.getDate()} ${monthNames[d.getMonth()]} ${d.getFullYear()}`;
            
            const filterBar = document.getElementById('filter-active-bar');
            const filterText = document.getElementById('filter-active-text');
            if (filterText && filterBar) {
                filterText.innerHTML = `<i class="far fa-calendar-check mr-2"></i>Menampilkan pengumuman tanggal: <span class="underline">${formattedDate}</span>`;
                filterBar.classList.remove('hidden');
                filterBar.classList.add('flex');
            }
            
            const items = document.querySelectorAll('.announcement-item');
            let found = 0;
            items.forEach(item => {
                if (item.dataset.date === dateString) {
                    item.style.display = '';
                    found++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            let emptyState = document.getElementById('filter-empty-state');
            if (found === 0) {
                if (!emptyState) {
                    emptyState = document.createElement('div');
                    emptyState.id = 'filter-empty-state';
                    emptyState.className = 'text-center py-12 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200 w-full';
                    emptyState.innerHTML = `
                        <i class="fas fa-calendar-times text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-400 font-medium">Tidak ada pengumuman / kegiatan di tanggal ini.</p>
                    `;
                    document.getElementById('announcement-list-container').appendChild(emptyState);
                } else {
                    emptyState.style.display = '';
                }
            } else {
                if (emptyState) emptyState.style.display = 'none';
            }
        }

        function resetAnnouncementFilter() {
            activeFilterDate = null;
            renderCalendar(currentCalYear, currentCalMonth);
            
            const filterBar = document.getElementById('filter-active-bar');
            if (filterBar) {
                filterBar.classList.add('hidden');
                filterBar.classList.remove('flex');
            }
            
            const items = document.querySelectorAll('.announcement-item');
            items.forEach(item => {
                item.style.display = '';
            });
            
            const emptyState = document.getElementById('filter-empty-state');
            if (emptyState) emptyState.style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById('calendar-days-grid')) {
                renderCalendar(currentCalYear, currentCalMonth);
                
                document.getElementById('prev-month-btn').addEventListener('click', () => {
                    currentCalMonth--;
                    if (currentCalMonth < 0) {
                        currentCalMonth = 11;
                        currentCalYear--;
                    }
                    renderCalendar(currentCalYear, currentCalMonth);
                });
                
                document.getElementById('next-month-btn').addEventListener('click', () => {
                    currentCalMonth++;
                    if (currentCalMonth > 11) {
                        currentCalMonth = 0;
                        currentCalYear++;
                    }
                    renderCalendar(currentCalYear, currentCalMonth);
                });
                
                document.getElementById('reset-filter-btn').addEventListener('click', resetAnnouncementFilter);
            }
        });
    </script>
    @endpush
</x-app-layout>


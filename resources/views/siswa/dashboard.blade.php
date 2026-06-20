<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-gray-800 leading-tight bg-clip-text text-transparent bg-gradient-to-r from-sky-600 to-blue-500">
            {{ __('Ruang Belajar (Siswa)') }}
        </h2>
    </x-slot>

    <!-- Animated Background Blobs -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-sky-300/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[20%] -right-[10%] w-96 h-96 rounded-full bg-green-300/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-96 h-96 rounded-full bg-emerald-200/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <div class="py-12 bg-gray-50/50 min-h-screen relative z-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            
            @if(session('success'))
                <div class="backdrop-blur-md bg-white/60 border border-green-200 text-sky-700 p-5 rounded-2xl shadow-lg mb-6 flex items-center justify-between transform transition-all duration-500 hover:scale-[1.01]" role="alert">
                    <div class="flex items-center gap-4">
                        <div class="bg-sky-100 p-3 rounded-xl"><i class="fas fa-check text-xl text-sky-600"></i></div>
                        <div>
                            <p class="font-bold text-lg">Berhasil!</p>
                            <p class="text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="backdrop-blur-md bg-white/60 border border-red-200 text-red-700 p-5 rounded-2xl shadow-lg mb-6 flex items-center justify-between transform transition-all duration-500 hover:scale-[1.01]" role="alert">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-3 rounded-xl"><i class="fas fa-exclamation-triangle text-xl text-red-600"></i></div>
                        <div>
                            <p class="font-bold text-lg">Gagal!</p>
                            <p class="text-sm font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="backdrop-blur-md bg-white/60 border border-red-200 text-red-700 p-5 rounded-2xl shadow-lg mb-6 flex items-center justify-between transform transition-all duration-500 hover:scale-[1.01]" role="alert">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-3 rounded-xl"><i class="fas fa-exclamation-triangle text-xl text-red-600"></i></div>
                        <div>
                            <p class="font-bold text-lg">Ada Kesalahan</p>
                            <ul class="list-disc pl-5 mt-1 text-sm font-medium">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success_quiz'))
                <div class="bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 text-white p-6 rounded-3xl shadow-2xl mb-6 flex items-center justify-between animate-bounce-slow" role="alert">
                    <div>
                        <p class="font-black text-2xl mb-1 drop-shadow-md">Kuis Selesai!</p>
                        <p class="text-lg font-medium drop-shadow-sm">{{ session('success_quiz') }}</p>
                    </div>
                    <i class="fas fa-trophy text-6xl opacity-90 drop-shadow-xl"></i>
                </div>
            @endif

            <!-- PROFIL & STATS BENTO GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Welcome Card -->
                <div class="lg:col-span-2 relative rounded-[2rem] p-8 sm:p-10 shadow-xl overflow-hidden group bg-gradient-to-br from-sky-700 via-sky-600 to-blue-700">
                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20"></div>
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2 group-hover:scale-150 transition-transform duration-1000"></div>
                    
                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <span class="inline-block py-1 px-3 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-xs font-bold uppercase tracking-wider mb-4">Siswa Aktif</span>
                            <div class="flex items-center gap-4 mb-2">
                                @if($wargaBelajar->foto_profil)
                                    <img src="{{ asset($wargaBelajar->foto_profil) }}" alt="Foto Profil" class="w-16 h-16 rounded-full object-cover border-4 border-white/50 shadow-lg">
                                @else
                                    <div class="w-16 h-16 rounded-full bg-white/20 border-4 border-white/30 flex items-center justify-center text-white text-2xl font-black shadow-lg">{{ strtoupper(substr($wargaBelajar->nama, 0, 1)) }}</div>
                                @endif
                                <h3 class="text-4xl sm:text-5xl font-black text-white tracking-tight drop-shadow-lg">Halo, {{ explode(' ', $wargaBelajar->nama)[0] }}! 👋</h3>
                            </div>
                            <p class="text-lg text-white/90 font-medium max-w-lg leading-relaxed mt-4">Terus semangat belajar! Hari ini adalah kesempatan baru untuk meraih cita-cita.</p>
                        </div>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <div class="bg-white/20 backdrop-blur-md border border-white/20 px-5 py-2.5 rounded-2xl flex items-center gap-3">
                                <i class="fas fa-graduation-cap text-white"></i>
                                <span class="text-white font-semibold text-sm">{{ $wargaBelajar->program_studi }}</span>
                            </div>
                            <button onclick="bukaModalProfil()" class="bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/20 px-4 py-2.5 rounded-2xl flex items-center gap-2 text-white text-sm font-semibold transition">
                                <i class="fas fa-camera"></i> Update Foto
                            </button>
                        </div>
                    </div>
                    <i class="fas fa-user-astronaut absolute -right-10 -bottom-10 text-[14rem] text-white/10 transform -rotate-12 group-hover:rotate-0 group-hover:scale-110 transition-all duration-700"></i>
                </div>
                
                <!-- Kartu Pelajar Digital -->
                <div class="lg:col-span-1 bg-gradient-to-br from-slate-900 via-slate-800 to-sky-950 rounded-[2rem] p-6 shadow-2xl border border-white/10 relative overflow-hidden group text-white flex flex-col justify-between min-h-[320px]">
                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cyber-dust.png')] opacity-10"></div>
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-sky-500/10 rounded-full blur-3xl pointer-events-none group-hover:scale-125 transition-transform duration-700"></div>

                    <!-- Card Header -->
                    <div class="relative z-10 flex items-center justify-between border-b border-white/10 pb-4">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-white/10 rounded-lg flex items-center justify-center border border-white/20">
                                <i class="fas fa-graduation-cap text-sky-400 text-xs"></i>
                            </div>
                            <span class="text-xs font-black tracking-wider uppercase text-sky-300">Kartu Pelajar Digital</span>
                        </div>
                        <span class="text-[9px] font-bold px-2 py-0.5 rounded bg-sky-500/20 text-sky-300 border border-sky-500/30">SIMABK</span>
                    </div>

                    <!-- Card Body -->
                    <div class="relative z-10 flex gap-4 my-5 items-center">
                        <!-- Student Photo -->
                        <div class="relative shrink-0 group/photo cursor-pointer" onclick="bukaModalProfil()">
                            @if($wargaBelajar->foto_profil)
                                <img src="{{ asset($wargaBelajar->foto_profil) }}" alt="Foto Kartu" class="w-20 h-24 rounded-xl object-cover border-2 border-white/30 shadow-md group-hover/photo:border-sky-400 transition-all duration-300">
                            @else
                                <div class="w-20 h-24 rounded-xl bg-white/10 border-2 border-dashed border-white/30 flex items-center justify-center text-white text-3xl font-black group-hover/photo:border-sky-400 transition-all duration-300">{{ strtoupper(substr($wargaBelajar->nama, 0, 1)) }}</div>
                            @endif
                            <div class="absolute inset-0 bg-black/60 rounded-xl opacity-0 group-hover/photo:opacity-100 transition-opacity duration-300 flex items-center justify-center text-[10px] font-bold text-sky-300 text-center px-1">
                                <i class="fas fa-camera mr-1"></i> Ganti
                            </div>
                        </div>

                        <!-- Student Information -->
                        <div class="space-y-2 overflow-hidden">
                            <div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Nama Lengkap</p>
                                <h4 class="font-extrabold text-sm truncate text-white leading-tight" title="{{ $wargaBelajar->nama }}">{{ $wargaBelajar->nama }}</h4>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">NISN / NIK</p>
                                <p class="font-mono text-xs text-sky-200 font-bold">{{ $wargaBelajar->nik_nisn }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Jurusan</p>
                                <p class="text-xs font-extrabold text-slate-200 bg-white/10 px-2 py-0.5 rounded w-fit border border-white/5 truncate max-w-full" title="{{ $wargaBelajar->program_studi ?? 'Umum' }}">
                                    {{ $wargaBelajar->program_studi ?? 'Umum' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer (Barcode Mockup) -->
                    <div class="relative z-10 border-t border-white/10 pt-4 flex items-center justify-between gap-4">
                        <div class="flex flex-col">
                            <span class="text-[8px] text-slate-500 font-bold uppercase">Status</span>
                            <span class="text-[10px] text-emerald-400 font-extrabold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span> Aktif
                            </span>
                        </div>
                        
                        <!-- Barcode Simulation -->
                        <div class="flex flex-col items-end shrink-0">
                            <div class="flex items-end gap-[1.5px] h-7 bg-white/95 px-2 py-1 rounded">
                                <div class="w-[1px] h-full bg-black"></div>
                                <div class="w-[2px] h-full bg-black"></div>
                                <div class="w-[1px] h-full bg-black"></div>
                                <div class="w-[3px] h-full bg-black"></div>
                                <div class="w-[1px] h-full bg-black"></div>
                                <div class="w-[2px] h-full bg-black"></div>
                                <div class="w-[1px] h-full bg-black"></div>
                                <div class="w-[1px] h-full bg-black"></div>
                                <div class="w-[3px] h-full bg-black"></div>
                            </div>
                            <span class="text-[8px] text-slate-500 font-mono tracking-widest mt-1">ID-{{ $wargaBelajar->id }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QUICK STATISTICS ROW -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-5 shadow-lg border border-white flex items-center justify-between group hover:-translate-y-1 transition-transform duration-300">
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">NISN / NIK</p>
                        <p class="font-extrabold text-gray-800 text-lg">{{ $wargaBelajar->nik_nisn }}</p>
                    </div>
                    <div class="bg-sky-700/10 w-14 h-14 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-inner">
                        <i class="fas fa-id-badge text-2xl text-sky-700"></i>
                    </div>
                </div>
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-5 shadow-lg border border-white flex items-center justify-between group hover:-translate-y-1 transition-transform duration-300">
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Total Hadir</p>
                        <p class="font-black text-sky-600 text-3xl drop-shadow-sm">{{ $totalHadir }}</p>
                    </div>
                    <div class="bg-sky-100 w-14 h-14 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-inner border border-green-200">
                        <i class="fas fa-check-circle text-2xl text-green-500"></i>
                    </div>
                </div>
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-5 shadow-lg border border-white flex items-center justify-between group hover:-translate-y-1 transition-transform duration-300">
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">Tidak Hadir</p>
                        <p class="font-black text-red-500 text-3xl drop-shadow-sm">{{ $totalAbsen }}</p>
                    </div>
                    <div class="bg-red-100 w-14 h-14 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-inner border border-red-200">
                        <i class="fas fa-times-circle text-2xl text-red-400"></i>
                    </div>
                </div>
            </div>

            <!-- FITUR & LAYANAN BARU (Bento Grid) -->
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-br from-green-600 to-emerald-700 text-white p-3 rounded-2xl shadow-lg shadow-green-500/20">
                        <i class="fas fa-cubes text-lg"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Layanan & Fitur Baru</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- E-Counseling -->
                    <div class="bg-white/95 backdrop-blur-xl rounded-[2rem] p-6 shadow-xl border border-white relative overflow-hidden group hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 left-0 w-2 h-full bg-gradient-to-b from-violet-500 to-purple-600"></div>
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div class="mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-violet-100 flex items-center justify-center mb-4 text-violet-600 text-xl shadow-inner">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-800 mb-2">E-Counseling & Pojok Curhat</h4>
                                <p class="text-sm text-gray-500 leading-relaxed">Konseling dan ruang curhat aman, privat, & anonim bersama guru BK.</p>
                            </div>
                            <a href="{{ route('siswa.counseling.index') }}" class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 text-white text-xs font-bold shadow-md hover:from-violet-700 hover:to-purple-700 transition duration-300">
                                Mulai Curhat <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Tagihan -->
                    <div class="bg-white/95 backdrop-blur-xl rounded-[2rem] p-6 shadow-xl border border-white relative overflow-hidden group hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 left-0 w-2 h-full bg-gradient-to-b from-emerald-500 to-teal-600"></div>
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div class="mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center mb-4 text-emerald-600 text-xl shadow-inner">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-800 mb-2">Tagihan & Pembayaran</h4>
                                <p class="text-sm text-gray-500 leading-relaxed">Pantau tagihan sekolah dan bayar mudah dengan QRIS, OVO, atau VA.</p>
                            </div>
                            <a href="{{ route('siswa.tagihan.index') }}" class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-xs font-bold shadow-md hover:from-emerald-600 hover:to-teal-600 transition duration-300">
                                Lihat Tagihan <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Pengaduan -->
                    <div class="bg-white/95 backdrop-blur-xl rounded-[2rem] p-6 shadow-xl border border-white relative overflow-hidden group hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 left-0 w-2 h-full bg-gradient-to-b from-orange-500 to-red-600"></div>
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div class="mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center mb-4 text-orange-600 text-xl shadow-inner">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-800 mb-2">Pengaduan Fasilitas</h4>
                                <p class="text-sm text-gray-500 leading-relaxed">Laporkan kerusakan AC, proyektor, atau fasilitas kelas dengan foto bukti.</p>
                            </div>
                            <a href="{{ route('siswa.pengaduan.index') }}" class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 text-white text-xs font-bold shadow-md hover:from-orange-600 hover:to-red-600 transition duration-300">
                                Buat Laporan <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Tugas -->
                    <div class="bg-white/95 backdrop-blur-xl rounded-[2rem] p-6 shadow-xl border border-white relative overflow-hidden group hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="absolute top-0 left-0 w-2 h-full bg-gradient-to-b from-sky-500 to-blue-600"></div>
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div class="mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-sky-100 flex items-center justify-center mb-4 text-sky-600 text-xl shadow-inner">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-800 mb-2">Tugas Siswa</h4>
                                <p class="text-sm text-gray-500 leading-relaxed">Kumpulkan tugas (PDF, ZIP, JPG/PNG) dan pantau nilai dari guru BK / Instruktur.</p>
                            </div>
                            <a href="{{ route('siswa.tugas.index') }}" class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl bg-gradient-to-r from-sky-600 to-blue-600 text-white text-xs font-bold shadow-md hover:from-sky-700 hover:to-blue-700 transition duration-300">
                                Lihat Tugas <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- JADWAL HARI INI -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-gradient-to-br from-sky-600 to-blue-500 text-white p-3 rounded-2xl shadow-lg shadow-green-500/30">
                                <i class="fas fa-calendar-day text-lg"></i>
                            </div>
                            <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Jadwal Kelas Hari Ini</h3>
                        </div>
                        <span class="bg-sky-200/50 text-sky-700 text-xs font-bold px-3 py-1 rounded-full border border-sky-400/30">{{ $jadwalHariIni->count() }} Kelas</span>
                    </div>

                    @if($jadwalHariIni->count() > 0)
                        <div class="space-y-5">
                        @foreach($jadwalHariIni as $jadwal)
                            @php
                                $sudahAbsen = $presensiHariIni->has($jadwal->id);
                            @endphp
                            <div class="bg-white/90 backdrop-blur-lg rounded-[2rem] shadow-xl border border-white p-7 relative overflow-hidden group hover:shadow-2xl transition-all duration-300">
                                <!-- Subtle gradient border effect -->
                                <div class="absolute top-0 left-0 w-2 h-full bg-gradient-to-b from-sky-400-dark to-primary"></div>
                                
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
                                    <div>
                                        <h4 class="text-xl font-black text-gray-900 mb-1">{{ $jadwal->nama_program }}</h4>
                                        <p class="text-sm font-semibold text-gray-500 bg-gray-100 px-3 py-1 rounded-lg inline-flex items-center gap-2">
                                            <i class="far fa-clock text-sky-700"></i> 
                                            {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                                        </p>
                                        @if($jadwal->program_studi)
                                            <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-3 py-1 rounded-lg inline-flex items-center gap-1.5 border border-indigo-100 ml-2">
                                                <i class="fas fa-graduation-cap text-indigo-500"></i>
                                                {{ $jadwal->program_studi }}
                                            </span>
                                        @else
                                            <span class="text-xs font-semibold text-gray-700 bg-gray-50 px-3 py-1 rounded-lg inline-flex items-center gap-1.5 border border-gray-200 ml-2">
                                                <i class="fas fa-globe text-gray-500"></i>
                                                Umum
                                            </span>
                                        @endif
                                    </div>
                                    <div class="bg-green-50 text-sky-700 font-bold text-xs px-4 py-2 rounded-xl border border-green-200 shadow-inner">
                                        👨‍🏫 {{ $jadwal->instruktur }}
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    @if($sudahAbsen)
                                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-sky-700 px-5 py-4 rounded-2xl flex items-center gap-4 shadow-sm">
                                            <div class="bg-green-200/50 p-2 rounded-full">
                                                <i class="fas fa-check-circle text-2xl text-sky-600"></i>
                                            </div>
                                            <div>
                                                <span class="font-bold block text-sm">Presensi Terkonfirmasi</span>
                                                <span class="text-xs opacity-80">Anda telah hadir di kelas ini.</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <button onclick="bukaModalAbsen({{ $jadwal->id }}, '{{ $jadwal->nama_program }}')" class="flex-1 bg-gradient-to-r from-gray-900 to-gray-800 text-white hover:from-black hover:to-gray-900 font-bold py-4 px-4 rounded-2xl shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2 relative overflow-hidden group/btn border border-gray-700">
                                                <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover/btn:w-[30rem] group-hover/btn:h-[30rem] opacity-10"></span>
                                                <i class="fas fa-camera text-xl z-10 group-hover/btn:scale-110 transition-transform"></i> 
                                                <span class="z-10 tracking-wide text-sm">Hadir (Kamera)</span>
                                            </button>
                                            
                                            <button onclick="bukaModalIzin({{ $jadwal->id }}, '{{ $jadwal->nama_program }}')" class="flex-1 bg-gradient-to-r from-orange-400 to-red-500 text-white hover:from-orange-500 hover:to-red-600 font-bold py-4 px-4 rounded-2xl shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2 relative overflow-hidden group/btnizin border border-orange-600/50">
                                                <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover/btnizin:w-[30rem] group-hover/btnizin:h-[30rem] opacity-10"></span>
                                                <i class="fas fa-envelope-open-text text-xl z-10 group-hover/btnizin:scale-110 transition-transform"></i> 
                                                <span class="z-10 tracking-wide text-sm">Izin / Sakit</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                
                                @if($jadwal->materis->count() > 0)
                                    <div class="mt-6 border-t border-gray-100 pt-5">
                                        <h5 class="font-extrabold text-gray-800 mb-4 text-sm flex items-center gap-2 uppercase tracking-wider"><i class="fas fa-book-open text-sky-700"></i> Materi Kelas</h5>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            @foreach($jadwal->materis as $materi)
                                                <div class="bg-gray-50/80 hover:bg-white rounded-2xl p-4 border border-gray-200 shadow-sm hover:shadow-md transition duration-300 flex justify-between items-center group/materi">
                                                    <div class="pr-3">
                                                        <h6 class="font-bold text-gray-800 text-sm group-hover/materi:text-sky-700 transition-colors line-clamp-1">{{ $materi->judul_materi }}</h6>
                                                        @if($materi->deskripsi)
                                                            <p class="text-xs font-medium text-gray-500 mt-1 line-clamp-1">{{ $materi->deskripsi }}</p>
                                                        @endif
                                                    </div>
                                                    <a href="{{ route('siswa.materi.download', $materi->id) }}" class="shrink-0 bg-white border border-gray-200 text-gray-600 hover:text-white hover:bg-sky-700 hover:border-sky-400-dark shadow-sm rounded-xl w-10 h-10 flex items-center justify-center transition-all duration-300 transform group-hover/materi:scale-105">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        </div>
                    @else
                        <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] p-12 text-center border border-white shadow-xl relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-gray-50/50"></div>
                            <div class="relative z-10">
                                <div class="bg-gradient-to-br from-gray-100 to-gray-200 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-white">
                                    <i class="fas fa-mug-hot text-4xl text-gray-400"></i>
                                </div>
                                <h4 class="text-xl font-black text-gray-800 mb-2">Libur Dulu, Bos!</h4>
                                <p class="text-gray-500 font-medium">Tidak ada jadwal kelas untuk hari ini. Silakan istirahat atau pelajari materi sebelumnya.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- TUGAS & KUIS -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-gradient-to-br from-[#F8B803] to-orange-500 text-white p-3 rounded-2xl shadow-lg shadow-orange-500/30">
                            <i class="fas fa-star text-lg"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Tugas & Kuis</h3>
                    </div>

                    @if($quizzes->count() > 0)
                        <div class="space-y-5">
                        @foreach($quizzes as $kuis)
                            @php
                                $hasil = $kuis->results->first();
                            @endphp
                            <div class="bg-white/90 backdrop-blur-lg rounded-[2rem] shadow-xl border border-white p-7 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                                <div class="absolute -right-6 -top-6 text-9xl text-gray-50 opacity-50 font-black italic pointer-events-none transform group-hover:scale-110 transition-transform duration-500">Q</div>
                                
                                <div class="relative z-10 flex flex-col h-full">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span class="inline-block px-3 py-1 rounded-lg bg-orange-100 text-orange-700 text-[10px] font-black uppercase tracking-widest mb-2 border border-orange-200">{{ $kuis->jadwalBelajar->nama_program }}</span>
                                            @if($kuis->jadwalBelajar->program_studi)
                                                <span class="inline-block px-3 py-1 rounded-lg bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest mb-2 border border-indigo-200 ml-1">{{ $kuis->jadwalBelajar->program_studi }}</span>
                                            @else
                                                <span class="inline-block px-3 py-1 rounded-lg bg-gray-100 text-gray-700 text-[10px] font-black uppercase tracking-widest mb-2 border border-gray-200 ml-1">Umum</span>
                                            @endif
                                            <h4 class="text-xl font-black text-gray-900 leading-tight">{{ $kuis->judul }}</h4>
                                        </div>
                                        <div class="bg-gray-100 text-gray-700 text-xs font-black px-3 py-1.5 rounded-xl border border-gray-200 shadow-inner flex items-center gap-1.5">
                                            <i class="fas fa-stopwatch text-orange-500 text-sm"></i> {{ $kuis->waktu_menit }}m
                                        </div>
                                    </div>
                                    
                                    @if($kuis->deskripsi)
                                        <p class="text-sm font-medium text-gray-500 mb-5 line-clamp-2">{{ $kuis->deskripsi }}</p>
                                    @else
                                        <div class="mb-5"></div>
                                    @endif

                                    <div class="mt-auto pt-4 border-t border-gray-100">
                                        @if($hasil)
                                            <div class="flex justify-between items-center bg-gray-50 p-4 rounded-2xl border border-gray-200">
                                                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Status: <br><span class="text-sky-600 text-sm"><i class="fas fa-check-circle"></i> Selesai</span></div>
                                                <div class="text-center">
                                                    <span class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nilai</span>
                                                    <span class="text-3xl font-black {{ $hasil->nilai >= 70 ? 'text-green-500' : 'text-red-500' }} drop-shadow-sm">{{ $hasil->nilai }}</span>
                                                </div>
                                            </div>
                                        @else
                                            @php
                                                $hariIniServer = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'][date('l')];
                                                $endDateTime = \Carbon\Carbon::parse(date('Y-m-d') . ' ' . $kuis->jadwalBelajar->jam_selesai);
                                                $isLocked = ($kuis->jadwalBelajar->hari !== $hariIniServer) || now()->greaterThan($endDateTime);
                                            @endphp
                                            
                                            @if($isLocked)
                                                <div class="flex justify-between items-center bg-gray-50 p-4 rounded-2xl border border-gray-200">
                                                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Status: <br><span class="text-red-600 text-sm"><i class="fas fa-lock"></i> Terkunci</span></div>
                                                    <div class="text-right text-xs text-gray-400 font-medium">
                                                        Waktu kelas telah<br>berakhir
                                                    </div>
                                                </div>
                                            @else
                                                <div class="text-right">
                                                    <a href="{{ route('siswa.quiz.take', $kuis->id) }}" class="inline-flex items-center justify-center w-full bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-black py-4 px-6 rounded-2xl shadow-lg shadow-orange-500/30 transition-all duration-300 group/btn overflow-hidden relative">
                                                        <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover/btn:w-[30rem] group-hover/btn:h-[30rem] opacity-20"></span>
                                                        <span class="relative z-10 flex items-center gap-2">Mulai Kerjakan <i class="fas fa-rocket group-hover/btn:translate-x-1 group-hover/btn:-translate-y-1 transition-transform"></i></span>
                                                    </a>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        </div>
                    @else
                        <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] p-10 text-center border border-white shadow-xl relative overflow-hidden">
                            <div class="bg-gradient-to-br from-yellow-100 to-orange-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner border border-white">
                                <i class="fas fa-glass-cheers text-4xl text-orange-400"></i>
                            </div>
                            <h4 class="text-xl font-black text-gray-800 mb-2">Bebas Tugas!</h4>
                            <p class="text-gray-500 font-medium">Bagus! Tidak ada kuis yang menunggu untuk diselesaikan.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- JADWAL MINGGUAN -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative z-10 mt-8">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-500 text-white p-3 rounded-2xl shadow-lg shadow-blue-500/30">
                        <i class="fas fa-calendar-week text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Jadwal Kelas Mingguan</h3>
                </div>

                @if($jadwalMingguan->isEmpty())
                    <div class="text-center text-gray-400 py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <i class="fas fa-calendar-times text-4xl mb-3 opacity-50"></i>
                        <p>Belum ada jadwal kelas mingguan untuk jurusan Anda.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($jadwalMingguan as $hari => $jadwalPerHari)
                        @php
                            $hariIniServer = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'][date('l')];
                            $isToday = ($hari === $hariIniServer);
                        @endphp
                        <div class="rounded-[1.5rem] border {{ $isToday ? 'border-blue-300 shadow-lg shadow-blue-100' : 'border-gray-100' }} overflow-hidden bg-white hover:shadow-xl transition-shadow duration-300 flex flex-col">
                            <div class="flex items-center justify-between px-6 py-4 {{ $isToday ? 'bg-gradient-to-r from-blue-500 to-indigo-500 text-white' : 'bg-gray-50 text-gray-700' }}">
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-calendar-day text-lg {{ $isToday ? 'text-white' : 'text-blue-400' }}"></i>
                                    <h4 class="font-black text-lg tracking-tight">{{ $hari }}</h4>
                                    @if($isToday)
                                        <span class="bg-white/20 text-white text-[10px] font-bold px-2 py-0.5 rounded-full border border-white/30 uppercase">Hari Ini</span>
                                    @endif
                                </div>
                                <span class="text-xs font-bold {{ $isToday ? 'text-white/80' : 'text-gray-400' }} uppercase tracking-wider">{{ $jadwalPerHari->count() }} kelas</span>
                            </div>
                            <div class="divide-y divide-gray-100 p-2 flex-grow">
                                @foreach($jadwalPerHari as $jadwal)
                                <div class="p-4 hover:bg-gray-50 rounded-xl transition-colors duration-200">
                                    <h5 class="font-black text-gray-900 text-base mb-2">{{ $jadwal->nama_program }}</h5>
                                    <div class="flex flex-col gap-2">
                                        <span class="text-xs font-semibold text-gray-600 bg-gray-100 px-3 py-1.5 rounded-lg flex items-center gap-2">
                                            <i class="far fa-clock text-blue-400 w-4"></i>
                                            {{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                                        </span>
                                        <span class="text-xs font-semibold text-sky-700 bg-green-50 px-3 py-1.5 rounded-lg flex items-center gap-2">
                                            <i class="fas fa-chalkboard-teacher text-green-500 w-4"></i>
                                            {{ $jadwal->instruktur }}
                                        </span>
                                        @if($jadwal->program_studi)
                                            <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-3 py-1.5 rounded-lg flex items-center gap-2">
                                                <i class="fas fa-graduation-cap text-indigo-500 w-4"></i>
                                                {{ $jadwal->program_studi }}
                                            </span>
                                        @else
                                            <span class="text-xs font-semibold text-gray-600 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-lg flex items-center gap-2">
                                                <i class="fas fa-globe text-gray-400 w-4"></i>
                                                Umum
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- RIWAYAT KEHADIRAN -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative overflow-hidden">
                <div class="absolute right-0 top-0 w-64 h-64 bg-gradient-to-br from-sky-400/10 to-transparent rounded-bl-full pointer-events-none"></div>
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white p-3 rounded-2xl shadow-lg shadow-blue-500/30">
                            <i class="fas fa-history text-lg"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Riwayat Kehadiran</h3>
                    </div>
                    <span class="bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest px-4 py-2 rounded-xl border border-gray-200">30 Sesi Terakhir</span>
                </div>

                @if($riwayatPresensi->count() > 0)
                <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm relative z-10">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 backdrop-blur-sm border-b border-gray-200 text-gray-500 text-xs uppercase tracking-widest">
                                <th class="px-6 py-4 font-black">Hari / Tanggal</th>
                                <th class="px-6 py-4 font-black">Kelas / Jadwal</th>
                                <th class="px-6 py-4 font-black">Waktu Absen</th>
                                <th class="px-6 py-4 font-black text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach($riwayatPresensi as $absen)
                            <tr class="hover:bg-sky-500/5 transition-colors duration-200 group">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800 group-hover:text-sky-700 transition-colors">
                                        {{ $absen->jadwalBelajar->hari ?? '-' }},
                                        {{ $absen->created_at->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 font-semibold">{{ $absen->jadwalBelajar->nama_program ?? '-' }}</td>
                                <td class="px-6 py-4 text-gray-500 font-medium">
                                    <span class="bg-gray-100 px-3 py-1 rounded-lg text-xs font-bold border border-gray-200">
                                        <i class="far fa-clock text-gray-400 mr-1"></i> {{ $absen->created_at->format('H:i') }} WIB
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($absen->status === 'hadir')
                                        <span class="inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-green-100 to-emerald-100 border border-green-200 text-sky-700 text-xs font-black px-4 py-1.5 rounded-xl shadow-sm">
                                            Hadir
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center gap-1.5 bg-gradient-to-r from-red-100 to-rose-100 border border-red-200 text-red-600 text-xs font-black px-4 py-1.5 rounded-xl shadow-sm">
                                            Tidak Hadir
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-16 bg-gray-50/50 rounded-3xl border border-dashed border-gray-300 relative z-10">
                    <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-gray-100">
                        <i class="fas fa-calendar-times text-4xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-500 font-bold text-lg">Belum ada riwayat kehadiran.</p>
                    <p class="text-gray-400 text-sm mt-1 font-medium">Hadiri kelas pertama Anda dan mulai absen!</p>
                </div>
                @endif
            </div>

            <!-- PENGUMUMAN DARI GURU -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative z-10 mt-8">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-gradient-to-br from-rose-500 to-pink-600 text-white p-3 rounded-2xl shadow-lg shadow-rose-500/30">
                        <i class="fas fa-bullhorn text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Papan Pengumuman & Kalender Akademik</h3>
                    @if($pengumuman->count() > 0)
                        <span class="bg-rose-100 text-rose-600 text-xs font-black px-3 py-1 rounded-full border border-rose-200">{{ $pengumuman->count() }} Baru</span>
                    @endif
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
                                <div class="flex gap-3 items-start flex-1">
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
                            </div>
                            @empty
                            <div class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-200 w-full">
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

    <!-- Modal WebRTC -->
    <div id="kameraModal" class="fixed inset-0 bg-gray-900/90 hidden items-center justify-center z-50 backdrop-blur-xl transition-opacity">
        <div class="bg-white rounded-[2.5rem] p-8 max-w-md w-full shadow-2xl relative overflow-hidden transform transition-all scale-95 opacity-0" id="kameraModalContent">
            <!-- Decorative circle -->
            <div class="absolute -top-16 -right-16 w-40 h-40 bg-gradient-to-br from-sky-400 to-green-400 rounded-full blur-2xl opacity-40"></div>
            
            <div class="flex justify-between items-center mb-6 relative z-10">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight" id="namaProgramModal">Presensi Kamera</h3>
                <button onclick="tutupModalAbsen()" class="w-12 h-12 bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded-full flex items-center justify-center text-gray-500 transition-colors duration-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="relative rounded-3xl overflow-hidden bg-black aspect-[4/3] shadow-inner mb-6 ring-4 ring-gray-100/50">
                <video id="videoElement" class="w-full h-full object-cover transform scale-x-[-1]" autoplay playsinline></video>
                
                <!-- Crosshair overlay -->
                <div class="absolute inset-0 pointer-events-none flex items-center justify-center opacity-30">
                    <div class="w-32 h-32 border-2 border-white rounded-full"></div>
                </div>

                <div id="loadingCam" class="absolute inset-0 flex flex-col items-center justify-center bg-gray-900/90 text-white z-10 backdrop-blur-sm">
                    <i class="fas fa-circle-notch fa-spin text-5xl mb-4 text-primary"></i>
                    <p class="font-bold tracking-widest uppercase text-sm animate-pulse">Menyiapkan Kamera</p>
                </div>
                <div id="errorCam" class="absolute inset-0 hidden flex-col items-center justify-center bg-red-900/95 text-white z-20 px-8 text-center backdrop-blur-sm">
                    <i class="fas fa-exclamation-triangle text-5xl mb-4 text-red-400"></i>
                    <p class="font-black text-xl mb-2">Akses Ditolak</p>
                    <p class="text-sm font-medium opacity-80 leading-relaxed">Mohon izinkan akses kamera pada browser Anda untuk melanjutkan absen selfie.</p>
                </div>
            </div>
            
            <form action="{{ route('siswa.absen') }}" method="POST" id="absenForm" class="relative z-10">
                @csrf
                <input type="hidden" name="jadwal_id" id="jadwal_id_input">
                <input type="hidden" name="image" id="image_base64">
                
                <button type="button" onclick="ambilFoto()" id="btnAmbilFoto" disabled class="w-full bg-gradient-to-r from-sky-600 to-blue-600 text-white hover:from-green-700 hover:to-primary-dark font-black py-4 rounded-2xl shadow-xl shadow-sky-500/30 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none text-lg flex items-center justify-center gap-3 relative overflow-hidden group">
                    <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-full group-hover:h-56 opacity-10"></span>
                    <i class="fas fa-camera text-2xl group-hover:scale-110 transition-transform"></i> 
                    <span class="relative z-10">Ambil Selfie & Hadir</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Update Profil -->
    <div id="profilModal" class="fixed inset-0 bg-gray-900/90 hidden items-center justify-center z-50 backdrop-blur-xl transition-opacity">
        <div class="bg-white rounded-[2.5rem] p-8 max-w-md w-full shadow-2xl relative overflow-hidden transform transition-all scale-95 opacity-0" id="profilModalContent">
            <div class="absolute -top-16 -right-16 w-40 h-40 bg-gradient-to-br from-blue-400 to-sky-400 rounded-full blur-2xl opacity-40 pointer-events-none"></div>
            
            <div class="flex justify-between items-center mb-6 relative z-10">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Update Foto Profil</h3>
                <button onclick="tutupModalProfil()" class="w-12 h-12 bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded-full flex items-center justify-center text-gray-500 transition-colors duration-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form action="{{ route('siswa.profil.update') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Foto Baru</label>
                    <div class="relative group">
                        <input type="file" name="foto_profil" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center group-hover:border-primary-dark group-hover:bg-primary/5 transition-colors duration-300">
                            <i class="fas fa-user-circle text-4xl text-gray-400 mb-2 group-hover:text-primary-dark"></i>
                            <p class="text-sm font-bold text-gray-600">Ketuk untuk memilih foto</p>
                            <p class="text-xs text-gray-400 mt-1">Maks. 2MB (JPG/PNG)</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full mt-4 bg-gradient-to-r from-primary-dark to-green-600 text-white hover:from-green-700 hover:to-primary-dark font-black py-4 rounded-2xl shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-lg flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Simpan Foto
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Izin/Sakit -->
    <div id="izinModal" class="fixed inset-0 bg-gray-900/90 hidden items-center justify-center z-50 backdrop-blur-xl transition-opacity">
        <div class="bg-white rounded-[2.5rem] p-8 max-w-md w-full shadow-2xl relative overflow-hidden transform transition-all scale-95 opacity-0" id="izinModalContent">
            <!-- Decorative circle -->
            <div class="absolute -top-16 -right-16 w-40 h-40 bg-gradient-to-br from-orange-400 to-red-400 rounded-full blur-2xl opacity-40 pointer-events-none"></div>
            
            <div class="flex justify-between items-center mb-6 relative z-10">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Ajukan Izin / Sakit</h3>
                <button onclick="tutupModalIzin()" class="w-12 h-12 bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded-full flex items-center justify-center text-gray-500 transition-colors duration-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <p class="text-gray-500 text-sm font-medium mb-6 relative z-10">Anda akan mengajukan izin untuk kelas <strong id="namaProgramIzin" class="text-gray-800"></strong>.</p>
            
            <form action="{{ route('siswa.izin') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-5">
                @csrf
                <input type="hidden" name="jadwal_id" id="izin_jadwal_id">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Status Keterangan</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="izin" class="peer sr-only" required>
                            <div class="rounded-xl border-2 border-gray-200 px-4 py-3 text-center peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700 font-semibold transition-all">
                                <i class="fas fa-envelope text-lg mb-1 block"></i>
                                Izin Acara
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="sakit" class="peer sr-only" required>
                            <div class="rounded-xl border-2 border-gray-200 px-4 py-3 text-center peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 font-semibold transition-all">
                                <i class="fas fa-clinic-medical text-lg mb-1 block"></i>
                                Sakit
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Unggah Foto Surat Keterangan</label>
                    <div class="relative group">
                        <input type="file" name="bukti_surat" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center group-hover:border-sky-400-dark group-hover:bg-sky-500/5 transition-colors duration-300">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2 group-hover:text-sky-700"></i>
                            <p class="text-sm font-bold text-gray-600">Ketuk untuk memilih foto</p>
                            <p class="text-xs text-gray-400 mt-1">Maks. 5MB (JPG/PNG)</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full mt-4 bg-gradient-to-r from-gray-900 to-gray-800 text-white hover:from-black hover:to-gray-900 font-black py-4 rounded-2xl shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-lg flex items-center justify-center gap-2">
                    <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    <!-- Custom Styles for Animations -->
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 10s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        .animate-bounce-slow {
            animation: bounce 3s infinite;
        }
    </style>

    @push('scripts')
    <script>
        const video = document.getElementById('videoElement');
        const loading = document.getElementById('loadingCam');
        const errorCam = document.getElementById('errorCam');
        const btnAmbilFoto = document.getElementById('btnAmbilFoto');
        const imageInput = document.getElementById('image_base64');
        const absenForm = document.getElementById('absenForm');
        let stream = null;

        function bukaModalAbsen(jadwalId, namaProgram) {
            document.body.style.overflow = 'hidden';
            document.getElementById('jadwal_id_input').value = jadwalId;
            document.getElementById('namaProgramModal').innerText = namaProgram;
            
            const modal = document.getElementById('kameraModal');
            const content = document.getElementById('kameraModalContent');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
            
            // Reset state
            errorCam.classList.add('hidden');
            loading.classList.remove('hidden');
            btnAmbilFoto.disabled = true;

            // Minta akses kamera
            if(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
                .then(function(s) {
                    stream = s;
                    video.srcObject = stream;
                    video.onloadedmetadata = () => {
                        loading.classList.add('hidden');
                        btnAmbilFoto.disabled = false;
                    };
                })
                .catch(function(err) {
                    console.error("Error WebRTC:", err);
                    loading.classList.add('hidden');
                    errorCam.classList.remove('hidden');
                    errorCam.classList.add('flex');
                });
            } else {
                loading.classList.add('hidden');
                errorCam.classList.remove('hidden');
                errorCam.classList.add('flex');
                errorCam.querySelector('p:last-child').innerText = "Browser tidak mendukung WebRTC.";
            }
        }

        function tutupModalAbsen() {
            document.body.style.overflow = 'auto';
            const modal = document.getElementById('kameraModal');
            const content = document.getElementById('kameraModalContent');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if(stream) {
                    stream.getTracks().forEach(track => track.stop());
                }
            }, 300);
        }

        function bukaModalIzin(jadwalId, namaProgram) {
            document.body.style.overflow = 'hidden';
            document.getElementById('izin_jadwal_id').value = jadwalId;
            document.getElementById('namaProgramIzin').innerText = namaProgram;
            
            const modal = document.getElementById('izinModal');
            const content = document.getElementById('izinModalContent');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function tutupModalIzin() {
            document.body.style.overflow = 'auto';
            const modal = document.getElementById('izinModal');
            const content = document.getElementById('izinModalContent');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        function ambilFoto() {
            btnAmbilFoto.disabled = true;
            btnAmbilFoto.innerHTML = '<i class="fas fa-spinner fa-spin text-xl"></i> <span class="relative z-10">Memproses...</span>';
            
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            
            // Mirror image
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            imageInput.value = canvas.toDataURL('image/jpeg', 0.8);
            
            // Suara jepret
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.type = 'square';
                oscillator.frequency.setValueAtTime(150, audioContext.currentTime);
                oscillator.frequency.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);
                
                gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.start();
                oscillator.stop(audioContext.currentTime + 0.1);
            } catch(e) {} // Ignore audio errors

            setTimeout(() => {
                const formData = new FormData(absenForm);
                fetch(absenForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        btnAmbilFoto.innerHTML = '<i class="fas fa-check text-xl"></i> <span class="relative z-10">Berhasil!</span>';
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        alert(data.message || 'Gagal melakukan presensi.');
                        btnAmbilFoto.disabled = false;
                        btnAmbilFoto.innerHTML = '<i class="fas fa-camera text-2xl"></i> <span class="relative z-10">Ambil Selfie & Hadir</span>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan jaringan.');
                    btnAmbilFoto.disabled = false;
                    btnAmbilFoto.innerHTML = '<i class="fas fa-camera text-2xl"></i> <span class="relative z-10">Ambil Selfie & Hadir</span>';
                });
            }, 300);
        }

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
        // ========== MODAL PROFIL SISWA ==========
        function bukaModalProfil() {
            document.body.style.overflow = 'hidden';
            const modal   = document.getElementById('profilSiswaModal');
            const content = document.getElementById('profilSiswaModalContent');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                content.classList.remove('scale-95','opacity-0');
                content.classList.add('scale-100','opacity-100');
            }, 10);
        }
        function tutupModalProfil() {
            document.body.style.overflow = 'auto';
            const modal   = document.getElementById('profilSiswaModal');
            const content = document.getElementById('profilSiswaModalContent');
            content.classList.remove('scale-100','opacity-100');
            content.classList.add('scale-95','opacity-0');
            stopProfilCamera();
            setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300);
        }
        
        // Profile Modal Camera & File Logic
        let profilStream = null;

        function switchProfilMode(mode) {
            const tabFile = document.getElementById('tab-file-btn');
            const tabCamera = document.getElementById('tab-camera-btn');
            const modeFile = document.getElementById('profil-mode-file');
            const modeCamera = document.getElementById('profil-mode-camera');

            if (mode === 'file') {
                tabFile.classList.add('bg-white', 'text-gray-800', 'shadow-sm');
                tabCamera.classList.remove('bg-white', 'text-gray-800', 'shadow-sm');
                modeFile.classList.remove('hidden');
                modeCamera.classList.add('hidden');
                stopProfilCamera();
                document.getElementById('foto_profil_base64_input').value = '';
                document.getElementById('foto_profil_siswa').required = true;
            } else {
                tabCamera.classList.add('bg-white', 'text-gray-800', 'shadow-sm');
                tabFile.classList.remove('bg-white', 'text-gray-800', 'shadow-sm');
                modeCamera.classList.remove('hidden');
                modeFile.classList.add('hidden');
                document.getElementById('foto_profil_siswa').value = '';
                document.getElementById('foto_profil_siswa').required = false;
                startProfilCamera();
            }
        }

        function previewUploadedPhoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const preview = document.getElementById('profil_preview');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function startProfilCamera() {
            const video = document.getElementById('profilVideo');
            const snapBtn = document.getElementById('snap-profil-cam-btn');
            const loading = document.getElementById('camera-loading');

            if (profilStream) return;

            loading.classList.remove('hidden');
            navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
                .then(stream => {
                    profilStream = stream;
                    video.srcObject = stream;
                    video.onloadedmetadata = () => {
                        loading.classList.add('hidden');
                        snapBtn.disabled = false;
                    };
                })
                .catch(err => {
                    console.error("Gagal akses kamera: ", err);
                    loading.innerHTML = '<i class="fas fa-exclamation-triangle text-red-500"></i> Kamera Gagal Diaktifkan';
                    alert("Gagal mengakses kamera. Pastikan izin kamera telah diberikan.");
                });
        }

        function stopProfilCamera() {
            if (profilStream) {
                profilStream.getTracks().forEach(track => track.stop());
                profilStream = null;
                const video = document.getElementById('profilVideo');
                if (video) video.srcObject = null;
                const snapBtn = document.getElementById('snap-profil-cam-btn');
                if (snapBtn) snapBtn.disabled = true;
            }
        }

        function captureProfilPhoto() {
            const video = document.getElementById('profilVideo');
            const canvas = document.getElementById('profilCanvas');
            const preview = document.getElementById('profil_preview');
            const base64Input = document.getElementById('foto_profil_base64_input');

            if (!video.videoWidth) return;

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');

            // Mirror image
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            const base64Data = canvas.toDataURL('image/jpeg', 0.9);
            base64Input.value = base64Data;
            
            preview.src = base64Data;
            preview.classList.remove('hidden');

            alert("Foto berhasil diambil dari kamera! Klik 'Simpan Foto' untuk menyimpan.");
            stopProfilCamera();
        }
    </script>
    @endpush

    {{-- ===== MODAL FOTO PROFIL SISWA ===== --}}
    <div id="profilSiswaModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-xl">
        <div id="profilSiswaModalContent"
             class="bg-white rounded-[2.5rem] p-8 max-w-sm w-full mx-4 shadow-2xl relative overflow-hidden transform transition-all duration-300 scale-95 opacity-0">

            {{-- Close --}}
            <button onclick="tutupModalProfil()"
                    class="absolute top-5 right-5 w-10 h-10 bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded-full flex items-center justify-center text-gray-500 transition-colors">
                <i class="fas fa-times"></i>
            </button>

            {{-- Decoration blob --}}
            <div class="absolute -top-10 -right-10 w-36 h-36 bg-sky-400/20 rounded-full blur-2xl pointer-events-none"></div>

            <h3 class="text-2xl font-black text-gray-900 mb-1">Update Foto Profil</h3>
            <p class="text-sm text-gray-400 mb-4 font-medium">Foto akan tampil di kartu pelajar & chat konseling</p>

            <form action="{{ route('siswa.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                {{-- Mode Switch Tabs --}}
                <div class="flex gap-1 p-1 bg-gray-100 rounded-xl text-xs font-bold text-gray-500 mb-2">
                    <button type="button" id="tab-file-btn" onclick="switchProfilMode('file')" class="flex-1 py-2 rounded-lg text-center bg-white text-gray-800 shadow-sm transition">Upload File</button>
                    <button type="button" id="tab-camera-btn" onclick="switchProfilMode('camera')" class="flex-1 py-2 rounded-lg text-center hover:text-gray-800 transition">Ambil Kamera</button>
                </div>

                {{-- Hidden input for Base64 --}}
                <input type="hidden" name="foto_profil_base64" id="foto_profil_base64_input">

                {{-- Preview --}}
                <div class="flex justify-center">
                    @if($wargaBelajar->foto_profil)
                        <img id="profil_preview" src="{{ asset($wargaBelajar->foto_profil) }}"
                             class="w-28 h-28 rounded-full object-cover border-4 border-sky-400 shadow-lg">
                    @else
                        <img id="profil_preview" src="" alt=""
                             class="w-28 h-28 rounded-full object-cover border-4 border-sky-400 shadow-lg hidden">
                    @endif
                </div>

                {{-- Mode 1: File --}}
                <div id="profil-mode-file" class="relative group cursor-pointer">
                    <input id="foto_profil_siswa" type="file" name="foto_profil" accept="image/*" required
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                           onchange="previewUploadedPhoto(this)">
                    <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl p-5 text-center
                                group-hover:border-sky-500 group-hover:bg-sky-50 transition-colors duration-300">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 group-hover:text-sky-500"></i>
                        <p class="text-sm font-bold text-gray-600 group-hover:text-sky-700">Pilih foto dari perangkat</p>
                        <p class="text-xs text-gray-400 mt-0.5">Maks. 2MB · JPG / PNG</p>
                    </div>
                </div>

                {{-- Mode 2: Camera --}}
                <div id="profil-mode-camera" class="hidden space-y-3">
                    <div class="relative w-full h-40 bg-slate-900 rounded-2xl overflow-hidden border border-slate-700 flex items-center justify-center">
                        <video id="profilVideo" class="w-full h-full object-cover transform scale-x-[-1]" autoplay playsinline></video>
                        <canvas id="profilCanvas" class="hidden"></canvas>
                        <div id="camera-loading" class="absolute inset-0 flex items-center justify-center bg-slate-900/80 text-white font-bold text-xs gap-2">
                            <i class="fas fa-circle-notch animate-spin text-sky-400"></i> Menghubungkan Kamera...
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" id="snap-profil-cam-btn" onclick="captureProfilPhoto()" disabled
                                class="w-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700 text-white text-xs font-black py-2.5 rounded-xl flex items-center justify-center gap-1.5 transition shadow disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-camera"></i> Jepret & Gunakan Foto
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-slate-900 to-slate-800 hover:from-black hover:to-slate-900
                               text-white font-black py-4 rounded-2xl shadow-xl transition-all duration-300 hover:-translate-y-1
                               flex items-center justify-center gap-2 text-base border border-slate-700">
                    <i class="fas fa-save"></i> Simpan Foto Baru
                </button>
            </form>
        </div>
    </div>
</x-app-layout>


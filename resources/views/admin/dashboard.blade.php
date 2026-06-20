<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-gray-800 leading-tight bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-500">
            <i class="fas fa-chart-line mr-2"></i>
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <!-- Animated BG Blobs -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-blue-300/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[30%] -right-[10%] w-96 h-96 rounded-full bg-indigo-300/30 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-[5%] left-[30%] w-72 h-72 rounded-full bg-primary/20 mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <div class="py-12 bg-gray-50/50 min-h-screen relative z-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="backdrop-blur-md bg-white/60 border border-green-200 text-green-700 p-5 rounded-2xl shadow-lg flex items-center gap-4" role="alert">
                    <div class="bg-green-100 p-3 rounded-xl"><i class="fas fa-check text-xl text-green-600"></i></div>
                    <div>
                        <p class="font-bold text-lg">Berhasil!</p>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            <!-- BENTO GRID STATS -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

                <!-- Total Siswa -->
                <div class="col-span-1 bg-gradient-to-br from-primary-dark to-green-600 text-white rounded-3xl p-6 shadow-md relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="bg-white/20 w-11 h-11 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-user-graduate text-xl"></i>
                        </div>
                        <p class="text-white/70 text-xs font-semibold uppercase tracking-wider mb-1">Total Siswa</p>
                        <p class="text-4xl font-black">{{ $totalSiswa }}</p>
                    </div>
                </div>

                <!-- Total Guru -->
                <div class="col-span-1 bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-3xl p-6 shadow-md relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="bg-white/20 w-11 h-11 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-chalkboard-teacher text-xl"></i>
                        </div>
                        <p class="text-white/70 text-xs font-semibold uppercase tracking-wider mb-1">Total Guru</p>
                        <p class="text-4xl font-black">{{ $totalGuru }}</p>
                    </div>
                </div>

                <!-- Total Jadwal -->
                <div class="col-span-1 bg-gradient-to-br from-amber-400 to-orange-500 text-white rounded-3xl p-6 shadow-md relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="bg-white/20 w-11 h-11 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-calendar-alt text-xl"></i>
                        </div>
                        <p class="text-white/70 text-xs font-semibold uppercase tracking-wider mb-1">Total Jadwal</p>
                        <p class="text-4xl font-black">{{ $totalJadwal }}</p>
                    </div>
                </div>

                <!-- Kehadiran Hari Ini -->
                <div class="col-span-1 bg-white rounded-3xl p-6 shadow-sm border border-gray-100 relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary/20 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="bg-primary/20 w-11 h-11 rounded-2xl flex items-center justify-center mb-4 text-primary-dark">
                            <i class="fas fa-clipboard-check text-xl"></i>
                        </div>
                        <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-1">Hadir Hari Ini</p>
                        <p class="text-4xl font-black text-gray-800">{{ $hadirHariIni }}</p>
                    </div>
                </div>
            </div>

            <!-- CHART + QUICK ACTIONS -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Chart Kehadiran 7 Hari -->
                <div class="lg:col-span-2 bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white p-3 rounded-2xl shadow-lg shadow-blue-500/30">
                                <i class="fas fa-chart-bar text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Kehadiran 7 Hari Terakhir</h3>
                        </div>
                        <span class="text-xs font-black text-gray-400 uppercase tracking-widest bg-gray-100 border border-gray-200 px-4 py-2 rounded-xl">Real-time</span>
                    </div>
                    <div class="relative h-64 w-full">
                        <canvas id="kehadiranChart"></canvas>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 text-white rounded-[2rem] p-8 shadow-2xl flex flex-col justify-between border border-gray-700 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-500/20 rounded-full blur-3xl"></div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-black mb-2">Aksi Cepat</h3>
                        <p class="text-gray-400 text-sm mb-8 font-medium">Kelola data sistem dari sini.</p>
                    </div>
                    <div class="space-y-3 relative z-10">
                        <a href="{{ route('admin.export') }}"
                            class="w-full flex items-center gap-4 bg-white/10 hover:bg-gradient-to-r hover:from-primary-dark hover:to-green-600 border border-white/20 hover:border-green-600 rounded-2xl py-4 px-5 font-bold transition-all duration-300 backdrop-blur-md transform hover:-translate-y-0.5">
                            <div class="bg-primary/30 p-2.5 rounded-xl"><i class="fas fa-file-csv text-primary text-lg"></i></div>
                            <span>Unduh Laporan CSV</span>
                        </a>
                        <a href="{{ route('admin.tagihan.index') }}"
                            class="w-full flex items-center gap-4 bg-white/10 hover:bg-gradient-to-r hover:from-emerald-600 hover:to-teal-600 border border-white/20 hover:border-emerald-500 rounded-2xl py-4 px-5 font-bold transition-all duration-300 backdrop-blur-md transform hover:-translate-y-0.5">
                            <div class="bg-emerald-500/30 p-2.5 rounded-xl"><i class="fas fa-file-invoice-dollar text-emerald-400 text-lg"></i></div>
                            <span>💰 Kelola Tagihan</span>
                        </a>
                        <a href="{{ route('admin.pengaduan.index') }}"
                            class="w-full flex items-center gap-4 bg-white/10 hover:bg-gradient-to-r hover:from-orange-500 hover:to-red-500 border border-white/20 hover:border-orange-500 rounded-2xl py-4 px-5 font-bold transition-all duration-300 backdrop-blur-md transform hover:-translate-y-0.5">
                            <div class="bg-orange-500/30 p-2.5 rounded-xl"><i class="fas fa-bullhorn text-orange-400 text-lg"></i></div>
                            <span>📢 Pengaduan Fasilitas</span>
                        </a>
                        <a href="{{ route('admin.tracer.index') }}"
                            class="w-full flex items-center gap-4 bg-white/10 hover:bg-gradient-to-r hover:from-amber-500 hover:to-orange-500 border border-white/20 hover:border-amber-500 rounded-2xl py-4 px-5 font-bold transition-all duration-300 backdrop-blur-md transform hover:-translate-y-0.5">
                            <div class="bg-amber-500/30 p-2.5 rounded-xl"><i class="fas fa-user-graduate text-amber-400 text-lg"></i></div>
                            <span>🎓 Tracer Study Alumni</span>
                        </a>
                        <div class="pt-3 border-t border-white/10 text-center">
                            <p class="text-xs text-gray-500 font-medium">SMK Farmako Medika Plus &copy; {{ date('Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✨ FITUR BARU: BENTO GRID -->
            <div>
                <div class="flex items-center gap-3 mb-5">
                    <div class="bg-gradient-to-br from-violet-500 to-purple-600 text-white p-3 rounded-2xl shadow-lg">
                        <i class="fas fa-star text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">✨ Fitur Terbaru</h3>
                        <p class="text-sm text-gray-400">Kelola layanan unggulan yang tersedia di SIMABK</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    {{-- 💰 Tagihan & Pembayaran --}}
                    <a href="{{ route('admin.tagihan.index') }}"
                        class="group relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-500 to-teal-600 p-7 shadow-xl text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 block">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="absolute bottom-3 right-4 opacity-10 text-[6rem] leading-none">💰</div>
                        <div class="relative z-10">
                            <div class="mb-4 w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-inner text-3xl">
                                💰
                            </div>
                            <h4 class="text-xl font-black mb-1">Tagihan & Pembayaran</h4>
                            <p class="text-emerald-100 text-sm leading-relaxed">Buat & kelola tagihan siswa. Pantau status pembayaran QRIS, e-wallet, VA.</p>
                            <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-white/80 bg-white/20 rounded-full px-3 py-1.5 w-fit">
                                <i class="fas fa-arrow-right text-[10px]"></i> Kelola Tagihan
                            </div>
                        </div>
                    </a>

                    {{-- 📢 Pengaduan Fasilitas --}}
                    <a href="{{ route('admin.pengaduan.index') }}"
                        class="group relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 to-red-500 p-7 shadow-xl text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 block">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="absolute bottom-3 right-4 opacity-10 text-[6rem] leading-none">🛠️</div>
                        <div class="relative z-10">
                            <div class="mb-4 w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-inner text-3xl">
                                📢
                            </div>
                            <h4 class="text-xl font-black mb-1">Pengaduan Fasilitas</h4>
                            <p class="text-orange-100 text-sm leading-relaxed">Terima laporan kerusakan dari siswa & guru. Update status penanganan Sarpras.</p>
                            <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-white/80 bg-white/20 rounded-full px-3 py-1.5 w-fit">
                                <i class="fas fa-arrow-right text-[10px]"></i> Lihat Laporan
                            </div>
                        </div>
                    </a>

                    {{-- 🎓 Tracer Study Alumni --}}
                    <a href="{{ route('admin.tracer.index') }}"
                        class="group relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-amber-500 to-orange-600 p-7 shadow-xl text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 block">
                        <div class="absolute -right-6 -top-6 w-28 h-28 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                        <div class="absolute bottom-3 right-4 opacity-10 text-[6rem] leading-none">🎓</div>
                        <div class="relative z-10">
                            <div class="mb-4 w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-inner text-3xl">
                                🎓
                            </div>
                            <h4 class="text-xl font-black mb-1">Tracer Study Alumni</h4>
                            <p class="text-amber-100 text-sm leading-relaxed">Pantau data karir alumni. Laporan otomatis untuk kebutuhan akreditasi institusi.</p>
                            <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-white/80 bg-white/20 rounded-full px-3 py-1.5 w-fit">
                                <i class="fas fa-arrow-right text-[10px]"></i> Data Alumni
                            </div>
                        </div>
                    </a>

                </div>
            </div>

            <!-- DISTRIBUSI JURUSAN -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white">
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-gradient-to-br from-violet-500 to-purple-600 text-white p-3 rounded-2xl shadow-lg shadow-violet-500/30">
                        <i class="fas fa-layer-group text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Distribusi Siswa per Jurusan</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($distribusiJurusan as $jurusan)
                    @php
                        $colors = [
                            'Farmasi Klinis & Komunitas' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-200', 'icon' => 'bg-emerald-100 text-emerald-600', 'bar' => 'bg-emerald-400'],
                            'Asisten Keperawatan'       => ['bg' => 'bg-sky-50',     'border' => 'border-sky-200',     'icon' => 'bg-sky-100 text-sky-600',     'bar' => 'bg-sky-400'],
                            'Teknologi Laboratorium Medik' => ['bg' => 'bg-violet-50', 'border' => 'border-violet-200', 'icon' => 'bg-violet-100 text-violet-600', 'bar' => 'bg-violet-400'],
                        ];
                        $c = $colors[$jurusan->program_studi] ?? ['bg' => 'bg-gray-50', 'border' => 'border-gray-200', 'icon' => 'bg-gray-100 text-gray-600', 'bar' => 'bg-gray-400'];
                        $pct = $totalSiswa > 0 ? round(($jurusan->total / $totalSiswa) * 100) : 0;
                    @endphp
                    <div class="rounded-2xl p-5 border {{ $c['bg'] }} {{ $c['border'] }}">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $c['icon'] }}">
                                <i class="fas fa-flask"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm leading-tight">{{ $jurusan->program_studi }}</p>
                            </div>
                        </div>
                        <p class="text-4xl font-black text-gray-800 mb-3">{{ $jurusan->total }}</p>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="{{ $c['bar'] }} h-2 rounded-full transition-all duration-700" style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1.5">{{ $pct }}% dari total siswa</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- MANAJEMEN GURU -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white p-3 rounded-2xl shadow-lg shadow-blue-500/30">
                            <i class="fas fa-chalkboard-teacher text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Manajemen Guru</h3>
                    </div>
                    <button onclick="bukaModalGuru()" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-indigo-600 hover:to-blue-600 text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-user-plus"></i> Tambah Guru Baru
                    </button>
                </div>

                @if($daftarGuru->count() > 0)
                <div class="overflow-hidden rounded-2xl border border-gray-100">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-5 py-3">No</th>
                                <th class="px-5 py-3">Nama Guru</th>
                                <th class="px-5 py-3">Email</th>
                                <th class="px-5 py-3">School ID</th>
                                <th class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($daftarGuru as $idx => $guru)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-3.5 text-gray-400 font-medium">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                            {{ strtoupper(substr($guru->name, 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-gray-800">{{ $guru->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-gray-500">{{ $guru->email }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">School #{{ $guru->school_id }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <form action="{{ route('admin.guru.delete', $guru->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun guru ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                            <i class="fas fa-trash-alt mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <i class="fas fa-user-slash text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada guru terdaftar.</p>
                    <button onclick="bukaModalGuru()" class="mt-4 bg-blue-600 text-white px-5 py-2 rounded-xl font-bold text-sm hover:bg-blue-700 transition">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Guru Pertama
                    </button>
                </div>
                @endif
            </div>

            <!-- MANAJEMEN JADWAL BELAJAR -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-amber-400 to-orange-500 text-white p-3 rounded-2xl shadow-lg shadow-amber-400/30">
                            <i class="fas fa-calendar-alt text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Manajemen Jadwal Belajar</h3>
                    </div>
                    <button onclick="bukaModalJadwal()" class="bg-gradient-to-r from-amber-500 to-orange-500 hover:from-orange-500 hover:to-amber-500 text-white px-6 py-3 rounded-2xl font-bold text-sm transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-plus"></i> Tambah Jadwal
                    </button>
                </div>

                @if($daftarJadwal->count() > 0)
                <div class="overflow-hidden rounded-2xl border border-gray-100">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-5 py-3">No</th>
                                <th class="px-5 py-3">Program / Kelas</th>
                                <th class="px-5 py-3">Hari</th>
                                <th class="px-5 py-3">Jurusan</th>
                                <th class="px-5 py-3">Jam</th>
                                <th class="px-5 py-3">Instruktur</th>
                                <th class="px-5 py-3">School ID</th>
                                <th class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($daftarJadwal as $idx => $jadwal)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-3.5 text-gray-400 font-medium">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5 font-semibold text-gray-800">{{ $jadwal->nama_program }}</td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $hariColor = ['Senin'=>'bg-blue-100 text-blue-700','Selasa'=>'bg-purple-100 text-purple-700','Rabu'=>'bg-green-100 text-green-700','Kamis'=>'bg-yellow-100 text-yellow-700','Jumat'=>'bg-orange-100 text-orange-700','Sabtu'=>'bg-pink-100 text-pink-700','Minggu'=>'bg-red-100 text-red-700'];
                                        $hc = $hariColor[$jadwal->hari] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $hc }}">{{ $jadwal->hari }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs">
                                    @if($jadwal->program_studi)
                                        <span class="bg-indigo-100 text-indigo-700 font-semibold px-2.5 py-1 rounded-full shadow-sm">{{ $jadwal->program_studi }}</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-600 font-semibold px-2.5 py-1 rounded-full">Umum / Semua</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-gray-600 font-mono text-xs">{{ substr($jadwal->jam_mulai,0,5) }} – {{ substr($jadwal->jam_selesai,0,5) }}</td>
                                <td class="px-5 py-3.5 text-gray-600">{{ $jadwal->instruktur }}</td>
                                <td class="px-5 py-3.5"><span class="bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-full">School #{{ $jadwal->school_id }}</span></td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="editJadwal({{ $jadwal }})" class="text-blue-500 bg-blue-50 hover:bg-blue-500 hover:text-white p-2 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                        <form action="{{ route('admin.jadwal.delete', $jadwal->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini? Semua kuis dan materi terkait juga akan terhapus.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 bg-red-50 hover:bg-red-500 hover:text-white p-2 rounded-lg transition" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <i class="fas fa-calendar-times text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada jadwal belajar.</p>
                    <button onclick="bukaModalJadwal()" class="mt-4 bg-amber-500 text-white px-5 py-2 rounded-xl font-bold text-sm hover:bg-amber-600 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Jadwal Pertama
                    </button>
                </div>
                @endif
            </div>

            <!-- LAPORAN KEHADIRAN -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 text-white p-3 rounded-2xl shadow-lg shadow-emerald-500/30">
                        <i class="fas fa-file-download text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Export Laporan Kehadiran</h3>
                </div>
                <form action="{{ route('admin.laporan') }}" method="GET" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Dari Tanggal</label>
                        <input type="date" name="dari" value="{{ date('Y-m-01') }}" class="rounded-xl border-gray-200 focus:border-emerald-400 focus:ring focus:ring-emerald-100 bg-gray-50 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
                        <input type="date" name="sampai" value="{{ date('Y-m-d') }}" class="rounded-xl border-gray-200 focus:border-emerald-400 focus:ring focus:ring-emerald-100 bg-gray-50 text-sm">
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-teal-500 hover:to-emerald-500 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition-all shadow-lg flex items-center gap-2">
                        <i class="fas fa-download"></i> Download CSV
                    </button>
                    <a href="{{ route('admin.export') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl font-bold text-sm transition flex items-center gap-2">
                        <i class="fas fa-file-csv text-green-600"></i> Semua Data
                    </a>
                </form>
            </div>

        </div>
    </div>

    <!-- Modal Tambah/Edit Jadwal -->
    <div id="jadwalModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-3xl p-8 max-w-lg w-full shadow-2xl transform transition-all scale-95 mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 id="jadwalModalTitle" class="text-2xl font-bold text-gray-800">Tambah Jadwal Baru</h3>
                <button onclick="tutupModalJadwal()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form id="jadwalForm" action="{{ route('admin.jadwal.store') }}" method="POST" class="space-y-4">
                @csrf
                <span id="jadwalMethodField"></span>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">School ID</label>
                        <input type="number" name="school_id" id="jf_school_id" required value="1" min="1" class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Hari</label>
                        <select name="hari" id="jf_hari" required class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
                            <option value="">-- Pilih Hari --</option>
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                <option value="{{ $hari }}">{{ $hari }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Program / Kelas</label>
                    <input type="text" name="nama_program" id="jf_nama_program" required placeholder="Contoh: Farmasi Klinis XII A" class="w-full rounded-xl border-gray-300 focus:border-amber-400 focus:ring focus:ring-amber-100 bg-gray-50 text-sm">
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
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 text-white font-bold rounded-xl hover:bg-amber-600 shadow-lg transition">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>


        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 10s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
    </style>

    <!-- Modal Tambah Guru -->
    <div id="guruModal" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-3xl p-8 max-w-lg w-full shadow-2xl transform transition-transform scale-95">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Tambah Guru Baru</h3>
                <button onclick="tutupModalGuru()" class="text-gray-400 hover:text-red-500 text-xl"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('admin.guru.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap Guru</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso, S.Pd" class="w-full rounded-xl border-gray-300 focus:border-blue-400 focus:ring focus:ring-blue-100 bg-gray-50 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Aktif</label>
                    <input type="email" name="email" required placeholder="guru@smkfarmako.sch.id" class="w-full rounded-xl border-gray-300 focus:border-blue-400 focus:ring focus:ring-blue-100 bg-gray-50 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password Awal</label>
                    <input type="password" name="password" required placeholder="Min. 6 karakter" class="w-full rounded-xl border-gray-300 focus:border-blue-400 focus:ring focus:ring-blue-100 bg-gray-50 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">School ID</label>
                    <input type="number" name="school_id" required value="1" min="1" class="w-full rounded-xl border-gray-300 focus:border-blue-400 focus:ring focus:ring-blue-100 bg-gray-50 focus:bg-white transition">
                    <p class="text-xs text-gray-400 mt-1">Sama dengan School ID sekolah yang bersangkutan.</p>
                </div>
                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" onclick="tutupModalGuru()" class="px-6 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg transition">Simpan Guru</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('kehadiranChart');
        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Jumlah Hadir',
                    data: chartData.data,
                    backgroundColor: 'rgba(134, 239, 172, 0.6)',
                    borderColor: '#15803d',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${ctx.raw} siswa hadir`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Modal Guru
        function bukaModalGuru() {
            const modal = document.getElementById('guruModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.children[0].classList.remove('scale-95');
                modal.children[0].classList.add('scale-100');
            }, 10);
        }
        function tutupModalGuru() {
            const modal = document.getElementById('guruModal');
            modal.children[0].classList.remove('scale-100');
            modal.children[0].classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 200);
        }
        // Close modal on backdrop click
        document.getElementById('guruModal').addEventListener('click', function(e) {
            if (e.target === this) tutupModalGuru();
        });

        // Modal Jadwal
        const storeJadwalUrl = '{{ route("admin.jadwal.store") }}';

         function bukaModalJadwal() {
            document.getElementById('jadwalModalTitle').textContent = 'Tambah Jadwal Baru';
            document.getElementById('jadwalForm').action = storeJadwalUrl;
            document.getElementById('jadwalMethodField').innerHTML = '';
            document.getElementById('jf_school_id').value = 1;
            document.getElementById('jf_hari').value = '';
            document.getElementById('jf_nama_program').value = '';
            document.getElementById('jf_program_studi').value = '';
            document.getElementById('jf_jam_mulai').value = '';
            document.getElementById('jf_jam_selesai').value = '';
            document.getElementById('jf_instruktur').value = '';
            const modal = document.getElementById('jadwalModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => modal.children[0].classList.replace('scale-95','scale-100'), 10);
        }

        function editJadwal(jadwal) {
            document.getElementById('jadwalModalTitle').textContent = 'Edit Jadwal';
            document.getElementById('jadwalForm').action = '/admin/jadwal/' + jadwal.id;
            document.getElementById('jadwalMethodField').innerHTML = '@csrf <input type="hidden" name="_method" value="PUT">';
            document.getElementById('jf_school_id').value = jadwal.school_id;
            document.getElementById('jf_hari').value = jadwal.hari;
            document.getElementById('jf_nama_program').value = jadwal.nama_program;
            document.getElementById('jf_program_studi').value = jadwal.program_studi || '';
            document.getElementById('jf_jam_mulai').value = jadwal.jam_mulai;
            document.getElementById('jf_jam_selesai').value = jadwal.jam_selesai;
            document.getElementById('jf_instruktur').value = jadwal.instruktur;
            const modal = document.getElementById('jadwalModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => modal.children[0].classList.replace('scale-95','scale-100'), 10);
        }

        function tutupModalJadwal() {
            const modal = document.getElementById('jadwalModal');
            modal.children[0].classList.replace('scale-100','scale-95');
            setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 200);
        }

        document.getElementById('jadwalModal').addEventListener('click', function(e) {
            if (e.target === this) tutupModalJadwal();
        });
    </script>
    @endpush
</x-app-layout>


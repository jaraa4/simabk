<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('guru.dashboard') }}" class="w-10 h-10 bg-white/80 backdrop-blur border border-gray-200 rounded-2xl flex items-center justify-center text-gray-500 hover:text-indigo-600 hover:border-indigo-300 transition-all shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">Manajemen Tugas</h2>
            </div>
            <button onclick="bukaModalBuatTugas()" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-2.5 px-5 rounded-2xl hover:opacity-90 transition shadow-lg flex items-center gap-2">
                <i class="fas fa-plus"></i> Buat Tugas Baru
            </button>
        </div>
    </x-slot>

    <!-- BG -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-indigo-300/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[40%] -right-[5%] w-80 h-80 rounded-full bg-purple-300/30 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
    </div>

    <div class="py-10 min-h-screen relative z-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white text-center">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Total Tugas</p>
                    <p class="text-4xl font-black text-indigo-600">{{ $tugas->count() }}</p>
                </div>
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white text-center">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Total Submission</p>
                    <p class="text-4xl font-black text-purple-600">{{ $tugas->sum(fn($t) => $t->submissions->count()) }}</p>
                </div>
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white text-center col-span-2 sm:col-span-1">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Belum Dikoreksi</p>
                    <p class="text-4xl font-black text-orange-500">{{ $tugas->sum(fn($t) => $t->submissions->where('status','submitted')->count()) }}</p>
                </div>
            </div>

            <!-- Tugas list -->
            @forelse($tugas as $t)
                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-6 sm:p-8 shadow-xl border border-white hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
                    <!-- Decoration -->
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700 pointer-events-none"></div>

                    <div class="flex flex-col sm:flex-row justify-between gap-4 relative z-10">
                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="bg-indigo-100 text-indigo-700 border border-indigo-200 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-xl">
                                    {{ $t->jadwalBelajar->nama_program ?? '-' }}
                                </span>
                                @if($t->isDeadlinePassed())
                                    <span class="bg-red-100 text-red-600 border border-red-200 text-[10px] font-black uppercase px-3 py-1 rounded-xl flex items-center gap-1">
                                        <i class="fas fa-lock"></i> Deadline Lewat
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-700 border border-green-200 text-[10px] font-black uppercase px-3 py-1 rounded-xl flex items-center gap-1">
                                        <i class="fas fa-clock"></i> Aktif
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-xl font-black text-gray-900 mb-1 truncate">{{ $t->judul }}</h3>
                            @if($t->deskripsi)
                                <p class="text-gray-500 text-sm font-medium line-clamp-2 mb-3">{{ $t->deskripsi }}</p>
                            @endif
                            <div class="flex flex-wrap gap-4 text-sm text-gray-500 font-semibold">
                                <span class="flex items-center gap-1.5"><i class="fas fa-calendar-alt text-indigo-400"></i> Deadline: <strong class="text-gray-700">{{ $t->deadline->format('d M Y') }}</strong></span>
                                <span class="flex items-center gap-1.5"><i class="fas fa-file-upload text-purple-400"></i> {{ $t->submissions->count() }} Submission</span>
                                @if($t->submissions->where('status','submitted')->count() > 0)
                                    <span class="flex items-center gap-1.5 text-orange-500"><i class="fas fa-exclamation-circle"></i> {{ $t->submissions->where('status','submitted')->count() }} belum dikoreksi</span>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 shrink-0 flex-wrap">
                            <a href="{{ route('guru.tugas.submissions', $t->id) }}"
                               class="flex items-center gap-2 bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 px-4 py-2.5 rounded-2xl font-bold text-sm transition-all duration-200">
                                <i class="fas fa-folder-open"></i> Lihat Tugas Masuk
                                @if($t->submissions->where('status','submitted')->count() > 0)
                                    <span class="bg-orange-500 text-white text-[10px] font-black rounded-full w-5 h-5 flex items-center justify-center">{{ $t->submissions->where('status','submitted')->count() }}</span>
                                @endif
                            </a>
                            <form action="{{ route('guru.tugas.delete', $t->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini beserta semua file submission?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="flex items-center gap-2 bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white hover:border-red-600 px-4 py-2.5 rounded-2xl font-bold text-sm transition-all duration-200">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-16 text-center shadow-xl border border-white">
                    <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-file-alt text-5xl text-indigo-200"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-700 mb-2">Belum Ada Tugas</h3>
                    <p class="text-gray-400 font-medium mb-6">Buat tugas pertama untuk siswa Anda.</p>
                    <button onclick="bukaModalBuatTugas()" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 px-8 rounded-2xl hover:opacity-90 transition shadow-lg">
                        <i class="fas fa-plus mr-2"></i> Buat Tugas
                    </button>
                </div>
            @endforelse

        </div>
    </div>

    <!-- Modal Buat Tugas -->
    <div id="modalBuatTugas" class="fixed inset-0 bg-gray-900/80 hidden items-center justify-center z-50 backdrop-blur-xl">
        <div id="modalBuatTugasContent" class="bg-white rounded-[2.5rem] p-8 max-w-lg w-full mx-4 shadow-2xl transform transition-all scale-95 opacity-0 relative overflow-hidden max-h-[90vh] overflow-y-auto">
            <div class="absolute -top-10 -right-10 w-36 h-36 bg-indigo-400/15 rounded-full blur-2xl pointer-events-none"></div>

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-gray-900">📋 Buat Tugas Baru</h3>
                <button onclick="tutupModalBuatTugas()" class="w-10 h-10 bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded-full flex items-center justify-center text-gray-500 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('guru.tugas.store') }}" method="POST" class="space-y-5 relative z-10">
                @csrf
                <div>
                    <label class="block text-sm font-black text-gray-700 mb-2 uppercase tracking-wider">Mata Pelajaran / Jadwal</label>
                    <select name="jadwal_belajar_id" required class="w-full rounded-2xl border-2 border-gray-200 focus:border-indigo-500 focus:ring focus:ring-indigo-100 bg-gray-50 text-sm py-3 px-4 font-semibold">
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach($jadwals as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_program }} ({{ $j->hari }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-black text-gray-700 mb-2 uppercase tracking-wider">Judul Tugas</label>
                    <input type="text" name="judul" required placeholder="Contoh: Rangkuman Bab 3 – Sistem Bilangan" class="w-full rounded-2xl border-2 border-gray-200 focus:border-indigo-500 focus:ring focus:ring-indigo-100 bg-gray-50 text-sm py-3 px-4 font-semibold">
                </div>
                <div>
                    <label class="block text-sm font-black text-gray-700 mb-2 uppercase tracking-wider">Deskripsi / Petunjuk <span class="font-normal text-gray-400 normal-case">(opsional)</span></label>
                    <textarea name="deskripsi" rows="4" placeholder="Tuliskan petunjuk pengerjaan tugas..." class="w-full rounded-2xl border-2 border-gray-200 focus:border-indigo-500 focus:ring focus:ring-indigo-100 bg-gray-50 text-sm py-3 px-4 font-medium resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-black text-gray-700 mb-2 uppercase tracking-wider">Deadline Pengumpulan</label>
                    <input type="date" name="deadline" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full rounded-2xl border-2 border-gray-200 focus:border-indigo-500 focus:ring focus:ring-indigo-100 bg-gray-50 text-sm py-3 px-4 font-semibold">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-black py-4 rounded-2xl shadow-xl transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-2 text-base">
                    <i class="fas fa-paper-plane"></i> Simpan & Publikasikan Tugas
                </button>
            </form>
        </div>
    </div>

    <style>
        @keyframes blob { 0%{transform:translate(0px,0px) scale(1)} 33%{transform:translate(30px,-50px) scale(1.1)} 66%{transform:translate(-20px,20px) scale(0.9)} 100%{transform:translate(0px,0px) scale(1)} }
        .animate-blob { animation: blob 10s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .line-clamp-2 { display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden; }
    </style>

    @push('scripts')
    <script>
        function bukaModalBuatTugas() {
            document.body.style.overflow = 'hidden';
            const m = document.getElementById('modalBuatTugas');
            const c = document.getElementById('modalBuatTugasContent');
            m.classList.remove('hidden'); m.classList.add('flex');
            setTimeout(() => { c.classList.remove('scale-95','opacity-0'); c.classList.add('scale-100','opacity-100'); }, 10);
        }
        function tutupModalBuatTugas() {
            document.body.style.overflow = 'auto';
            const m = document.getElementById('modalBuatTugas');
            const c = document.getElementById('modalBuatTugasContent');
            c.classList.remove('scale-100','opacity-100'); c.classList.add('scale-95','opacity-0');
            setTimeout(() => { m.classList.add('hidden'); m.classList.remove('flex'); }, 300);
        }
    </script>
    @endpush
</x-app-layout>

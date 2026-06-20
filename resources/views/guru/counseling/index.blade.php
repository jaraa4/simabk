<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Konseling') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-blue-50 to-sky-50 relative overflow-hidden py-8">

        {{-- Animated Background Blobs --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-400/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-400/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/3 right-1/4 w-72 h-72 bg-sky-300/15 rounded-full blur-3xl animate-pulse" style="animation-delay: 1.5s;"></div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-2xl px-5 py-4 shadow-sm">
                    <i class="fa-solid fa-circle-check text-green-500 text-lg"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-5 py-4 shadow-sm">
                    <i class="fa-solid fa-circle-xmark text-red-500 text-lg"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            {{-- Hero Card --}}
            <div class="relative bg-gradient-to-br from-indigo-600 to-blue-600 rounded-[2rem] shadow-2xl p-8 mb-8 overflow-hidden">
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-blue-400/20 rounded-full translate-y-1/3 -translate-x-1/3 blur-xl"></div>
                <div class="absolute top-4 right-8 opacity-20">
                    <i class="fa-solid fa-clipboard-list text-white text-8xl"></i>
                </div>

                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-3">
                            <i class="fa-solid fa-user-doctor text-white text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white">Konseling & Pengajuan Masuk</h1>
                            <p class="text-indigo-200 text-sm mt-0.5">Kelola sesi konseling siswa dengan mudah</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stats Row --}}
            @php
                $totalPending   = $sessions->where('status', 'pending')->count();
                $totalApproved  = $sessions->where('status', 'approved')->count();
                $totalCompleted = $sessions->where('status', 'completed')->count();
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                {{-- Pending --}}
                <div class="bg-white/80 backdrop-blur-xl rounded-[1.5rem] shadow-lg border border-white/60 p-5 flex items-center gap-4 hover:shadow-xl transition-all">
                    <div class="w-14 h-14 bg-yellow-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-hourglass-half text-yellow-500 text-2xl"></i>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-gray-800">{{ $totalPending }}</div>
                        <div class="text-sm text-gray-500 font-medium">Menunggu</div>
                    </div>
                </div>
                {{-- Approved --}}
                <div class="bg-white/80 backdrop-blur-xl rounded-[1.5rem] shadow-lg border border-white/60 p-5 flex items-center gap-4 hover:shadow-xl transition-all">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-circle-check text-green-500 text-2xl"></i>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-gray-800">{{ $totalApproved }}</div>
                        <div class="text-sm text-gray-500 font-medium">Disetujui / Aktif</div>
                    </div>
                </div>
                {{-- Completed --}}
                <div class="bg-white/80 backdrop-blur-xl rounded-[1.5rem] shadow-lg border border-white/60 p-5 flex items-center gap-4 hover:shadow-xl transition-all">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-flag-checkered text-indigo-500 text-2xl"></i>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-gray-800">{{ $totalCompleted }}</div>
                        <div class="text-sm text-gray-500 font-medium">Selesai</div>
                    </div>
                </div>
            </div>            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Left Column: Sessions List --}}
                <div class="lg:col-span-2 space-y-4">
                    {{-- Sessions List Header --}}
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-indigo-500"></i>
                            💬 Semua Pengajuan Konseling
                        </h2>
                        <span class="bg-indigo-100 text-indigo-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $sessions->count() }} Sesi 📅
                        </span>
                    </div>

                    {{-- Sessions --}}
                    @if($sessions->isEmpty())
                        <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] shadow-xl border border-white/60 p-12 text-center">
                            <div class="inline-flex items-center justify-center w-24 h-24 bg-indigo-100 rounded-full mb-5">
                                <i class="fa-solid fa-inbox text-indigo-400 text-4xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Pengajuan 📭</h3>
                            <p class="text-gray-500 max-w-sm mx-auto">Saat ini belum ada siswa yang mengajukan sesi konseling kepadamu.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($sessions as $session)
                                <div class="bg-white/80 backdrop-blur-xl rounded-[2rem] shadow-xl border border-white/60 p-6 hover:shadow-2xl transition-all duration-300 hover:-translate-y-0.5">
                                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">

                                        {{-- Left: Info --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                                <h3 class="text-lg font-bold text-gray-800">{{ $session->subject }}</h3>

                                                {{-- Status Badge --}}
                                                @php
                                                    $statusConfig = [
                                                        'pending'   => ['bg-yellow-100 text-yellow-700 border-yellow-200', 'fa-clock', 'Menunggu ⏳'],
                                                        'approved'  => ['bg-green-100 text-green-700 border-green-200', 'fa-circle-check', 'Disetujui ✅'],
                                                        'completed' => ['bg-gray-100 text-gray-600 border-gray-200', 'fa-flag-checkered', 'Selesai 🏁'],
                                                        'rejected'  => ['bg-red-100 text-red-700 border-red-200', 'fa-circle-xmark', 'Ditolak ❌'],
                                                    ];
                                                    $sc = $statusConfig[$session->status] ?? ['bg-gray-100 text-gray-600 border-gray-200', 'fa-question', $session->status];
                                                @endphp
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $sc[0] }}">
                                                    <i class="fa-solid {{ $sc[1] }}"></i>
                                                    {{ $sc[2] }}
                                                </span>

                                                @if($session->is_anonymous)
                                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700 border border-indigo-200">
                                                        🎭 Anonim
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                                {{-- Siswa / Anonim --}}
                                                <span class="flex items-center gap-1.5">
                                                    <i class="fa-solid fa-user-graduate text-indigo-400"></i>
                                                    @if($session->is_anonymous)
                                                        <span class="font-medium text-indigo-600">🎭 Siswa Anonim</span>
                                                    @else
                                                        {{ $session->siswa->name ?? 'Siswa' }} 👤
                                                    @endif
                                                </span>

                                                @if($session->scheduled_at)
                                                    <span class="flex items-center gap-1.5">
                                                        <i class="fa-solid fa-calendar-alt text-blue-400"></i>
                                                        {{ \Carbon\Carbon::parse($session->scheduled_at)->translatedFormat('d M Y, H:i') }} WIB 📅
                                                    </span>
                                                @endif

                                                <span class="flex items-center gap-1.5">
                                                    <i class="fa-solid fa-clock text-gray-400"></i>
                                                    {{ $session->created_at->diffForHumans() }} ⏱️
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Right: Actions --}}
                                        <div class="flex-shrink-0 flex flex-wrap items-center gap-2">

                                            @if($session->status === 'pending')
                                                {{-- Terima --}}
                                                <form action="{{ route('guru.counseling.status', $session->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit"
                                                        class="flex items-center gap-1.5 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-semibold px-4 py-2.5 rounded-xl transition-all duration-200 hover:scale-105 shadow-sm text-sm">
                                                        <i class="fa-solid fa-check"></i>
                                                        Terima 👍
                                                    </button>
                                                </form>
                                                {{-- Tolak --}}
                                                <form action="{{ route('guru.counseling.status', $session->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit"
                                                        onclick="return confirm('Yakin ingin menolak pengajuan konseling ini?')"
                                                        class="flex items-center gap-1.5 bg-gradient-to-r from-red-500 to-rose-500 hover:from-red-600 hover:to-rose-600 text-white font-semibold px-4 py-2.5 rounded-xl transition-all duration-200 hover:scale-105 shadow-sm text-sm">
                                                        <i class="fa-solid fa-xmark"></i>
                                                        Tolak 👎
                                                    </button>
                                                </form>

                                            @elseif($session->status === 'approved')
                                                {{-- Masuk Ruang Chat --}}
                                                <a href="{{ route('guru.counseling.show', $session->id) }}"
                                                    class="flex items-center gap-1.5 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-all duration-200 hover:scale-105 shadow-md text-sm">
                                                    <i class="fa-solid fa-message"></i>
                                                    Masuk Chat 💬
                                                </a>
                                                {{-- Selesaikan --}}
                                                <form action="{{ route('guru.counseling.status', $session->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit"
                                                        onclick="return confirm('Tandai sesi konseling ini sebagai selesai?')"
                                                        class="flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2.5 rounded-xl transition-all duration-200 text-sm border border-gray-200">
                                                        <i class="fa-solid fa-flag-checkered"></i>
                                                        Selesai 🏁
                                                    </button>
                                                </form>

                                            @elseif($session->status === 'completed')
                                                <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 text-gray-500 px-4 py-2.5 rounded-xl text-sm font-medium">
                                                    <i class="fa-solid fa-flag-checkered"></i>
                                                    Sesi Selesai 🏁
                                                </div>

                                            @elseif($session->status === 'rejected')
                                                <div class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 px-4 py-2.5 rounded-xl text-sm font-medium">
                                                    <i class="fa-solid fa-ban"></i>
                                                    Ditolak ❌
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Right Column: Counseling Team & Management --}}
                <div class="lg:col-span-1 space-y-4">
                    <div class="rounded-2xl bg-white/80 backdrop-blur-xl border border-white/60 shadow-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                🩺 Tim BK & Psikolog
                            </h3>
                            <span class="bg-indigo-100 text-indigo-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                                {{ $gurus->count() }} Konselor 🧑‍⚕️
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mb-5 leading-relaxed">
                            Daftar konselor akademik aktif yang terdaftar dalam sistem bimbingan konseling SIMABK.
                        </p>

                        <button onclick="document.getElementById('modalTambahGuru').classList.remove('hidden')"
                            class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold text-xs shadow-md transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2 mb-5">
                            <i class="fa-solid fa-user-plus"></i>
                            Tambah Konselor BK / Psikolog 🩺
                        </button>

                        <div class="space-y-3 max-h-[45vh] overflow-y-auto pr-1">
                            @foreach($gurus as $g)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-gray-100/70 border border-gray-100 transition-colors">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white text-xs font-black shadow-sm flex-shrink-0">
                                        {{ strtoupper(substr($g->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-sm font-bold text-gray-800 truncate">{{ $g->name }}</h4>
                                        <p class="text-[11px] text-gray-400 truncate">{{ $g->email }}</p>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-600 border border-indigo-100">
                                        Konselor 🩺
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ========== MODAL: Tambah Guru BK / Psikolog Baru ========== --}}
    <div id="modalTambahGuru" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="document.getElementById('modalTambahGuru').classList.add('hidden')"></div>

        {{-- Modal Panel --}}
        <div class="relative bg-white/95 backdrop-blur-xl rounded-[2rem] shadow-2xl w-full max-w-md border border-white/60 overflow-hidden animate-fade-in">
            {{-- Modal Header --}}
            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-7 py-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 rounded-xl p-2 text-white">
                            <i class="fa-solid fa-user-doctor text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Tambah Konselor Baru</h3>
                            <p class="text-indigo-200 text-xs">Daftarkan Guru BK atau Psikolog Kampus 🩺✨</p>
                        </div>
                    </div>
                    <button onclick="document.getElementById('modalTambahGuru').classList.add('hidden')"
                        class="text-white/70 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- Modal Body --}}
            <form action="{{ route('guru.counseling.store-guru') }}" method="POST" class="px-7 py-6 space-y-5">
                @csrf

                {{-- Nama Lengkap --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-user text-indigo-500 mr-1"></i>
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required
                        placeholder="Contoh: Ibu Rina, S.Psi., M.Psi."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition-all placeholder-gray-400">
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-envelope text-indigo-500 mr-1"></i>
                        Alamat Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" required
                        placeholder="Contoh: rina@simabk.com"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition-all placeholder-gray-400">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-lock text-indigo-500 mr-1"></i>
                        Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" required minlength="6"
                        placeholder="Minimal 6 karakter"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition-all placeholder-gray-400">
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-3 pt-1">
                    <button type="button" onclick="document.getElementById('modalTambahGuru').classList.add('hidden')"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-3 rounded-xl transition-all duration-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-800 text-white font-semibold px-5 py-3 rounded-xl transition-all duration-300 hover:scale-[1.02] shadow-lg shadow-indigo-200">
                        <i class="fa-solid fa-paper-plane"></i>
                        Daftarkan 🩺
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('modalTambahGuru').classList.add('hidden');
            }
        });
    </script>
</x-app-layout>

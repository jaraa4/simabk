<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🩺 {{ __('E-Counseling & Pojok Curhat') }}
        </h2>
    </x-slot>

    {{-- Green Pastel Background --}}
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 relative overflow-hidden py-8">

        {{-- Subtle background blobs --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-emerald-300/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-teal-300/20 rounded-full blur-3xl animate-pulse" style="animation-delay:1s"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-green-200/15 rounded-full blur-3xl animate-pulse" style="animation-delay:2s"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 bg-green-100 border border-green-300 text-green-800 rounded-2xl px-5 py-4 shadow-sm">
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

            {{-- ===== HERO CARD (Green Pastel) ===== --}}
            <div class="relative bg-gradient-to-br from-emerald-500 via-green-500 to-teal-500 rounded-[2rem] shadow-2xl shadow-emerald-200 p-8 mb-8 overflow-hidden">
                {{-- Decorative shapes --}}
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-teal-400/20 rounded-full translate-y-1/3 -translate-x-1/3 blur-xl"></div>
                <div class="absolute top-4 right-8 opacity-10 select-none">
                    <i class="fa-solid fa-heart-pulse text-white" style="font-size:7rem"></i>
                </div>

                <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-1.5 mb-4">
                            <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                            <span class="text-white text-xs font-bold uppercase tracking-wider">Ruang Curhat Aman</span>
                        </div>
                        <h1 class="text-3xl font-black text-white mb-2 drop-shadow-sm">🩺 E-Counseling & Pojok Curhat</h1>
                        <p class="text-emerald-100 text-sm leading-relaxed max-w-md">
                            Tempat yang aman dan nyaman untuk berbagi cerita, mendapatkan bimbingan, dan solusi terbaik dari Guru BK. 💚
                        </p>
                    </div>
                    <button onclick="document.getElementById('modalKonseling').classList.remove('hidden')"
                        class="flex-shrink-0 flex items-center gap-2 bg-white text-emerald-700 hover:bg-emerald-50 font-bold px-6 py-3.5 rounded-2xl transition-all duration-300 hover:scale-105 hover:shadow-xl shadow-lg text-sm">
                        <i class="fa-solid fa-plus"></i>
                        Ajukan Konseling Baru 📝
                    </button>
                </div>
            </div>

            {{-- ===== STATS ROW ===== --}}
            @php
                $totalSesi   = $sessions->count();
                $menunggu    = $sessions->where('status','pending')->count();
                $aktif       = $sessions->where('status','approved')->count();
                $selesai     = $sessions->where('status','completed')->count();
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-green-100 text-center">
                    <p class="text-3xl font-black text-gray-800">{{ $totalSesi }}</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">📋 Total Sesi</p>
                </div>
                <div class="bg-amber-50 rounded-2xl p-4 shadow-sm border border-amber-200 text-center">
                    <p class="text-3xl font-black text-amber-600">{{ $menunggu }}</p>
                    <p class="text-xs text-amber-600 font-semibold mt-1">⏳ Menunggu</p>
                </div>
                <div class="bg-emerald-50 rounded-2xl p-4 shadow-sm border border-emerald-200 text-center">
                    <p class="text-3xl font-black text-emerald-600">{{ $aktif }}</p>
                    <p class="text-xs text-emerald-600 font-semibold mt-1">✅ Aktif</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-4 shadow-sm border border-gray-200 text-center">
                    <p class="text-3xl font-black text-gray-500">{{ $selesai }}</p>
                    <p class="text-xs text-gray-500 font-semibold mt-1">🏁 Selesai</p>
                </div>
            </div>

            {{-- ===== SESSION LIST HEADER ===== --}}
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-list-ul text-emerald-600 text-sm"></i>
                    </span>
                    Riwayat Sesi Konselingku
                </h2>
                <span class="bg-emerald-100 text-emerald-700 text-sm font-bold px-4 py-1.5 rounded-full border border-emerald-200">
                    {{ $sessions->count() }} Sesi
                </span>
            </div>

            {{-- ===== SESSIONS ===== --}}
            @if($sessions->isEmpty())
                <div class="bg-white rounded-[2rem] shadow-lg border border-green-100 p-14 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-100 rounded-full mb-5 text-4xl">💬</div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Sesi Konseling</h3>
                    <p class="text-gray-400 mb-7 max-w-sm mx-auto text-sm">Yuk mulai cerita! Klik tombol di bawah untuk memulai sesi konseling pertamamu bersama Guru BK.</p>
                    <button onclick="document.getElementById('modalKonseling').classList.remove('hidden')"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white font-bold px-7 py-3.5 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg shadow-emerald-200">
                        <i class="fa-solid fa-plus"></i>
                        Ajukan Konseling Baru
                    </button>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($sessions as $session)
                        <div class="bg-white rounded-[2rem] shadow-md border border-green-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    {{-- Subject + Badges --}}
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        <h3 class="text-base font-bold text-gray-800">{{ $session->subject }}</h3>

                                        @php
                                            $statusConfig = [
                                                'pending'   => ['bg-amber-100 text-amber-700 border-amber-200',  'fa-clock',          'Menunggu ⏳'],
                                                'approved'  => ['bg-emerald-100 text-emerald-700 border-emerald-200','fa-circle-check','Disetujui ✅'],
                                                'completed' => ['bg-gray-100 text-gray-500 border-gray-200',     'fa-flag-checkered', 'Selesai 🏁'],
                                                'rejected'  => ['bg-red-100 text-red-600 border-red-200',        'fa-circle-xmark',   'Ditolak ❌'],
                                            ];
                                            $sc = $statusConfig[$session->status] ?? ['bg-gray-100 text-gray-500 border-gray-200','fa-question',$session->status];
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $sc[0] }}">
                                            <i class="fa-solid {{ $sc[1] }}"></i> {{ $sc[2] }}
                                        </span>

                                        @if($session->is_anonymous)
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                                🎭 Anonim
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Meta info --}}
                                    <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-chalkboard-user text-emerald-400"></i>
                                            {{ $session->guru->name ?? 'Guru BK' }}
                                        </span>
                                        @if($session->scheduled_at)
                                            <span class="flex items-center gap-1.5">
                                                <i class="fa-solid fa-calendar-alt text-teal-400"></i>
                                                {{ \Carbon\Carbon::parse($session->scheduled_at)->translatedFormat('d M Y, H:i') }} WIB
                                            </span>
                                        @endif
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-clock text-gray-400"></i>
                                            {{ $session->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Action button --}}
                                <div class="flex-shrink-0">
                                    @if($session->status === 'approved')
                                        <a href="{{ route('siswa.counseling.show', $session->id) }}"
                                            class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white font-bold px-5 py-2.5 rounded-2xl transition-all duration-300 hover:scale-105 shadow-md shadow-emerald-200 text-sm">
                                            <i class="fa-solid fa-message"></i> Buka Ruang Chat 💬
                                        </a>
                                    @elseif($session->status === 'pending')
                                        <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-700 px-4 py-2.5 rounded-2xl text-sm font-medium">
                                            <i class="fa-solid fa-hourglass-half animate-pulse"></i>
                                            Menunggu konfirmasi guru
                                        </div>
                                    @elseif($session->status === 'completed')
                                        <div class="inline-flex items-center gap-2 bg-gray-50 border border-gray-200 text-gray-500 px-4 py-2.5 rounded-2xl text-sm font-medium">
                                            <i class="fa-solid fa-flag-checkered"></i> Sesi Selesai
                                        </div>
                                    @elseif($session->status === 'rejected')
                                        <div class="inline-flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 px-4 py-2.5 rounded-2xl text-sm font-medium">
                                            <i class="fa-solid fa-ban"></i> Ditolak
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

    {{-- ===== MODAL: Ajukan Konseling Baru ===== --}}
    <div id="modalKonseling" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" onclick="document.getElementById('modalKonseling').classList.add('hidden')"></div>

        <div class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-lg border border-green-100 overflow-hidden">

            {{-- Modal Header - Green Pastel --}}
            <div class="bg-gradient-to-r from-emerald-500 to-green-500 px-7 py-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 rounded-xl p-2.5">
                            <i class="fa-solid fa-heart-pulse text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-white">Ajukan Konseling Baru</h3>
                            <p class="text-emerald-100 text-xs mt-0.5">Ceritakan apa yang ingin kamu diskusikan 💬</p>
                        </div>
                    </div>
                    <button onclick="document.getElementById('modalKonseling').classList.add('hidden')"
                        class="text-white/70 hover:text-white transition-colors p-2 rounded-xl hover:bg-white/15">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
            </div>

            {{-- Modal Body --}}
            <form action="{{ route('siswa.counseling.store') }}" method="POST" class="px-7 py-6 space-y-5">
                @csrf

                {{-- Pilih Guru BK --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        👨‍⚕️ Pilih Guru BK <span class="text-red-400">*</span>
                    </label>
                    <div class="relative">
                        <select name="guru_id" required
                            class="w-full border-2 border-green-200 rounded-xl px-4 py-3 text-gray-700 bg-green-50/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 appearance-none pr-10 transition-all font-medium">
                            <option value="" disabled selected>-- Pilih Guru BK / Konselor --</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-emerald-500 pointer-events-none text-sm"></i>
                    </div>
                </div>

                {{-- Topik / Masalah --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        📝 Topik / Masalah <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="subject" required
                        placeholder="Contoh: Masalah belajar, pertemanan, karier..."
                        class="w-full border-2 border-green-200 rounded-xl px-4 py-3 text-gray-700 bg-green-50/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition-all placeholder-gray-400 font-medium">
                </div>

                {{-- Jadwal Waktu --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        📅 Jadwal Waktu <span class="text-gray-400 font-normal text-xs">(opsional)</span>
                    </label>
                    <input type="datetime-local" name="scheduled_at"
                        class="w-full border-2 border-green-200 rounded-xl px-4 py-3 text-gray-700 bg-green-50/50 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition-all">
                </div>

                {{-- Kirim Anonim --}}
                <div class="bg-emerald-50 border-2 border-emerald-200 rounded-2xl p-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="is_anonymous" value="1"
                            class="mt-0.5 w-5 h-5 rounded-md border-2 border-emerald-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer flex-shrink-0">
                        <div>
                            <span class="block text-sm font-bold text-emerald-800">🎭 Kirim secara Anonim</span>
                            <span class="block text-xs text-emerald-600 mt-0.5 leading-relaxed">Namamu tidak akan ditampilkan ke Guru BK. Identitas tetap terjaga sepenuhnya.</span>
                        </div>
                    </label>
                </div>

                {{-- Divider --}}
                <div class="border-t border-gray-100"></div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-3">
                    <button type="button" onclick="document.getElementById('modalKonseling').classList.add('hidden')"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold px-5 py-3 rounded-xl transition-all duration-200 text-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white font-black px-5 py-3 rounded-xl transition-all duration-300 hover:scale-[1.02] shadow-lg shadow-emerald-200 text-sm">
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim Pengajuan 🚀
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('modalKonseling').classList.add('hidden');
            }
        });
    </script>
</x-app-layout>

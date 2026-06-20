<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('guru.dashboard') }}" class="w-10 h-10 bg-white/80 backdrop-blur border border-gray-200 rounded-2xl flex items-center justify-center text-gray-500 hover:text-primary-dark hover:border-primary transition-all shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">Rekap Nilai Kuis</h2>
            </div>
            <a href="{{ route('guru.quiz.export', $quiz->id) }}" class="bg-gradient-to-r from-primary-dark to-green-600 text-white font-bold py-2.5 px-5 rounded-2xl hover:opacity-90 transition shadow-lg flex items-center gap-2">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
        </div>
    </x-slot>

    <!-- BG Blobs -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-50">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-primary/30 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[40%] -right-[5%] w-80 h-80 rounded-full bg-blue-300/30 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
    </div>

    <div class="py-12 min-h-screen relative z-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Quiz Info Hero Card -->
            <div class="relative bg-gradient-to-br from-primary-dark via-green-600 to-emerald-700 rounded-[2rem] p-10 shadow-2xl overflow-hidden text-white">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20"></div>
                <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

                <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="bg-white/20 backdrop-blur text-white border border-white/30 font-extrabold px-4 py-1.5 rounded-full text-[10px] uppercase tracking-widest">
                                <i class="fas fa-chart-bar mr-1"></i> Rekap Nilai
                            </span>
                            <span class="text-white/70 text-sm font-semibold flex items-center gap-1.5">
                                <i class="far fa-calendar"></i> Setiap {{ $quiz->jadwalBelajar->hari }}
                            </span>
                        </div>
                        <h1 class="text-4xl font-black mb-2 drop-shadow-md leading-tight">{{ $quiz->judul }}</h1>
                        <p class="text-xl text-white/80 font-semibold">{{ $quiz->jadwalBelajar->nama_program }}</p>
                        @if($quiz->deskripsi)
                            <p class="text-white/60 mt-2 text-sm font-medium">{{ $quiz->deskripsi }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-4 shrink-0">
                        <div class="bg-white/10 backdrop-blur border border-white/20 rounded-3xl px-8 py-5 text-center shadow-xl">
                            <p class="text-white/60 text-[10px] uppercase tracking-widest font-black mb-1">Total Soal</p>
                            <p class="text-4xl font-black">{{ $quiz->questions->count() }}</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur border border-white/20 rounded-3xl px-8 py-5 text-center shadow-xl">
                            <p class="text-white/60 text-[10px] uppercase tracking-widest font-black mb-1">Durasi</p>
                            <p class="text-4xl font-black">{{ $quiz->waktu_menit }}<span class="text-xl font-bold text-white/60">m</span></p>
                        </div>
                        <div class="bg-white/10 backdrop-blur border border-white/20 rounded-3xl px-8 py-5 text-center shadow-xl">
                            <p class="text-white/60 text-[10px] uppercase tracking-widest font-black mb-1">Peserta</p>
                            <p class="text-4xl font-black">{{ $quiz->results->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Row (if there are results) -->
            @if($quiz->results->count() > 0)
            @php
                $rataRata = round($quiz->results->avg('nilai'), 1);
                $tertinggi = $quiz->results->max('nilai');
                $terendah = $quiz->results->min('nilai');
                $lulus = $quiz->results->filter(fn($r) => $r->nilai >= 70)->count();
            @endphp
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white text-center group hover:-translate-y-1 transition-transform">
                    <div class="bg-blue-100 w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform shadow-sm border border-blue-200">
                        <i class="fas fa-chart-line text-2xl text-blue-600"></i>
                    </div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Rata-rata</p>
                    <p class="text-4xl font-black {{ $rataRata >= 70 ? 'text-green-600' : 'text-red-500' }}">{{ $rataRata }}</p>
                </div>
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white text-center group hover:-translate-y-1 transition-transform">
                    <div class="bg-green-100 w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform shadow-sm border border-green-200">
                        <i class="fas fa-trophy text-2xl text-green-600"></i>
                    </div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Tertinggi</p>
                    <p class="text-4xl font-black text-green-600">{{ $tertinggi }}</p>
                </div>
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white text-center group hover:-translate-y-1 transition-transform">
                    <div class="bg-red-100 w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform shadow-sm border border-red-200">
                        <i class="fas fa-arrow-down text-2xl text-red-500"></i>
                    </div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Terendah</p>
                    <p class="text-4xl font-black text-red-500">{{ $terendah }}</p>
                </div>
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-white text-center group hover:-translate-y-1 transition-transform">
                    <div class="bg-emerald-100 w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform shadow-sm border border-emerald-200">
                        <i class="fas fa-user-check text-2xl text-emerald-600"></i>
                    </div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Lulus (≥70)</p>
                    <p class="text-4xl font-black text-emerald-600">{{ $lulus }}</p>
                </div>
            </div>
            @endif

            <!-- Results Table -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-orange-500 to-red-500 text-white p-3 rounded-2xl shadow-lg shadow-orange-500/30">
                            <i class="fas fa-list-ol text-xl"></i>
                        </div>
                        <h4 class="text-2xl font-extrabold text-gray-800 tracking-tight">Hasil Pengerjaan Siswa</h4>
                    </div>
                    <span class="bg-gray-100 text-gray-600 text-xs font-black uppercase tracking-widest px-4 py-2 rounded-xl border border-gray-200">
                        {{ $quiz->results->count() }} Siswa
                    </span>
                </div>

                @if($quiz->results->count() > 0)
                    <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/80 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-widest">
                                    <th class="px-6 py-4 font-black">No</th>
                                    <th class="px-6 py-4 font-black">Nama Siswa</th>
                                    <th class="px-6 py-4 font-black">NISN</th>
                                    <th class="px-6 py-4 font-black text-center">Jawaban Benar</th>
                                    <th class="px-6 py-4 font-black text-center">Nilai Akhir</th>
                                    <th class="px-6 py-4 font-black">Waktu Selesai</th>
                                    <th class="px-6 py-4 font-black text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($quiz->results as $idx => $result)
                                <tr class="hover:bg-gray-50/80 transition-colors group">
                                    <td class="px-6 py-5 text-gray-400 font-black text-sm">{{ $idx + 1 }}</td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-primary-dark to-green-500 flex items-center justify-center text-white font-black text-sm shrink-0 shadow-sm">
                                                {{ strtoupper(substr($result->wargaBelajar->nama ?? 'S', 0, 1)) }}
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="font-bold text-gray-800 group-hover:text-primary-dark transition-colors">{{ $result->wargaBelajar->nama ?? 'Siswa Terhapus' }}</span>
                                                @if($result->tab_switch_count > 0)
                                                <span class="text-[10px] font-bold text-red-600 bg-red-100 border border-red-200 px-2 py-0.5 rounded flex items-center gap-1 mt-1 w-fit">
                                                    <i class="fas fa-exclamation-triangle"></i> Pindah Tab {{ $result->tab_switch_count }}x
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 font-mono text-gray-500 text-sm">{{ $result->wargaBelajar->nik_nisn ?? '-' }}</td>
                                    <td class="px-6 py-5 text-center">
                                        <span class="bg-blue-50 text-blue-700 border border-blue-200 font-extrabold px-4 py-1.5 rounded-xl text-sm">
                                            {{ $result->jawaban_benar }} / {{ $result->total_soal }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        @php
                                            $colorClass = match(true) {
                                                $result->nilai >= 80 => 'bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 border border-green-200',
                                                $result->nilai >= 70 => 'bg-gradient-to-r from-yellow-100 to-lime-100 text-yellow-800 border border-yellow-200',
                                                default => 'bg-gradient-to-r from-red-100 to-rose-100 text-red-700 border border-red-200'
                                            };
                                        @endphp
                                        <span class="{{ $colorClass }} font-black text-2xl px-5 py-2 rounded-2xl inline-block min-w-[3.5rem] shadow-sm">
                                            {{ $result->nilai }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-gray-500 text-xs font-semibold">
                                        <span class="bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-xl">{{ $result->created_at->format('d M Y, H:i') }}</span>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        @if($result->answers->where('quizQuestion.jenis_soal', 'esai')->count() > 0)
                                            <a href="{{ route('guru.quiz.grade', $result->id) }}" class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-600 border border-orange-200 hover:bg-orange-500 hover:text-white hover:border-orange-500 px-4 py-2 rounded-xl font-bold text-xs transition-all duration-200">
                                                <i class="fas fa-pen-nib"></i>
                                                @if($result->status == 'pending') Koreksi @else Lihat @endif
                                            </a>
                                        @else
                                            <div class="flex justify-center items-center gap-2">
                                                <span class="text-[10px] font-bold text-gray-400 bg-gray-100 border border-gray-200 px-2 py-1 rounded-lg inline-block">Auto</span>
                                                <a href="{{ route('guru.quiz.grade', $result->id) }}" class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-500 hover:text-white hover:border-blue-500 px-3 py-1.5 rounded-xl font-bold text-xs transition-all duration-200">
                                                    <i class="fas fa-eye"></i> Lihat & Nilai
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-20 bg-gray-50/50 rounded-3xl border border-dashed border-gray-300">
                        <div class="bg-white w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border border-gray-100">
                            <i class="fas fa-file-invoice text-5xl text-gray-200"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-700 mb-2">Belum Ada Peserta</h3>
                        <p class="text-gray-400 font-medium">Nilai akan otomatis muncul setelah siswa mengerjakan kuis ini.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 10s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
    </style>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('guru.quiz.results', $result->quiz_id) }}" class="w-10 h-10 bg-white/80 backdrop-blur border border-gray-200 rounded-2xl flex items-center justify-center text-gray-500 hover:text-primary-dark hover:border-primary transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">Koreksi Jawaban Siswa</h2>
        </div>
    </x-slot>

    <!-- BG Blobs -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -right-[10%] w-96 h-96 rounded-full bg-purple-300/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute bottom-0 -left-[10%] w-80 h-80 rounded-full bg-primary/30 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
    </div>

    <div class="py-12 min-h-screen relative z-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Student Info Hero -->
            <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-[2rem] p-8 shadow-2xl overflow-hidden text-white border border-gray-700">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-10"></div>
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-purple-500/20 rounded-full blur-3xl"></div>

                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div>
                        <span class="bg-white/10 backdrop-blur border border-white/20 text-white font-extrabold px-4 py-1.5 rounded-full text-[10px] uppercase tracking-widest mb-3 inline-block">
                            <i class="fas fa-pen-nib mr-1"></i> Koreksi Esai
                        </span>
                        <h1 class="text-3xl font-black mb-1 drop-shadow-md">{{ $result->wargaBelajar->nama }}</h1>
                        <p class="text-white/70 font-semibold flex items-center gap-2">
                            <i class="fas fa-book text-sm"></i> {{ $result->quiz->judul }}
                        </p>
                        @if($result->tab_switch_count > 0)
                        <div class="mt-3 bg-red-500/20 border border-red-500/50 backdrop-blur-md px-4 py-2 rounded-xl flex items-center gap-2 text-red-200 font-black text-sm shadow-inner w-fit">
                            <i class="fas fa-exclamation-triangle text-red-400"></i>
                            Peringatan: Terdeteksi pindah tab sebanyak {{ $result->tab_switch_count }} kali
                        </div>
                        @endif
                    </div>
                    
                    <div class="flex gap-4 shrink-0">
                        <div class="bg-white/10 backdrop-blur border border-white/20 rounded-3xl px-8 py-5 text-center shadow-xl">
                            <p class="text-white/50 text-[10px] uppercase tracking-widest font-black mb-1">Status</p>
                            @if($result->status == 'pending')
                                <span class="bg-yellow-400/20 text-yellow-300 border border-yellow-400/40 px-3 py-1.5 rounded-xl text-sm font-black block">
                                    <i class="fas fa-hourglass-half mr-1"></i> Menunggu
                                </span>
                            @else
                                <span class="bg-green-400/20 text-green-300 border border-green-400/40 px-3 py-1.5 rounded-xl text-sm font-black block">
                                    <i class="fas fa-check mr-1"></i> Selesai
                                </span>
                            @endif
                        </div>
                        <div class="bg-white/10 backdrop-blur border border-white/20 rounded-3xl px-8 py-5 text-center shadow-xl">
                            <p class="text-white/50 text-[10px] uppercase tracking-widest font-black mb-1">Nilai Saat Ini</p>
                            <p class="text-5xl font-black {{ $result->nilai >= 70 ? 'text-green-400' : 'text-red-400' }}">{{ $result->nilai }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Koreksi -->
            <form action="{{ route('guru.quiz.grade.submit', $result->id) }}" method="POST" class="space-y-6">
                @csrf
                
                @foreach($result->answers as $index => $answer)
                    @php $q = $answer->quizQuestion; @endphp
                    <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white relative overflow-hidden group hover:shadow-2xl transition-all duration-300">
                        <!-- Type badge top right -->
                        <div class="absolute top-6 right-6">
                            @if($q->jenis_soal == 'esai')
                                <span class="bg-purple-100 text-purple-700 border border-purple-200 text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-xl">Esai</span>
                            @else
                                <span class="bg-blue-100 text-blue-700 border border-blue-200 text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-xl">Pilihan Ganda</span>
                            @endif
                        </div>
                        
                        <div class="flex items-start gap-5 mb-6 pr-28">
                            <div class="bg-gradient-to-br from-gray-700 to-gray-900 text-white w-12 h-12 rounded-2xl flex items-center justify-center font-black text-lg shrink-0 shadow-lg">
                                {{ $index + 1 }}
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 leading-relaxed mt-2">{{ $q->pertanyaan }}</h3>
                        </div>

                        <div class="ml-17 space-y-4">
                            <!-- Answer display -->
                            @if($q->jenis_soal == 'ganda')
                                <div class="bg-gray-50/80 rounded-2xl p-5 border border-gray-200">
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Jawaban Siswa</p>
                                    <div class="flex items-center gap-4 flex-wrap">
                                        <div class="flex items-center gap-3 {{ $answer->jawaban_teks == $q->jawaban_benar ? 'text-green-700' : 'text-red-600' }}">
                                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-xl {{ $answer->jawaban_teks == $q->jawaban_benar ? 'bg-green-100 border-2 border-green-400' : 'bg-red-100 border-2 border-red-400' }} shadow-sm">
                                                {{ $answer->jawaban_teks ?: '-' }}
                                            </div>
                                            @if($answer->jawaban_teks == $q->jawaban_benar)
                                                <div class="flex items-center gap-2 text-green-600 font-extrabold">
                                                    <i class="fas fa-check-circle text-2xl"></i>
                                                    <span>Benar!</span>
                                                </div>
                                            @else
                                                <div>
                                                    <div class="flex items-center gap-2 text-red-600 font-extrabold">
                                                        <i class="fas fa-times-circle text-2xl"></i>
                                                        <span>Salah</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500 mt-1 font-semibold">Jawaban benar: <span class="text-green-700 font-black">{{ $q->jawaban_benar }}</span></p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="bg-gray-50/80 rounded-2xl p-5 border border-gray-200">
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Jawaban Esai Siswa</p>
                                    <p class="text-gray-800 whitespace-pre-wrap font-medium leading-relaxed bg-white rounded-xl p-4 border border-gray-100 shadow-inner">{{ $answer->jawaban_teks ?: '(Tidak dijawab)' }}</p>
                                </div>

                                <!-- Score input for essays -->
                                <div class="bg-purple-50/80 rounded-2xl p-5 border border-purple-200">
                                    <label class="block text-xs font-black text-purple-700 uppercase tracking-widest mb-3">
                                        <i class="fas fa-pen-nib mr-1"></i> Skor untuk Soal Esai Ini (0–100)
                                    </label>
                                    <input type="number" name="skor[{{ $answer->id }}]" value="{{ $answer->skor ?? 0 }}" min="0" max="100"
                                        class="w-full rounded-2xl border-2 border-purple-300 focus:border-purple-500 focus:ring focus:ring-purple-500/20 bg-white text-center font-black text-2xl text-purple-700 py-4 shadow-inner transition">
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Sticky Submit Bar -->
                <div class="sticky bottom-6 z-20">
                    <div class="bg-gray-900/95 backdrop-blur-xl rounded-[2rem] p-6 shadow-2xl border border-gray-700 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex-1">
                            <label class="block text-sm font-black text-white/80 uppercase tracking-widest mb-2">Override Nilai Akhir (0–100)</label>
                            <p class="text-xs text-white/50 font-medium">Nilai gabungan akhir yang akan terlihat oleh siswa.</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <input type="number" name="nilai_akhir" value="{{ $result->nilai }}" required min="0" max="100"
                                class="w-32 rounded-2xl border-2 border-white/20 bg-white/10 text-white text-center font-black text-3xl py-4 focus:border-primary focus:ring focus:ring-primary/30 transition placeholder-white/30">
                            <button type="submit" class="bg-gradient-to-r from-primary-dark to-green-500 hover:from-green-600 hover:to-primary-dark text-white font-black py-4 px-10 rounded-2xl shadow-2xl shadow-green-600/30 transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-3 text-lg border border-green-600/50">
                                <i class="fas fa-save text-xl"></i> Simpan Penilaian
                            </button>
                        </div>
                    </div>
                </div>
            </form>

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
        .ml-17 { margin-left: 4.25rem; }
    </style>
</x-app-layout>

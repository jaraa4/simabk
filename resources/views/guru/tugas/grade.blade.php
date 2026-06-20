<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('guru.tugas.submissions', $submission->tugas_id) }}" class="w-10 h-10 bg-white/80 backdrop-blur border border-gray-200 rounded-2xl flex items-center justify-center text-gray-500 hover:text-indigo-600 transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">Koreksi Tugas</h2>
        </div>
    </x-slot>

    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -right-[10%] w-96 h-96 rounded-full bg-purple-300/30 mix-blend-multiply filter blur-3xl animate-blob"></div>
    </div>

    <div class="py-10 min-h-screen relative z-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Hero -->
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-10"></div>
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-indigo-500/20 rounded-full blur-3xl"></div>
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div>
                        <span class="bg-white/10 border border-white/20 text-white text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full mb-3 inline-block">
                            <i class="fas fa-pen-nib mr-1"></i> Koreksi Tugas
                        </span>
                        <h1 class="text-3xl font-black mb-1">{{ $submission->wargaBelajar->nama }}</h1>
                        <p class="text-white/70 font-semibold flex items-center gap-2">
                            <i class="fas fa-book text-sm"></i> {{ $submission->tugas->judul }}
                        </p>
                    </div>
                    <div class="flex gap-4 shrink-0">
                        <div class="bg-white/10 border border-white/20 rounded-3xl px-8 py-5 text-center">
                            <p class="text-white/50 text-[10px] uppercase tracking-widest font-black mb-1">Status</p>
                            @if($submission->status === 'graded')
                                <span class="bg-green-400/20 text-green-300 border border-green-400/40 px-3 py-1.5 rounded-xl text-sm font-black block">
                                    <i class="fas fa-check mr-1"></i> Dinilai
                                </span>
                            @else
                                <span class="bg-yellow-400/20 text-yellow-300 border border-yellow-400/40 px-3 py-1.5 rounded-xl text-sm font-black block">
                                    <i class="fas fa-hourglass-half mr-1"></i> Pending
                                </span>
                            @endif
                        </div>
                        @if($submission->status === 'graded')
                        <div class="bg-white/10 border border-white/20 rounded-3xl px-8 py-5 text-center">
                            <p class="text-white/50 text-[10px] uppercase tracking-widest font-black mb-1">Nilai</p>
                            <p class="text-5xl font-black {{ $submission->nilai >= 70 ? 'text-green-400' : 'text-red-400' }}">{{ $submission->nilai }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- File Preview -->
            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl border border-white">
                <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <div class="bg-indigo-100 p-2 rounded-xl"><i class="fas fa-file text-indigo-600 text-lg"></i></div>
                    File yang Dikumpulkan
                </h3>

                <div class="bg-gray-50/80 border-2 border-gray-200 rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <!-- Icon -->
                    <div class="w-16 h-16 rounded-2xl bg-white border border-gray-200 flex items-center justify-center shadow-sm shrink-0">
                        <i class="fas {{ $submission->iconClass() }} text-3xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-black text-gray-800 text-lg truncate">{{ $submission->file_name }}</p>
                        <p class="text-sm text-gray-400 font-semibold mt-0.5">
                            Tipe: <span class="uppercase font-black text-gray-600">{{ $submission->file_type }}</span>
                            &bull; Dikumpulkan {{ $submission->created_at->translatedFormat('d M Y H:i') }}
                        </p>
                        @if($submission->catatan)
                            <div class="mt-3 bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-2">
                                <p class="text-xs font-black text-indigo-600 uppercase tracking-wider mb-0.5">Catatan dari Siswa:</p>
                                <p class="text-sm text-indigo-800 font-medium italic">"{{ $submission->catatan }}"</p>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-3 shrink-0">
                        <a href="{{ route('guru.tugas.download', $submission->id) }}"
                           class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-3 rounded-2xl shadow-lg transition-all hover:-translate-y-0.5 text-sm">
                            <i class="fas fa-download"></i> Unduh File
                        </a>
                        @if($submission->isImage())
                            <button onclick="togglePreview()" class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-3 rounded-2xl transition-all text-sm">
                                <i class="fas fa-eye"></i> Preview
                            </button>
                        @endif
                    </div>
                </div>

                @if($submission->isImage())
                    <div id="imagePreview" class="hidden mt-4">
                        <img src="{{ Storage::url($submission->file_path) }}" alt="Preview" class="max-w-full max-h-[60vh] object-contain rounded-2xl border border-gray-200 shadow-lg mx-auto block">
                    </div>
                @endif
            </div>

            <!-- Grade Form -->
            <form action="{{ route('guru.tugas.grade.submit', $submission->id) }}" method="POST">
                @csrf
                <div class="sticky bottom-6 z-20">
                    <div class="bg-gray-900/95 backdrop-blur-xl rounded-[2rem] p-6 shadow-2xl border border-gray-700">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-black text-white/80 uppercase tracking-widest mb-2">Nilai (0–100)</label>
                                <input type="number" name="nilai" value="{{ $submission->nilai ?? '' }}" required min="0" max="100"
                                       placeholder="0–100"
                                       class="w-full rounded-2xl border-2 border-white/20 bg-white/10 text-white text-center font-black text-3xl py-4 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 transition placeholder-white/30">
                            </div>
                            <div>
                                <label class="block text-sm font-black text-white/80 uppercase tracking-widest mb-2">Feedback / Komentar <span class="font-normal text-white/40 normal-case">(opsional)</span></label>
                                <textarea name="feedback" rows="3" placeholder="Berikan komentar atau saran untuk siswa..."
                                          class="w-full rounded-2xl border-2 border-white/20 bg-white/10 text-white font-medium py-3 px-4 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 transition placeholder-white/30 resize-none text-sm">{{ $submission->feedback }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-black py-4 rounded-2xl shadow-xl transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-3 text-lg">
                            <i class="fas fa-save"></i> Simpan Nilai & Feedback
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <style>
        @keyframes blob { 0%{transform:translate(0,0) scale(1)} 33%{transform:translate(30px,-50px) scale(1.1)} 66%{transform:translate(-20px,20px) scale(0.9)} 100%{transform:translate(0,0) scale(1)} }
        .animate-blob { animation: blob 10s infinite; }
    </style>

    @push('scripts')
    <script>
        function togglePreview() {
            const el = document.getElementById('imagePreview');
            el.classList.toggle('hidden');
        }
    </script>
    @endpush
</x-app-layout>

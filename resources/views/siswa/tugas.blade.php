<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('siswa.dashboard') }}" class="w-10 h-10 bg-white/80 backdrop-blur border border-gray-200 rounded-2xl flex items-center justify-center text-gray-500 hover:text-sky-600 hover:border-sky-300 transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">📋 Daftar Tugas</h2>
        </div>
    </x-slot>

    <!-- BG -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-sky-300/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute bottom-0 -right-[10%] w-80 h-80 rounded-full bg-green-300/30 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
    </div>

    <div class="py-10 min-h-screen relative z-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm animate-pulse-once">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl flex items-center gap-3 shadow-sm">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                    <span class="font-bold">{{ session('error') }}</span>
                </div>
            @endif

            @forelse($tugas as $t)
                @php
                    $mySubmission = $t->submissions->first();
                    $isLate = $t->isDeadlinePassed();
                    $isGraded = $mySubmission && $mySubmission->status === 'graded';
                    $isSubmitted = (bool) $mySubmission;
                @endphp

                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-6 sm:p-8 shadow-xl border border-white hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute -right-8 -top-8 w-36 h-36 bg-sky-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700 pointer-events-none"></div>

                    <div class="relative z-10">
                        <!-- Header -->
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="bg-sky-100 text-sky-700 border border-sky-200 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-xl">
                                {{ $t->jadwalBelajar->nama_program ?? '-' }}
                            </span>
                            @if($isGraded)
                                <span class="bg-green-100 text-green-700 border border-green-200 text-[10px] font-black uppercase px-3 py-1 rounded-xl flex items-center gap-1">
                                    <i class="fas fa-star"></i> Sudah Dinilai
                                </span>
                            @elseif($isSubmitted)
                                <span class="bg-blue-100 text-blue-700 border border-blue-200 text-[10px] font-black uppercase px-3 py-1 rounded-xl flex items-center gap-1">
                                    <i class="fas fa-paper-plane"></i> Sudah Dikumpulkan
                                </span>
                            @elseif($isLate)
                                <span class="bg-red-100 text-red-600 border border-red-200 text-[10px] font-black uppercase px-3 py-1 rounded-xl flex items-center gap-1">
                                    <i class="fas fa-lock"></i> Deadline Lewat
                                </span>
                            @else
                                <span class="bg-orange-100 text-orange-600 border border-orange-200 text-[10px] font-black uppercase px-3 py-1 rounded-xl flex items-center gap-1 animate-pulse">
                                    <i class="fas fa-clock"></i> Belum Dikumpulkan
                                </span>
                            @endif
                        </div>

                        <h3 class="text-xl font-black text-gray-900 mb-1">{{ $t->judul }}</h3>
                        @if($t->deskripsi)
                            <p class="text-gray-500 text-sm font-medium mb-3 leading-relaxed">{{ $t->deskripsi }}</p>
                        @endif

                        <div class="flex flex-wrap gap-4 text-sm text-gray-500 font-semibold mb-4">
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-chalkboard-teacher text-sky-400"></i> {{ $t->guru->name ?? 'Guru' }}
                            </span>
                            <span class="flex items-center gap-1.5 {{ $isLate ? 'text-red-500' : 'text-gray-500' }}">
                                <i class="fas fa-calendar-alt {{ $isLate ? 'text-red-400' : 'text-sky-400' }}"></i>
                                Deadline: <strong>{{ $t->deadline->format('d M Y') }}</strong>
                                @if(!$isLate)
                                    <span class="text-xs text-sky-600 font-black">({{ now()->diffInDays($t->deadline) }} hari lagi)</span>
                                @endif
                            </span>
                        </div>

                        <!-- Nilai jika sudah dinilai -->
                        @if($isGraded)
                            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-5 mb-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center text-white font-black text-2xl shadow-lg">
                                        {{ $mySubmission->nilai }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-black text-green-600 uppercase tracking-wider mb-1">Nilai Anda</p>
                                        <div class="w-full bg-green-200 rounded-full h-2.5 mb-1">
                                            <div class="bg-gradient-to-r from-green-500 to-emerald-500 h-2.5 rounded-full" style="width: {{ $mySubmission->nilai }}%"></div>
                                        </div>
                                        @if($mySubmission->feedback)
                                            <p class="text-sm text-gray-600 font-medium mt-2 italic">"{{ $mySubmission->feedback }}"</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Submission info jika sudah submit -->
                        @if($isSubmitted && !$isGraded)
                            <div class="bg-blue-50/80 border border-blue-200 rounded-2xl px-5 py-3 mb-4 flex items-center gap-3">
                                <i class="fas {{ $mySubmission->iconClass() }} text-2xl"></i>
                                <div>
                                    <p class="text-sm font-black text-blue-700">{{ $mySubmission->file_name }}</p>
                                    <p class="text-xs text-blue-500 font-medium">Dikumpulkan {{ $mySubmission->created_at->translatedFormat('d M Y H:i') }} · Menunggu penilaian guru</p>
                                </div>
                            </div>
                        @endif

                        <!-- Upload form -->
                        @if(!$isLate)
                            <form action="{{ route('siswa.tugas.submit', $t->id) }}" method="POST"
                                  enctype="multipart/form-data"
                                  class="border-t border-gray-100 pt-4 space-y-3"
                                  id="form-tugas-{{ $t->id }}">
                                @csrf
                                <p class="text-xs font-black text-gray-500 uppercase tracking-wider">
                                    {{ $isSubmitted ? '🔄 Ganti / Perbarui File Tugas' : '📎 Kumpulkan Tugas' }}
                                </p>

                                <!-- File drop zone -->
                                <div class="relative group/upload cursor-pointer" onclick="document.getElementById('file-{{ $t->id }}').click()">
                                    <input id="file-{{ $t->id }}" type="file" name="file" accept=".pdf,.zip,.jpg,.jpeg,.png"
                                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                           onchange="onFileChange({{ $t->id }}, this)">
                                    <div id="dropzone-{{ $t->id }}"
                                         class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl p-5 text-center
                                                group-hover/upload:border-sky-500 group-hover/upload:bg-sky-50 transition-colors duration-300">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 group-hover/upload:text-sky-500"></i>
                                        <p id="dropzone-text-{{ $t->id }}" class="text-sm font-bold text-gray-600 group-hover/upload:text-sky-700">
                                            Klik atau seret file ke sini
                                        </p>
                                        <p class="text-xs text-gray-400 mt-0.5">PDF, ZIP, JPG/PNG · Maks. 10MB</p>
                                    </div>
                                </div>

                                <div>
                                    <textarea name="catatan" rows="2" placeholder="Catatan untuk guru (opsional)..."
                                              class="w-full rounded-2xl border-2 border-gray-200 focus:border-sky-500 focus:ring focus:ring-sky-100 bg-gray-50 text-sm py-3 px-4 font-medium resize-none transition">{{ $mySubmission?->catatan }}</textarea>
                                </div>

                                <button type="submit"
                                        class="w-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-blue-700 hover:to-sky-700
                                               text-white font-black py-4 rounded-2xl shadow-xl transition-all duration-300 hover:-translate-y-1
                                               flex items-center justify-center gap-2 text-base">
                                    <i class="fas fa-paper-plane"></i>
                                    {{ $isSubmitted ? 'Perbarui Tugas' : 'Kumpulkan Tugas' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-16 text-center shadow-xl border border-white">
                    <div class="w-24 h-24 bg-sky-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-clipboard-list text-5xl text-sky-200"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-700 mb-2">Belum Ada Tugas</h3>
                    <p class="text-gray-400 font-medium">Tidak ada tugas yang diberikan guru saat ini.</p>
                </div>
            @endforelse

        </div>
    </div>

    <style>
        @keyframes blob { 0%{transform:translate(0,0) scale(1)} 33%{transform:translate(30px,-50px) scale(1.1)} 66%{transform:translate(-20px,20px) scale(0.9)} 100%{transform:translate(0,0) scale(1)} }
        .animate-blob { animation: blob 10s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
    </style>

    @push('scripts')
    <script>
        function onFileChange(tugasId, input) {
            const text = document.getElementById('dropzone-text-' + tugasId);
            const zone = document.getElementById('dropzone-' + tugasId);
            if (input.files && input.files[0]) {
                const f = input.files[0];
                text.textContent = '✅ ' + f.name;
                zone.classList.add('border-sky-500', 'bg-sky-50');
                zone.classList.remove('border-gray-300', 'bg-gray-50');
            }
        }
    </script>
    @endpush
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('guru.tugas.index') }}" class="w-10 h-10 bg-white/80 backdrop-blur border border-gray-200 rounded-2xl flex items-center justify-center text-gray-500 hover:text-indigo-600 hover:border-indigo-300 transition-all shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="font-extrabold text-2xl text-gray-800 leading-tight">Tugas Masuk</h2>
                <p class="text-sm text-gray-400 font-medium">{{ $tugas->judul }}</p>
            </div>
        </div>
    </x-slot>

    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
        <div class="absolute -top-[10%] -right-[10%] w-96 h-96 rounded-full bg-indigo-300/30 mix-blend-multiply filter blur-3xl animate-blob"></div>
    </div>

    <div class="py-10 min-h-screen relative z-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl flex items-center gap-3 shadow-sm">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tugas Info -->
            <div class="bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20"></div>
                <div class="absolute -right-12 -bottom-12 w-56 h-56 bg-white/10 rounded-full blur-3xl"></div>
                <div class="relative z-10 flex flex-col lg:flex-row justify-between gap-6 items-start lg:items-center">
                    <div>
                        <span class="bg-white/20 text-white text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full border border-white/20 mb-3 inline-block">{{ $tugas->jadwalBelajar->nama_program ?? '-' }}</span>
                        <h1 class="text-3xl font-black mb-2">{{ $tugas->judul }}</h1>
                        @if($tugas->deskripsi)
                            <p class="text-white/70 text-sm font-medium max-w-xl">{{ $tugas->deskripsi }}</p>
                        @endif
                        <p class="mt-3 text-white/80 font-semibold text-sm flex items-center gap-2">
                            <i class="fas fa-calendar-alt"></i>
                            Deadline: {{ $tugas->deadline->format('d F Y') }}
                            @if($tugas->isDeadlinePassed())
                                <span class="bg-red-400/30 border border-red-300/50 text-red-200 px-2 py-0.5 rounded-lg text-xs font-bold">Ditutup</span>
                            @else
                                <span class="bg-green-400/30 border border-green-300/50 text-green-200 px-2 py-0.5 rounded-lg text-xs font-bold">Masih Buka</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex gap-4 shrink-0">
                        <div class="bg-white/10 border border-white/20 rounded-3xl px-7 py-4 text-center">
                            <p class="text-white/50 text-[10px] uppercase tracking-widest font-black mb-1">Total</p>
                            <p class="text-4xl font-black">{{ $tugas->submissions->count() }}</p>
                        </div>
                        <div class="bg-white/10 border border-white/20 rounded-3xl px-7 py-4 text-center">
                            <p class="text-white/50 text-[10px] uppercase tracking-widest font-black mb-1">Dinilai</p>
                            <p class="text-4xl font-black text-green-300">{{ $tugas->submissions->where('status','graded')->count() }}</p>
                        </div>
                        <div class="bg-white/10 border border-white/20 rounded-3xl px-7 py-4 text-center">
                            <p class="text-white/50 text-[10px] uppercase tracking-widest font-black mb-1">Pending</p>
                            <p class="text-4xl font-black text-orange-300">{{ $tugas->submissions->where('status','submitted')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submissions List -->
            @forelse($tugas->submissions as $sub)
                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-6 shadow-xl border border-white hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-indigo-400/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700 pointer-events-none"></div>

                    <div class="flex flex-col sm:flex-row justify-between gap-4 relative z-10">
                        <!-- Student info & file -->
                        <div class="flex items-start gap-4 flex-1 min-w-0">
                            <!-- Avatar -->
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-black text-lg shrink-0 shadow-lg overflow-hidden">
                                @if($sub->wargaBelajar->foto_profil)
                                    <img src="{{ asset($sub->wargaBelajar->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($sub->wargaBelajar->nama ?? 'S', 0, 1)) }}
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <h4 class="font-black text-gray-800">{{ $sub->wargaBelajar->nama }}</h4>
                                    @if($sub->status === 'graded')
                                        <span class="bg-green-100 text-green-700 border border-green-200 text-[10px] font-black uppercase px-2 py-0.5 rounded-lg">✓ Dinilai</span>
                                        <span class="bg-gradient-to-r from-green-500 to-emerald-500 text-white text-xs font-black px-3 py-0.5 rounded-lg shadow">{{ $sub->nilai }}/100</span>
                                    @else
                                        <span class="bg-orange-100 text-orange-600 border border-orange-200 text-[10px] font-black uppercase px-2 py-0.5 rounded-lg">⏳ Belum Dinilai</span>
                                    @endif
                                </div>
                                <!-- File badge -->
                                <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                                    <i class="fas {{ $sub->iconClass() }} text-lg"></i>
                                    <span class="font-semibold truncate max-w-xs">{{ $sub->file_name }}</span>
                                    <span class="text-gray-400 text-xs font-bold uppercase bg-gray-100 px-2 py-0.5 rounded">{{ strtoupper($sub->file_type) }}</span>
                                </div>
                                @if($sub->catatan)
                                    <p class="text-xs text-gray-400 font-medium italic">"{{ $sub->catatan }}"</p>
                                @endif
                                <p class="text-xs text-gray-400 mt-1">Dikumpulkan: {{ $sub->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 shrink-0 flex-wrap">
                            <a href="{{ route('guru.tugas.download', $sub->id) }}"
                               class="flex items-center gap-2 bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-600 hover:text-white hover:border-blue-600 px-4 py-2.5 rounded-2xl font-bold text-sm transition-all duration-200">
                                <i class="fas fa-download"></i> Unduh
                            </a>
                            <a href="{{ route('guru.tugas.grade', $sub->id) }}"
                               class="flex items-center gap-2 {{ $sub->status === 'graded' ? 'bg-gray-50 text-gray-600 border-gray-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200 hover:bg-indigo-600 hover:text-white hover:border-indigo-600' }} border px-4 py-2.5 rounded-2xl font-bold text-sm transition-all duration-200">
                                <i class="fas {{ $sub->status === 'graded' ? 'fa-eye' : 'fa-pen-nib' }}"></i>
                                {{ $sub->status === 'graded' ? 'Lihat Nilai' : 'Koreksi & Nilai' }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] p-16 text-center shadow-xl border border-white">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-inbox text-5xl text-gray-200"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-700 mb-2">Belum Ada Submission</h3>
                    <p class="text-gray-400 font-medium">Siswa belum mengumpulkan tugas ini.</p>
                </div>
            @endforelse

        </div>
    </div>

    <style>
        @keyframes blob { 0%{transform:translate(0px,0px) scale(1)} 33%{transform:translate(30px,-50px) scale(1.1)} 66%{transform:translate(-20px,20px) scale(0.9)} 100%{transform:translate(0px,0px) scale(1)} }
        .animate-blob { animation: blob 10s infinite; }
    </style>
</x-app-layout>

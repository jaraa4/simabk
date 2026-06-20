<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Portal Alumni
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-800 via-slate-900 to-slate-800 py-8 px-4">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="max-w-4xl mx-auto mb-6">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-green-500/20 border border-green-400/40 backdrop-blur-md text-green-200 shadow-lg">
                    <i class="fa-solid fa-circle-check text-green-400 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-4xl mx-auto mb-6">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-red-500/20 border border-red-400/40 backdrop-blur-md text-red-200 shadow-lg">
                    <i class="fa-solid fa-circle-exclamation text-red-400 text-lg"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- Hero Banner --}}
        <div class="max-w-4xl mx-auto mb-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-500 to-orange-600 p-8 shadow-2xl">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(ellipse at 10% 90%, white 0%, transparent 60%), radial-gradient(ellipse at 90% 10%, white 0%, transparent 60%);"></div>
                <div class="absolute top-0 right-0 opacity-10 -translate-y-6 translate-x-6">
                    <i class="fa-solid fa-graduation-cap" style="font-size: 10rem; color: white;"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center shadow-lg">
                            <i class="fa-solid fa-user-graduate text-white text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white tracking-tight">Portal Alumni</h1>
                            <p class="text-amber-100 text-sm">SIMABK &bull; Sistem Informasi Manajemen Alumni</p>
                        </div>
                    </div>
                    <p class="text-amber-50 text-base max-w-xl leading-relaxed">
                        Selamat datang kembali! Bantu institusi kami dengan mengisi data <strong>Tracer Study</strong> agar kami bisa terus meningkatkan kualitas pendidikan.
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-5 gap-6">

            {{-- Left: Saved data card + Why it matters --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Existing Data Card --}}
                @if($tracer)
                    <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-xl p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-green-400/20 flex items-center justify-center">
                                <i class="fa-solid fa-circle-check text-green-400 text-sm"></i>
                            </div>
                            <h3 class="text-white font-semibold text-base">Data Anda Tersimpan</h3>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center gap-3 text-sm">
                                <div class="w-7 h-7 rounded-lg bg-amber-400/20 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-calendar-days text-amber-400 text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-white/50 text-xs">Tahun Lulus</p>
                                    <p class="text-white font-medium">{{ $tracer->graduation_year }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 text-sm">
                                <div class="w-7 h-7 rounded-lg bg-blue-400/20 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-briefcase text-blue-400 text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-white/50 text-xs">Status</p>
                                    @php
                                        $statusLabels = [
                                            'bekerja'       => 'Bekerja',
                                            'wirausaha'     => 'Wirausaha/Pengusaha',
                                            'lanjut studi'  => 'Melanjutkan Studi',
                                            'mencari kerja' => 'Sedang Mencari Kerja',
                                        ];
                                    @endphp
                                    <p class="text-white font-medium">{{ $statusLabels[$tracer->current_status] ?? $tracer->current_status }}</p>
                                </div>
                            </div>

                            @if($tracer->company_name)
                                <div class="flex items-center gap-3 text-sm">
                                    <div class="w-7 h-7 rounded-lg bg-purple-400/20 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-building text-purple-400 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-white/50 text-xs">Perusahaan/Institusi</p>
                                        <p class="text-white font-medium">{{ $tracer->company_name }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($tracer->position)
                                <div class="flex items-center gap-3 text-sm">
                                    <div class="w-7 h-7 rounded-lg bg-teal-400/20 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-id-badge text-teal-400 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-white/50 text-xs">Jabatan/Posisi</p>
                                        <p class="text-white font-medium">{{ $tracer->position }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($tracer->income)
                                <div class="flex items-center gap-3 text-sm">
                                    <div class="w-7 h-7 rounded-lg bg-green-400/20 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-money-bill-wave text-green-400 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-white/50 text-xs">Pendapatan/Bulan</p>
                                        <p class="text-white font-medium">Rp {{ number_format($tracer->income, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 pt-4 border-t border-white/10">
                            <button onclick="document.getElementById('tracer-form').scrollIntoView({behavior:'smooth'})"
                                class="w-full py-2.5 px-4 rounded-xl bg-amber-500/20 border border-amber-400/40 text-amber-300 text-sm font-medium hover:bg-amber-500/30 transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-pencil"></i>
                                Edit Data
                            </button>
                        </div>
                    </div>
                @endif

                {{-- Why it matters --}}
                <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-xl p-5">
                    <h3 class="text-white font-semibold text-base mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-amber-400"></i>
                        Mengapa Ini Penting?
                    </h3>
                    <div class="space-y-3">
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-lg bg-orange-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-award text-orange-400 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-white/80 text-sm font-medium">Akreditasi Sekolah</p>
                                <p class="text-white/50 text-xs leading-relaxed mt-0.5">Data alumni digunakan sebagai syarat penilaian akreditasi institusi.</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-chart-line text-blue-400 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-white/80 text-sm font-medium">Perbaikan Kurikulum</p>
                                <p class="text-white/50 text-xs leading-relaxed mt-0.5">Data ini membantu sekolah menyesuaikan program belajar dengan kebutuhan industri.</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-handshake text-green-400 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-white/80 text-sm font-medium">Jaringan Alumni</p>
                                <p class="text-white/50 text-xs leading-relaxed mt-0.5">Membangun komunitas alumni yang solid dan saling mendukung.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Tracer Study Form --}}
            <div class="lg:col-span-3" id="tracer-form">
                <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-xl p-6">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-amber-400/20 flex items-center justify-center">
                            <i class="fa-solid fa-clipboard-list text-amber-400 text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-white font-bold text-lg">Form Tracer Study</h2>
                            <p class="text-white/50 text-xs">{{ $tracer ? 'Perbarui data Anda di bawah ini' : 'Isi data Anda untuk pertama kali' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('alumni.tracer.store') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Graduation Year --}}
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-1.5">
                                <i class="fa-solid fa-calendar mr-1 text-amber-400/70"></i>
                                Tahun Lulus <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="graduation_year"
                                value="{{ old('graduation_year', $tracer?->graduation_year) }}"
                                min="1990" max="{{ date('Y') + 1 }}"
                                placeholder="Contoh: {{ date('Y') - 2 }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-amber-400/60 focus:border-amber-400/60 text-sm transition-all"
                                required>
                            @error('graduation_year')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Current Status --}}
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-1.5">
                                <i class="fa-solid fa-briefcase mr-1 text-amber-400/70"></i>
                                Status Saat Ini <span class="text-red-400">*</span>
                            </label>
                            <select name="current_status"
                                class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white focus:outline-none focus:ring-2 focus:ring-amber-400/60 focus:border-amber-400/60 text-sm transition-all appearance-none"
                                required>
                                <option value="" disabled {{ !old('current_status', $tracer?->current_status) ? 'selected' : '' }} class="bg-slate-800">-- Pilih Status --</option>
                                <option value="bekerja" {{ old('current_status', $tracer?->current_status) === 'bekerja' ? 'selected' : '' }} class="bg-slate-800">Bekerja</option>
                                <option value="wirausaha" {{ old('current_status', $tracer?->current_status) === 'wirausaha' ? 'selected' : '' }} class="bg-slate-800">Wirausaha/Pengusaha</option>
                                <option value="lanjut studi" {{ old('current_status', $tracer?->current_status) === 'lanjut studi' ? 'selected' : '' }} class="bg-slate-800">Melanjutkan Studi</option>
                                <option value="mencari kerja" {{ old('current_status', $tracer?->current_status) === 'mencari kerja' ? 'selected' : '' }} class="bg-slate-800">Sedang Mencari Kerja</option>
                            </select>
                            @error('current_status')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Company Name --}}
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-1.5">
                                <i class="fa-solid fa-building mr-1 text-amber-400/70"></i>
                                Nama Perusahaan/Institusi
                            </label>
                            <input type="text" name="company_name"
                                value="{{ old('company_name', $tracer?->company_name) }}"
                                placeholder="Contoh: PT. Maju Bersama / Universitas Negeri Malang"
                                class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-amber-400/60 focus:border-amber-400/60 text-sm transition-all">
                            @error('company_name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Position --}}
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-1.5">
                                <i class="fa-solid fa-id-badge mr-1 text-amber-400/70"></i>
                                Jabatan/Posisi
                            </label>
                            <input type="text" name="position"
                                value="{{ old('position', $tracer?->position) }}"
                                placeholder="Contoh: Staff IT / Mahasiswa S1 Teknik Informatika"
                                class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-amber-400/60 focus:border-amber-400/60 text-sm transition-all">
                            @error('position')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Income --}}
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-1.5">
                                <i class="fa-solid fa-money-bill-wave mr-1 text-amber-400/70"></i>
                                Pendapatan per Bulan
                                <span class="text-white/40 font-normal text-xs ml-1">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-white/50 text-sm font-medium">Rp</span>
                                <input type="number" name="income"
                                    value="{{ old('income', $tracer?->income) }}"
                                    min="0" step="100000"
                                    placeholder="0"
                                    class="w-full pl-12 pr-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-amber-400/60 focus:border-amber-400/60 text-sm transition-all">
                            </div>
                            <p class="text-white/30 text-xs mt-1">Data ini bersifat anonim dan hanya untuk keperluan statistik</p>
                            @error('income')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold shadow-lg hover:from-amber-600 hover:to-orange-700 transition-all hover:shadow-amber-500/30 hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2 text-sm">
                            <i class="fa-solid fa-floppy-disk"></i>
                            {{ $tracer ? 'Perbarui Data Tracer Study' : 'Simpan Data Tracer Study' }}
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

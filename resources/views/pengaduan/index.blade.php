<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📢 Pengaduan & Laporan Fasilitas
        </h2>
    </x-slot>

    {{-- Light warm background --}}
    <div class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50 to-red-50 relative overflow-hidden py-8 px-4">

        {{-- Subtle blobs --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-orange-200/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-red-200/20 rounded-full blur-3xl animate-pulse" style="animation-delay:1s"></div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="max-w-5xl mx-auto mb-6 relative z-10">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-green-100 border border-green-300 text-green-800 shadow-sm">
                    <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-5xl mx-auto mb-6 relative z-10">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-red-100 border border-red-300 text-red-800 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- Hero --}}
        <div class="max-w-5xl mx-auto mb-8 relative z-10">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-red-500 to-rose-500 p-8 shadow-2xl shadow-orange-200">
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-rose-600/20 rounded-full translate-y-1/3 -translate-x-1/3 blur-xl"></div>
                <div class="absolute top-4 right-8 opacity-10 select-none">
                    <i class="fa-solid fa-wrench text-white" style="font-size:8rem"></i>
                </div>
                <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="flex-shrink-0 w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center shadow-lg text-3xl">
                        📢
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-1 mb-3">
                            <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                            <span class="text-white text-xs font-bold uppercase tracking-wider">Helpdesk Sarpras</span>
                        </div>
                        <h1 class="text-3xl font-black text-white tracking-tight">Pengaduan & Laporan Fasilitas</h1>
                        <p class="text-orange-100 mt-1 text-sm">Laporkan kerusakan fasilitas sekolah agar segera ditangani tim Sarpras 🛠️</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="max-w-5xl mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                @if(Auth::user()->role === 'siswa')
                {{-- ===== FORM SUBMIT ===== --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-[2rem] shadow-xl border border-orange-100 overflow-hidden sticky top-24">
                        {{-- Form Header --}}
                        <div class="bg-gradient-to-r from-orange-500 to-red-500 px-6 py-5">
                            <h2 class="text-lg font-black text-white flex items-center gap-2">
                                <i class="fa-solid fa-plus-circle"></i>
                                Buat Laporan Baru 📝
                            </h2>
                            <p class="text-orange-100 text-xs mt-1">Isi form berikut dengan detail yang jelas</p>
                        </div>

                        {{-- Form Body --}}
                        <form action="{{ route(Auth::user()->role . '.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                            @csrf

                            {{-- Title --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    🏷️ Judul Laporan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" value="{{ old('title') }}"
                                    placeholder="Contoh: Proyektor kelas XII rusak"
                                    class="w-full px-4 py-2.5 rounded-xl border-2 border-orange-200 text-gray-700 bg-orange-50/50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 text-sm transition-all"
                                    required>
                                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Description --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    📝 Deskripsi <span class="text-red-500">*</span>
                                </label>
                                <textarea name="description" rows="4"
                                    placeholder="Jelaskan kondisi kerusakan secara detail..."
                                    class="w-full px-4 py-2.5 rounded-xl border-2 border-orange-200 text-gray-700 bg-orange-50/50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 text-sm transition-all resize-none"
                                    required>{{ old('description') }}</textarea>
                                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Location --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    📍 Lokasi
                                </label>
                                <input type="text" name="location" value="{{ old('location') }}"
                                    placeholder="Contoh: Ruang Kelas XII IPA 1"
                                    class="w-full px-4 py-2.5 rounded-xl border-2 border-orange-200 text-gray-700 bg-orange-50/50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 text-sm transition-all">
                                @error('location')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Photo Upload --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    📷 Foto Bukti
                                </label>
                                <label for="photo-upload"
                                    class="flex flex-col items-center justify-center w-full h-28 rounded-xl border-2 border-dashed border-orange-300 bg-orange-50 cursor-pointer hover:bg-orange-100 transition-all group relative overflow-hidden">
                                    <div id="upload-placeholder" class="flex flex-col items-center gap-1.5 text-center">
                                        <i class="fa-solid fa-camera text-orange-400 group-hover:text-orange-600 text-2xl transition-colors"></i>
                                        <span class="text-xs text-gray-500 font-medium group-hover:text-gray-700 transition-colors">Klik untuk upload foto</span>
                                        <span class="text-xs text-gray-400">Max 2MB (JPG, PNG)</span>
                                    </div>
                                    <img id="photo-preview" src="#" alt="Preview" class="hidden w-full h-full object-cover absolute inset-0 rounded-xl">
                                </label>
                                <input id="photo-upload" type="file" name="photo" accept="image/*" class="hidden" onchange="previewPhoto(this)">
                                @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <button type="submit"
                                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-orange-500 to-red-500 text-white font-black text-sm shadow-lg shadow-orange-200 hover:from-orange-600 hover:to-red-600 transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                                <i class="fa-solid fa-paper-plane"></i>
                                Kirim Laporan 📤
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                {{-- ===== REPORTS LIST ===== --}}
                <div class="{{ in_array(Auth::user()->role, ['admin','guru']) ? 'lg:col-span-3' : 'lg:col-span-2' }} space-y-4">

                    {{-- List Header --}}
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <span class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-list-check text-orange-500 text-sm"></i>
                            </span>
                            @if(Auth::user()->role === 'siswa') Laporan Saya @else Semua Laporan Masuk @endif
                        </h2>
                        <span class="bg-orange-100 text-orange-700 text-sm font-bold px-4 py-1.5 rounded-full border border-orange-200">
                            {{ $reports->count() }} laporan
                        </span>
                    </div>

                    @forelse($reports as $report)
                        <div class="bg-white rounded-[2rem] shadow-md border border-orange-100 overflow-hidden hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                            <div class="flex gap-4 p-5">
                                {{-- Photo thumbnail --}}
                                @if($report->photo_path)
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('storage/' . $report->photo_path) }}"
                                            alt="Foto laporan"
                                            class="w-20 h-20 object-cover rounded-2xl border border-orange-100 shadow-sm">
                                    </div>
                                @else
                                    <div class="flex-shrink-0 w-20 h-20 rounded-2xl bg-orange-50 border border-orange-100 flex items-center justify-center text-3xl">
                                        🔧
                                    </div>
                                @endif

                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2 flex-wrap mb-2">
                                        <h3 class="text-gray-800 font-bold text-base leading-tight">{{ $report->title }}</h3>

                                        {{-- Status Badge --}}
                                        @php
                                            $statusMap = [
                                                'pending'    => ['label'=>'Menunggu', 'cls'=>'bg-amber-100 text-amber-700 border-amber-300',  'icon'=>'fa-clock'],
                                                'processing' => ['label'=>'Diproses', 'cls'=>'bg-blue-100 text-blue-700 border-blue-300',    'icon'=>'fa-spinner'],
                                                'resolved'   => ['label'=>'Selesai',  'cls'=>'bg-green-100 text-green-700 border-green-300', 'icon'=>'fa-check'],
                                            ];
                                            $s = $statusMap[$report->status] ?? $statusMap['pending'];
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $s['cls'] }} whitespace-nowrap flex items-center gap-1">
                                            <i class="fa-solid {{ $s['icon'] }}"></i> {{ $s['label'] }}
                                        </span>
                                    </div>

                                    <p class="text-gray-500 text-sm mb-2 line-clamp-2">{{ Str::limit($report->description, 130) }}</p>

                                    <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                                        @if($report->location)
                                            <span class="flex items-center gap-1 text-orange-500 font-medium">
                                                <i class="fa-solid fa-location-dot"></i> {{ $report->location }}
                                            </span>
                                        @endif
                                        <span class="flex items-center gap-1">
                                            <i class="fa-regular fa-calendar text-gray-400"></i>
                                            {{ $report->created_at->format('d M Y, H:i') }}
                                        </span>
                                        @if(in_array(Auth::user()->role, ['admin','guru']) && $report->reporter)
                                            <span class="flex items-center gap-1 font-semibold text-gray-600">
                                                <i class="fa-solid fa-user text-orange-400"></i>
                                                {{ $report->reporter->name }}
                                                @if(Auth::user()->role === 'guru')
                                                    <span class="text-xs text-orange-400 font-normal">(Siswa)</span>
                                                @endif
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Admin / Guru: Update Status --}}
                                    @if(in_array(Auth::user()->role, ['admin', 'guru']))
                                        <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-2 flex-wrap">
                                            <span class="text-xs text-gray-500 font-semibold">Ubah status:</span>
                                            @foreach(['pending'=>['Menunggu','bg-amber-100 text-amber-700 hover:bg-amber-200 border-amber-300'], 'processing'=>['Diproses','bg-blue-100 text-blue-700 hover:bg-blue-200 border-blue-300'], 'resolved'=>['Selesai','bg-green-100 text-green-700 hover:bg-green-200 border-green-300']] as $val=>[$lbl,$cls])
                                                @if($report->status !== $val)
                                                    <form action="{{ route(Auth::user()->role . '.pengaduan.status', $report->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="status" value="{{ $val }}">
                                                        <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border font-semibold transition-all {{ $cls }}">
                                                            {{ $lbl }}
                                                        </button>
                                                    </form>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-[2rem] shadow-md border border-orange-100 p-14 flex flex-col items-center gap-4 text-center">
                            <div class="w-20 h-20 rounded-full bg-orange-50 border border-orange-100 flex items-center justify-center text-4xl">
                                📋
                            </div>
                            <div>
                                <p class="text-gray-700 font-bold text-lg">Belum Ada Laporan</p>
                                <p class="text-gray-400 text-sm mt-1">Gunakan form di samping untuk membuat laporan baru</p>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>

    <script>
        function previewPhoto(input) {
            const preview = document.getElementById('photo-preview');
            const placeholder = document.getElementById('upload-placeholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>

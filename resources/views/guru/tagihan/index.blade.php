<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            💰 Kelola Tagihan Siswa
        </h2>
    </x-slot>

    {{-- Animated background --}}
    <div class="min-h-screen bg-gradient-to-br from-teal-50 via-emerald-50 to-cyan-50 relative overflow-hidden py-8 px-4">

        {{-- Blobs --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-teal-200/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-emerald-200/20 rounded-full blur-3xl animate-pulse" style="animation-delay:1.5s"></div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="max-w-6xl mx-auto mb-6 relative z-10">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-green-100 border border-green-300 text-green-800 shadow-sm">
                    <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-6xl mx-auto mb-6 relative z-10">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-red-100 border border-red-300 text-red-800 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- Hero --}}
        <div class="max-w-6xl mx-auto mb-8 relative z-10">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-teal-600 via-emerald-600 to-cyan-700 p-8 shadow-2xl shadow-teal-200">
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-cyan-600/20 rounded-full translate-y-1/3 -translate-x-1/3 blur-xl"></div>
                <div class="absolute top-4 right-8 opacity-10 select-none text-white" style="font-size:8rem;line-height:1">💰</div>
                <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="flex-shrink-0 w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center shadow-lg text-3xl">
                        💰
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-1 mb-3">
                            <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                            <span class="text-white text-xs font-bold uppercase tracking-wider">Manajemen Keuangan Siswa</span>
                        </div>
                        <h1 class="text-3xl font-black text-white tracking-tight">Kelola Tagihan Siswa</h1>
                        <p class="text-teal-100 mt-1 text-sm">Tambah, pantau, dan kelola tagihan pembayaran seluruh siswa aktif 📊</p>
                    </div>
                    <div class="ml-auto flex gap-3 flex-wrap">
                        <div class="bg-white/20 backdrop-blur rounded-2xl px-5 py-3 text-center">
                            <p class="text-2xl font-black text-white">{{ $invoices->count() }}</p>
                            <p class="text-teal-100 text-xs font-semibold">Total Tagihan</p>
                        </div>
                        <div class="bg-red-400/30 backdrop-blur rounded-2xl px-5 py-3 text-center border border-red-300/30">
                            <p class="text-2xl font-black text-white">{{ $unpaidCount }}</p>
                            <p class="text-red-100 text-xs font-semibold">Belum Dibayar</p>
                        </div>
                        <div class="bg-green-400/30 backdrop-blur rounded-2xl px-5 py-3 text-center border border-green-300/30">
                            <p class="text-2xl font-black text-white">{{ $invoices->where('status','paid')->count() }}</p>
                            <p class="text-green-100 text-xs font-semibold">Lunas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="max-w-6xl mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- ===== FORM TAMBAH TAGIHAN ===== --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-[2rem] shadow-xl border border-teal-100 overflow-hidden sticky top-24">
                        {{-- Form Header --}}
                        <div class="bg-gradient-to-r from-teal-600 to-emerald-600 px-6 py-5">
                            <h2 class="text-lg font-black text-white flex items-center gap-2">
                                <i class="fa-solid fa-plus-circle"></i>
                                Tambah Tagihan Baru 📋
                            </h2>
                            <p class="text-teal-100 text-xs mt-1">Buat tagihan untuk siswa yang belum membayar</p>
                        </div>

                        {{-- Form Body --}}
                        <form action="{{ route('guru.tagihan.store') }}" method="POST" class="p-6 space-y-4">
                            @csrf

                            {{-- Pilih Siswa --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    👤 Nama Siswa <span class="text-red-500">*</span>
                                </label>
                                <select name="user_id" required
                                    class="w-full px-4 py-2.5 rounded-xl border-2 border-teal-200 text-gray-700 bg-teal-50/50 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400 text-sm transition-all">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('user_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Judul Tagihan --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    🏷️ Judul Tagihan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" value="{{ old('title') }}"
                                    placeholder="Contoh: SPP Bulan Juni 2025"
                                    class="w-full px-4 py-2.5 rounded-xl border-2 border-teal-200 text-gray-700 bg-teal-50/50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400 text-sm transition-all"
                                    required>
                                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Nominal --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    💵 Nominal (Rp) <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-teal-600 font-bold text-sm">Rp</span>
                                    <input type="number" name="amount" value="{{ old('amount') }}" min="1"
                                        placeholder="500000"
                                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border-2 border-teal-200 text-gray-700 bg-teal-50/50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400 text-sm transition-all"
                                        required>
                                </div>
                                @error('amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Jatuh Tempo --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5">
                                    📅 Jatuh Tempo <span class="text-gray-400 font-normal">(Opsional)</span>
                                </label>
                                <input type="date" name="due_date" value="{{ old('due_date') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border-2 border-teal-200 text-gray-700 bg-teal-50/50 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-400 text-sm transition-all">
                                @error('due_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <button type="submit"
                                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 text-white font-black text-sm shadow-lg shadow-teal-200 hover:from-teal-700 hover:to-emerald-700 transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                                <i class="fa-solid fa-paper-plane"></i>
                                Buat Tagihan 💾
                            </button>
                        </form>
                    </div>
                </div>

                {{-- ===== DAFTAR TAGIHAN ===== --}}
                <div class="lg:col-span-2 space-y-4">

                    {{-- Filter & Search --}}
                    <div class="bg-white rounded-2xl border border-teal-100 shadow-sm p-4 flex flex-col sm:flex-row gap-3 items-center">
                        <div class="relative flex-1 w-full">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" id="searchTagihan" onkeyup="filterTagihan()" placeholder="Cari nama siswa atau tagihan..."
                                class="w-full pl-9 pr-4 py-2.5 rounded-xl border-2 border-teal-100 text-gray-700 bg-teal-50/30 focus:outline-none focus:border-teal-400 text-sm transition-all">
                        </div>
                        <div class="flex gap-2">
                            <button onclick="filterByStatus('')" id="btn-all" class="filter-btn active px-4 py-2 rounded-xl text-xs font-bold bg-teal-600 text-white transition-all">Semua</button>
                            <button onclick="filterByStatus('unpaid')" id="btn-unpaid" class="filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition-all">Belum Bayar</button>
                            <button onclick="filterByStatus('paid')" id="btn-paid" class="filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-green-50 text-green-600 border border-green-200 hover:bg-green-100 transition-all">Lunas</button>
                        </div>
                    </div>

                    {{-- List Header --}}
                    <div class="flex items-center justify-between px-1">
                        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <span class="w-8 h-8 bg-teal-100 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-list text-teal-600 text-sm"></i>
                            </span>
                            Daftar Semua Tagihan
                        </h2>
                        <span class="bg-teal-100 text-teal-700 text-sm font-bold px-4 py-1.5 rounded-full border border-teal-200" id="totalCount">
                            {{ $invoices->count() }} tagihan
                        </span>
                    </div>

                    @forelse($invoices as $invoice)
                        <div class="tagihan-row bg-white rounded-[2rem] shadow-md border border-teal-100 overflow-hidden hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300"
                             data-status="{{ $invoice->status }}"
                             data-name="{{ strtolower($invoice->user->name ?? '') }}"
                             data-title="{{ strtolower($invoice->title) }}">
                            <div class="flex gap-4 p-5 items-start">
                                {{-- Status Icon --}}
                                <div class="flex-shrink-0">
                                    @if($invoice->status === 'paid')
                                        <div class="w-14 h-14 rounded-2xl bg-green-100 border border-green-200 flex items-center justify-center text-2xl">✅</div>
                                    @else
                                        <div class="w-14 h-14 rounded-2xl bg-red-100 border border-red-200 flex items-center justify-center text-2xl">⚠️</div>
                                    @endif
                                </div>

                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2 flex-wrap mb-1">
                                        <h3 class="text-gray-800 font-bold text-base leading-tight">{{ $invoice->title }}</h3>

                                        {{-- Status Badge --}}
                                        @if($invoice->status === 'paid')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-300 whitespace-nowrap flex items-center gap-1">
                                                <i class="fa-solid fa-check-circle"></i> Lunas
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-300 whitespace-nowrap flex items-center gap-1">
                                                <i class="fa-solid fa-clock"></i> Belum Bayar
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 mb-2">
                                        <span class="flex items-center gap-1 font-semibold text-gray-700">
                                            <i class="fa-solid fa-user text-teal-500"></i>
                                            {{ $invoice->user->name ?? 'N/A' }}
                                        </span>
                                        <span class="flex items-center gap-1 font-bold text-teal-700 text-sm">
                                            <i class="fa-solid fa-money-bill-wave text-teal-500"></i>
                                            Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                        </span>
                                        @if($invoice->due_date)
                                            <span class="flex items-center gap-1 {{ now()->gt($invoice->due_date) && $invoice->status !== 'paid' ? 'text-red-500 font-bold' : 'text-gray-400' }}">
                                                <i class="fa-regular fa-calendar"></i>
                                                Jatuh tempo: {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                                                @if(now()->gt($invoice->due_date) && $invoice->status !== 'paid')
                                                    <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-xs font-bold">Terlambat!</span>
                                                @endif
                                            </span>
                                        @endif
                                        <span class="flex items-center gap-1 text-gray-400">
                                            <i class="fa-regular fa-clock"></i>
                                            {{ $invoice->created_at->format('d M Y') }}
                                        </span>
                                    </div>

                                    {{-- Payment info if paid --}}
                                    @if($invoice->status === 'paid' && $invoice->payments->count() > 0)
                                        @php $payment = $invoice->payments->first(); @endphp
                                        <div class="mt-2 flex items-center gap-2 text-xs text-green-700 bg-green-50 px-3 py-1.5 rounded-xl w-fit border border-green-200">
                                            <i class="fa-solid fa-check-double"></i>
                                            Dibayar via <span class="font-bold uppercase">{{ str_replace('_', ' ', $payment->payment_method) }}</span>
                                            • {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y H:i') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Delete Button --}}
                                <form action="{{ route('guru.tagihan.delete', $invoice->id) }}" method="POST" class="inline flex-shrink-0"
                                      onsubmit="return confirm('Yakin hapus tagihan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 bg-red-50 hover:bg-red-500 hover:text-white p-2.5 rounded-xl transition-all duration-200" title="Hapus Tagihan">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-[2rem] shadow-md border border-teal-100 p-14 flex flex-col items-center gap-4 text-center">
                            <div class="w-20 h-20 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center text-4xl">
                                💰
                            </div>
                            <div>
                                <p class="text-gray-700 font-bold text-lg">Belum Ada Tagihan</p>
                                <p class="text-gray-400 text-sm mt-1">Gunakan form di samping untuk membuat tagihan baru</p>
                            </div>
                        </div>
                    @endforelse

                    {{-- No result from search --}}
                    <div id="noTagihanResult" class="hidden bg-white rounded-2xl p-10 text-center text-gray-400 border border-dashed border-teal-200">
                        <i class="fa-solid fa-search text-3xl mb-3 opacity-50"></i>
                        <p class="font-medium">Tagihan tidak ditemukan.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        let currentStatusFilter = '';

        function filterTagihan() {
            const search = document.getElementById('searchTagihan').value.toLowerCase();
            const rows = document.querySelectorAll('.tagihan-row');
            let visible = 0;

            rows.forEach(row => {
                const name = row.dataset.name || '';
                const title = row.dataset.title || '';
                const status = row.dataset.status || '';
                const matchSearch = name.includes(search) || title.includes(search);
                const matchStatus = currentStatusFilter === '' || status === currentStatusFilter;

                if (matchSearch && matchStatus) {
                    row.style.display = '';
                    visible++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('noTagihanResult').classList.toggle('hidden', visible > 0);
            document.getElementById('totalCount').textContent = visible + ' tagihan';
        }

        function filterByStatus(status) {
            currentStatusFilter = status;
            // Update button styles
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-teal-600', 'text-white');
                btn.classList.add('bg-gray-50', 'text-gray-600');
            });
            const activeId = status === '' ? 'btn-all' : (status === 'unpaid' ? 'btn-unpaid' : 'btn-paid');
            const activeBtn = document.getElementById(activeId);
            if (activeBtn) {
                activeBtn.classList.add('active', 'bg-teal-600', 'text-white');
                activeBtn.classList.remove('bg-gray-50', 'text-gray-600', 'bg-red-50', 'text-red-600', 'bg-green-50', 'text-green-600');
            }
            filterTagihan();
        }
    </script>

</x-app-layout>

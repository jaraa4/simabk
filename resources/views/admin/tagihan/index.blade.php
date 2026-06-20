<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Tagihan
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8">

        {{-- ── Page Header ── --}}
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-indigo-600 to-violet-600 p-8 text-white shadow-2xl">
            <div class="absolute -top-10 -right-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
            <div class="absolute -bottom-8 -left-8 h-36 w-36 rounded-full bg-white/10 blur-2xl"></div>
            <div class="relative z-10 flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 text-2xl shadow-inner">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </span>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">💳 Manajemen Tagihan</h1>
                    <p class="text-indigo-200 text-sm">Kelola tagihan siswa dengan mudah 💰</p>
                </div>
            </div>
        </div>

        {{-- ── Flash Messages ── --}}
        @if (session('success'))
            <div class="flex items-center gap-3 rounded-[1.25rem] border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 shadow-sm">
                <i class="fa-solid fa-circle-check text-lg text-emerald-500"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="flex items-center gap-3 rounded-[1.25rem] border border-red-200 bg-red-50 px-5 py-4 text-red-700 shadow-sm">
                <i class="fa-solid fa-circle-xmark text-lg text-red-400"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        {{-- ── Stats ── --}}
        @php
            $totalInvoices = $invoices->count();
            $totalPaid     = $invoices->where('status', 'paid')->count();
            $totalUnpaid   = $invoices->where('status', 'unpaid')->count();
            $totalRevenue  = $invoices->where('status', 'paid')->sum('amount');
        @endphp
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="flex items-center gap-4 rounded-[1.5rem] border border-white/60 bg-white/70 p-5 shadow-lg backdrop-blur-md">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 text-xl">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Total Tagihan 📊</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalInvoices }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-[1.5rem] border border-white/60 bg-white/70 p-5 shadow-lg backdrop-blur-md">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 text-xl">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Lunas 🟢</p>
                    <p class="text-2xl font-bold text-emerald-600">{{ $totalPaid }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-[1.5rem] border border-white/60 bg-white/70 p-5 shadow-lg backdrop-blur-md">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-red-100 text-red-500 text-xl">
                    <i class="fa-solid fa-clock"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Belum Bayar 🔴</p>
                    <p class="text-2xl font-bold text-red-500">{{ $totalUnpaid }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-[1.5rem] border border-white/60 bg-white/70 p-5 shadow-lg backdrop-blur-md">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 text-xl">
                    <i class="fa-solid fa-sack-dollar"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Total Revenue 💰</p>
                    <p class="text-lg font-bold text-amber-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        {{-- ── Create Invoice Form ── --}}
        <div class="rounded-[2rem] border border-white/60 bg-white/70 p-8 shadow-xl backdrop-blur-md">
            <div class="mb-6 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 text-lg">
                    <i class="fa-solid fa-plus"></i>
                </span>
                <h2 class="text-lg font-bold text-gray-800">Buat Tagihan Baru 📝</h2>
            </div>

            <form action="{{ route('admin.tagihan.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    {{-- User --}}
                    <div>
                        <label for="user_id" class="mb-1.5 block text-sm font-semibold text-gray-600">
                            <i class="fa-solid fa-user mr-1 text-indigo-400"></i> Siswa
                        </label>
                        <select
                            name="user_id" id="user_id" required
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                        >
                            <option value="" disabled selected>-- Pilih Siswa --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Title --}}
                    <div>
                        <label for="title" class="mb-1.5 block text-sm font-semibold text-gray-600">
                            <i class="fa-solid fa-tag mr-1 text-indigo-400"></i> Judul Tagihan
                        </label>
                        <input
                            type="text" name="title" id="title"
                            value="{{ old('title') }}"
                            placeholder="cth: SPP Bulan Juli 2025"
                            required
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                        >
                        @error('title')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label for="amount" class="mb-1.5 block text-sm font-semibold text-gray-600">
                            <i class="fa-solid fa-money-bill-wave mr-1 text-indigo-400"></i> Jumlah (Rp)
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-sm font-semibold text-gray-400">Rp</span>
                            <input
                                type="number" name="amount" id="amount"
                                value="{{ old('amount') }}"
                                placeholder="0"
                                min="1" required
                                class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-800 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                            >
                        </div>
                        @error('amount')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Due Date --}}
                    <div>
                        <label for="due_date" class="mb-1.5 block text-sm font-semibold text-gray-600">
                            <i class="fa-regular fa-calendar mr-1 text-indigo-400"></i> Jatuh Tempo
                        </label>
                        <input
                            type="date" name="due_date" id="due_date"
                            value="{{ old('due_date') }}"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                        >
                        @error('due_date')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-violet-500 px-6 py-3 text-sm font-bold text-white shadow-lg transition hover:from-indigo-600 hover:to-violet-600 hover:shadow-xl active:scale-95">
                        <i class="fa-solid fa-paper-plane"></i> Buat Tagihan
                    </button>
                </div>
            </form>
        </div>

        {{-- ── Invoice Table ── --}}
        <div class="rounded-[2rem] border border-white/60 bg-white/70 shadow-xl backdrop-blur-md overflow-hidden">
            <div class="flex items-center gap-3 border-b border-gray-100 px-8 py-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 text-lg">
                    <i class="fa-solid fa-table-list"></i>
                </span>
                <h2 class="text-lg font-bold text-gray-800">Daftar Semua Tagihan</h2>
                <span class="ml-auto rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">
                    {{ $totalInvoices }} tagihan
                </span>
            </div>

            @if ($invoices->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <span class="mb-3 text-5xl">📄</span>
                    <h3 class="text-lg font-bold text-gray-600">Belum Ada Tagihan</h3>
                    <p class="text-sm text-gray-400">Buat tagihan pertama di atas.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-indigo-50/60 text-left">
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500">No</th>
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500">Siswa</th>
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500">Judul Tagihan</th>
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500">Jumlah</th>
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500">Jatuh Tempo</th>
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500 text-center">Pembayaran</th>
                                <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-500 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($invoices as $index => $invoice)
                                <tr class="transition hover:bg-indigo-50/30">
                                    <td class="px-6 py-4 font-mono text-gray-400 text-xs">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600 text-xs font-bold">
                                                {{ strtoupper(substr($invoice->user->name ?? 'U', 0, 1)) }}
                                            </span>
                                            <span class="font-semibold text-gray-800">{{ $invoice->user->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-700">{{ $invoice->title }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">
                                        @if ($invoice->due_date)
                                            {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                                        @else
                                            <span class="text-gray-300">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($invoice->status === 'paid')
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                <i class="fa-solid fa-circle-check"></i> Lunas
                                            </span>
                                        @elseif ($invoice->status === 'failed')
                                            <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-500">
                                                <i class="fa-solid fa-ban"></i> Gagal
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-600">
                                                <i class="fa-solid fa-clock"></i> Belum Bayar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php $payCount = $invoice->payments ? $invoice->payments->count() : 0; @endphp
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full
                                            {{ $payCount > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-400' }}
                                            text-xs font-bold">
                                            {{ $payCount }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <form action="{{ route('admin.tagihan.delete', $invoice->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus tagihan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-100 hover:text-red-700">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>

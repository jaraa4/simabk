<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tagihan & Pembayaran
        </h2>
    </x-slot>

    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto space-y-8">

        {{-- ── Hero Card ── --}}
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-500 to-teal-600 p-8 text-white shadow-2xl">
            <div class="absolute -top-10 -right-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
            <div class="absolute -bottom-8 -left-8 h-36 w-36 rounded-full bg-white/10 blur-2xl"></div>
            <div class="relative z-10">
                <div class="mb-2 flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 text-2xl shadow-inner">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </span>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight">💰 Tagihan & Pembayaran</h1>
                        <p class="text-emerald-100 text-sm">Pantau dan bayar tagihan sekolahmu dengan mudah 💸</p>
                    </div>
                </div>
                <p class="mt-4 text-emerald-50/80 text-sm max-w-lg">
                    Semua tagihan dari sekolah tampil di sini. Bayar dengan mudah menggunakan metode pembayaran digital pilihan kamu.
                </p>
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
            $total   = $invoices->count();
            $unpaid  = $invoices->where('status', 'unpaid')->count();
            $paid    = $invoices->where('status', 'paid')->count();
        @endphp
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            {{-- Total --}}
            <div class="flex items-center gap-4 rounded-[1.5rem] border border-white/60 bg-white/70 p-5 shadow-lg backdrop-blur-md">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 text-xl">
                    <i class="fa-solid fa-list-ul"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Total Tagihan 📊</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $total }}</p>
                </div>
            </div>
            {{-- Unpaid --}}
            <div class="flex items-center gap-4 rounded-[1.5rem] border border-white/60 bg-white/70 p-5 shadow-lg backdrop-blur-md">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-red-100 text-red-500 text-xl">
                    <i class="fa-solid fa-clock"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Belum Bayar 🔴</p>
                    <p class="text-2xl font-bold text-red-500">{{ $unpaid }}</p>
                </div>
            </div>
            {{-- Paid --}}
            <div class="flex items-center gap-4 rounded-[1.5rem] border border-white/60 bg-white/70 p-5 shadow-lg backdrop-blur-md">
                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 text-xl">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">Sudah Bayar 🟢</p>
                    <p class="text-2xl font-bold text-emerald-600">{{ $paid }}</p>
                </div>
            </div>
        </div>

        {{-- ── Invoice List ── --}}
        @if ($invoices->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-[2rem] border border-dashed border-gray-300 bg-white/60 py-20 text-center backdrop-blur-md">
                <span class="mb-4 text-6xl">🎉</span>
                <h3 class="text-xl font-bold text-gray-700">Tidak Ada Tagihan</h3>
                <p class="mt-1 text-sm text-gray-400">Kamu belum memiliki tagihan dari sekolah.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($invoices as $invoice)
                    @php
                        $isPaid   = $invoice->status === 'paid';
                        $isFailed = $invoice->status === 'failed';
                        $isUnpaid = $invoice->status === 'unpaid';
                    @endphp
                    <div class="overflow-hidden rounded-[1.5rem] border border-white/60 bg-white/70 shadow-lg backdrop-blur-md transition-all duration-200 hover:shadow-xl">
                        <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">

                            {{-- Left info --}}
                            <div class="flex items-start gap-4">
                                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl
                                    {{ $isPaid ? 'bg-emerald-100 text-emerald-600' : ($isFailed ? 'bg-gray-100 text-gray-400' : 'bg-orange-100 text-orange-500') }} text-xl">
                                    <i class="fa-solid {{ $isPaid ? 'fa-check' : ($isFailed ? 'fa-ban' : 'fa-file-invoice') }}"></i>
                                </span>
                                <div>
                                    <h3 class="font-bold text-gray-800 text-base">{{ $invoice->title }}</h3>
                                    <p class="mt-0.5 text-xl font-extrabold text-gray-900">
                                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                    </p>
                                    @if ($invoice->due_date)
                                        <p class="mt-1 flex items-center gap-1.5 text-xs text-gray-400">
                                            <i class="fa-regular fa-calendar"></i>
                                            Jatuh tempo: {{ \Carbon\Carbon::parse($invoice->due_date)->translatedFormat('d F Y') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- Right: badge + button --}}
                            <div class="flex flex-col items-start gap-3 sm:items-end">
                                {{-- Status Badge --}}
                                @if ($isPaid)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        <i class="fa-solid fa-circle-check"></i> Lunas
                                    </span>
                                @elseif ($isFailed)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-500">
                                        <i class="fa-solid fa-ban"></i> Gagal
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-600">
                                        <i class="fa-solid fa-clock"></i> Belum Bayar
                                    </span>
                                @endif

                                {{-- Bayar Button --}}
                                @if ($isUnpaid)
                                    <button
                                        onclick="openPayModal({{ $invoice->id }}, '{{ addslashes($invoice->title) }}', '{{ number_format($invoice->amount, 0, ',', '.') }}')"
                                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-emerald-600 hover:to-teal-600 hover:shadow-lg active:scale-95"
                                    >
                                        <i class="fa-solid fa-bolt"></i> Bayar Sekarang
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════
         PAYMENT MODAL
    ══════════════════════════════════════ --}}
    <div id="payModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" aria-modal="true" role="dialog">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closePayModal()"></div>

        {{-- Modal Card --}}
        <div class="relative z-10 w-full max-w-lg rounded-[2rem] border border-white/60 bg-white/90 p-8 shadow-2xl backdrop-blur-xl">
            {{-- Close --}}
            <button onclick="closePayModal()" class="absolute right-5 top-5 flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200">
                <i class="fa-solid fa-xmark"></i>
            </button>

            {{-- Header --}}
            <div class="mb-6 text-center">
                <span class="mb-3 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 text-2xl text-white shadow-lg">
                    <i class="fa-solid fa-wallet"></i>
                </span>
                <h2 class="text-xl font-bold text-gray-800">Konfirmasi Pembayaran</h2>
                <p id="modalTitle" class="mt-1 text-sm text-gray-500"></p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-600">Rp <span id="modalAmount"></span></p>
            </div>

            {{-- Form --}}
            <form id="payForm" method="POST" action="">
                @csrf
                <p class="mb-3 text-sm font-semibold text-gray-600">Pilih Metode Pembayaran</p>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">

                    @php
                        $methods = [
                            ['value'=>'va_mandiri', 'label'=>'Mandiri',   'emoji'=>'🔵', 'instruction' => '1330034510867 a/n zahra zaskia aulia putri'],
                            ['value'=>'seabank',    'label'=>'SeaBank',   'emoji'=>'🏦', 'instruction' => '901123490040'],
                            ['value'=>'gopay',      'label'=>'GoPay',     'emoji'=>'🟢', 'instruction' => '081585931016'],
                            ['value'=>'dana',       'label'=>'DANA',      'emoji'=>'💙', 'instruction' => '08567370969'],
                            ['value'=>'indomaret',  'label'=>'Indomaret', 'emoji'=>'🏪', 'instruction' => 'Tunjukkan kode bayar: SCH-882193 di kasir Indomaret'],
                            ['value'=>'alfamart',   'label'=>'Alfamart',  'emoji'=>'🛒', 'instruction' => 'Tunjukkan kode bayar: SCH-882193 di kasir Alfamart'],
                        ];
                    @endphp

                    @foreach ($methods as $method)
                        <label class="pay-method-label group cursor-pointer" for="method_{{ $method['value'] }}">
                            <input
                                type="radio"
                                name="payment_method"
                                id="method_{{ $method['value'] }}"
                                value="{{ $method['value'] }}"
                                class="peer sr-only payment-radio"
                                data-instruction="{{ $method['instruction'] }}"
                                required
                            >
                            <div class="flex flex-col items-center justify-center rounded-2xl border-2 border-transparent bg-gray-50 p-4 text-center transition-all duration-150
                                        peer-checked:border-emerald-400 peer-checked:bg-emerald-50 peer-checked:shadow-md group-hover:border-gray-300">
                                <span class="mb-1 text-2xl">{{ $method['emoji'] }}</span>
                                <span class="text-xs font-semibold text-gray-600 peer-checked:text-emerald-700">{{ $method['label'] }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div id="paymentInstructionBox" class="mt-4 hidden rounded-xl bg-blue-50 border border-blue-200 p-4 text-sm text-blue-800">
                    <p class="font-bold mb-1"><i class="fa-solid fa-circle-info mr-1"></i> Instruksi Pembayaran:</p>
                    <p id="paymentInstructionText" class="font-mono bg-white px-3 py-2 rounded-lg border border-blue-100 mt-2 text-base"></p>
                </div>

                <button type="submit"
                    class="mt-6 w-full rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 py-3 text-sm font-bold text-white shadow-lg transition hover:from-emerald-600 hover:to-teal-600 hover:shadow-xl active:scale-95">
                    <i class="fa-solid fa-lock mr-2"></i> Konfirmasi & Bayar
                </button>
                <p class="mt-3 text-center text-xs text-gray-400">
                    <i class="fa-solid fa-shield-halved mr-1"></i> Transaksi aman & terenkripsi
                </p>
            </form>
        </div>
    </div>

    {{-- ── JS ── --}}
    <script>
        function openPayModal(id, title, amount) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalAmount').textContent = amount;
            document.getElementById('payForm').action = '/siswa/tagihan/' + id + '/bayar';
            const modal = document.getElementById('payModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closePayModal() {
            const modal = document.getElementById('payModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        // ESC key closes modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closePayModal();
        });

        // Show payment instructions on select
        document.querySelectorAll('.payment-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                const box = document.getElementById('paymentInstructionBox');
                const text = document.getElementById('paymentInstructionText');
                text.textContent = this.dataset.instruction;
                box.classList.remove('hidden');
            });
        });
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Tracer Study Alumni
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-800 via-slate-900 to-slate-800 py-8 px-4">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="max-w-7xl mx-auto mb-6">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-green-500/20 border border-green-400/40 backdrop-blur-md text-green-200 shadow-lg">
                    <i class="fa-solid fa-circle-check text-green-400 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="max-w-7xl mx-auto mb-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-violet-600 via-purple-600 to-indigo-700 p-8 shadow-2xl">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(ellipse at 10% 50%, white 0%, transparent 70%), radial-gradient(ellipse at 90% 10%, white 0%, transparent 70%);"></div>
                <div class="absolute bottom-0 right-8 opacity-10">
                    <i class="fa-solid fa-chart-pie" style="font-size: 9rem; color: white;"></i>
                </div>
                <div class="relative z-10 flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center shadow-lg">
                        <i class="fa-solid fa-users-line text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white tracking-tight">Data Tracer Study Alumni</h1>
                        <p class="text-purple-200 mt-1 text-base">Rekap data alumni dan status karir mereka setelah lulus</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto space-y-8">

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                {{-- Total --}}
                <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-xl p-5 flex flex-col items-center text-center hover:bg-white/15 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mb-3 shadow">
                        <i class="fa-solid fa-users text-white text-xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ $stats['total'] }}</p>
                    <p class="text-white/60 text-xs mt-1 font-medium">Total Alumni</p>
                </div>

                {{-- Bekerja --}}
                <div class="rounded-2xl bg-blue-500/20 backdrop-blur-xl border border-blue-400/30 shadow-xl p-5 flex flex-col items-center text-center hover:bg-blue-500/30 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-blue-400/30 flex items-center justify-center mb-3 shadow">
                        <i class="fa-solid fa-briefcase text-blue-300 text-xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-blue-200">{{ $stats['bekerja'] }}</p>
                    <p class="text-blue-300/70 text-xs mt-1 font-medium">Bekerja</p>
                </div>

                {{-- Wirausaha --}}
                <div class="rounded-2xl bg-amber-500/20 backdrop-blur-xl border border-amber-400/30 shadow-xl p-5 flex flex-col items-center text-center hover:bg-amber-500/30 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-400/30 flex items-center justify-center mb-3 shadow">
                        <i class="fa-solid fa-store text-amber-300 text-xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-amber-200">{{ $stats['wirausaha'] }}</p>
                    <p class="text-amber-300/70 text-xs mt-1 font-medium">Wirausaha</p>
                </div>

                {{-- Lanjut Studi --}}
                <div class="rounded-2xl bg-green-500/20 backdrop-blur-xl border border-green-400/30 shadow-xl p-5 flex flex-col items-center text-center hover:bg-green-500/30 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-green-400/30 flex items-center justify-center mb-3 shadow">
                        <i class="fa-solid fa-graduation-cap text-green-300 text-xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-green-200">{{ $stats['lanjut_studi'] }}</p>
                    <p class="text-green-300/70 text-xs mt-1 font-medium">Lanjut Studi</p>
                </div>

                {{-- Mencari Kerja --}}
                <div class="rounded-2xl bg-red-500/20 backdrop-blur-xl border border-red-400/30 shadow-xl p-5 flex flex-col items-center text-center hover:bg-red-500/30 transition-all col-span-2 md:col-span-1">
                    <div class="w-12 h-12 rounded-xl bg-red-400/30 flex items-center justify-center mb-3 shadow">
                        <i class="fa-solid fa-magnifying-glass text-red-300 text-xl"></i>
                    </div>
                    <p class="text-3xl font-bold text-red-200">{{ $stats['mencari_kerja'] }}</p>
                    <p class="text-red-300/70 text-xs mt-1 font-medium">Mencari Kerja</p>
                </div>
            </div>

            {{-- Progress Bar Visualization --}}
            @if($stats['total'] > 0)
            <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-xl p-6">
                <h3 class="text-white font-bold text-base mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-chart-bar text-purple-400"></i>
                    Distribusi Status Alumni
                </h3>
                <div class="space-y-4">
                    @php
                        $distributions = [
                            ['label' => 'Bekerja',         'key' => 'bekerja',      'color' => 'bg-blue-400',   'bg' => 'bg-blue-400/20',   'text' => 'text-blue-300'],
                            ['label' => 'Wirausaha',       'key' => 'wirausaha',    'color' => 'bg-amber-400',  'bg' => 'bg-amber-400/20',  'text' => 'text-amber-300'],
                            ['label' => 'Lanjut Studi',   'key' => 'lanjut_studi', 'color' => 'bg-green-400',  'bg' => 'bg-green-400/20',  'text' => 'text-green-300'],
                            ['label' => 'Mencari Kerja',  'key' => 'mencari_kerja','color' => 'bg-red-400',    'bg' => 'bg-red-400/20',    'text' => 'text-red-300'],
                        ];
                    @endphp
                    @foreach($distributions as $d)
                        @php $pct = $stats['total'] > 0 ? round(($stats[$d['key']] / $stats['total']) * 100) : 0; @endphp
                        <div class="flex items-center gap-4">
                            <div class="w-28 text-right">
                                <span class="text-sm {{ $d['text'] }} font-medium">{{ $d['label'] }}</span>
                            </div>
                            <div class="flex-1 {{ $d['bg'] }} rounded-full h-4 overflow-hidden">
                                <div class="{{ $d['color'] }} h-4 rounded-full transition-all duration-700" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="w-16 flex items-center gap-1">
                                <span class="text-white font-bold text-sm">{{ $stats[$d['key']] }}</span>
                                <span class="text-white/40 text-xs">({{ $pct }}%)</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Table --}}
            <div class="rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-xl overflow-hidden">
                <div class="p-6 border-b border-white/10 flex items-center justify-between">
                    <h3 class="text-white font-bold text-base flex items-center gap-2">
                        <i class="fa-solid fa-table-list text-purple-400"></i>
                        Daftar Alumni
                    </h3>
                    <span class="text-white/50 text-sm">{{ $tracers->count() }} data</span>
                </div>

                @if($tracers->isEmpty())
                    <div class="p-12 flex flex-col items-center gap-4 text-center">
                        <div class="w-20 h-20 rounded-full bg-white/10 flex items-center justify-center">
                            <i class="fa-solid fa-database text-white/30 text-3xl"></i>
                        </div>
                        <div>
                            <p class="text-white/70 font-semibold text-lg">Belum Ada Data</p>
                            <p class="text-white/40 text-sm mt-1">Data tracer study alumni akan tampil di sini</p>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-white/10">
                                    <th class="text-left py-3.5 px-5 text-white/50 font-semibold text-xs uppercase tracking-wider">No</th>
                                    <th class="text-left py-3.5 px-5 text-white/50 font-semibold text-xs uppercase tracking-wider">Nama Alumni</th>
                                    <th class="text-left py-3.5 px-5 text-white/50 font-semibold text-xs uppercase tracking-wider">Tahun Lulus</th>
                                    <th class="text-left py-3.5 px-5 text-white/50 font-semibold text-xs uppercase tracking-wider">Status</th>
                                    <th class="text-left py-3.5 px-5 text-white/50 font-semibold text-xs uppercase tracking-wider">Perusahaan/Institusi</th>
                                    <th class="text-left py-3.5 px-5 text-white/50 font-semibold text-xs uppercase tracking-wider">Jabatan</th>
                                    <th class="text-left py-3.5 px-5 text-white/50 font-semibold text-xs uppercase tracking-wider">Pendapatan/Bulan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach($tracers as $i => $tracer)
                                    <tr class="hover:bg-white/5 transition-colors">
                                        <td class="py-3.5 px-5 text-white/50">{{ $i + 1 }}</td>
                                        <td class="py-3.5 px-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center flex-shrink-0 shadow text-xs font-bold text-white">
                                                    {{ strtoupper(substr($tracer->user?->name ?? '?', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="text-white font-medium">{{ $tracer->user?->name ?? '-' }}</p>
                                                    <p class="text-white/40 text-xs">{{ $tracer->user?->email ?? '' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-5 text-white/80">{{ $tracer->graduation_year }}</td>
                                        <td class="py-3.5 px-5">
                                            @php
                                                $statusConfig = [
                                                    'bekerja'       => ['label' => 'Bekerja',          'class' => 'bg-blue-400/20 text-blue-300 border-blue-400/40',   'icon' => 'fa-briefcase'],
                                                    'wirausaha'     => ['label' => 'Wirausaha',         'class' => 'bg-amber-400/20 text-amber-300 border-amber-400/40', 'icon' => 'fa-store'],
                                                    'lanjut studi'  => ['label' => 'Lanjut Studi',      'class' => 'bg-green-400/20 text-green-300 border-green-400/40', 'icon' => 'fa-graduation-cap'],
                                                    'mencari kerja' => ['label' => 'Mencari Kerja',     'class' => 'bg-red-400/20 text-red-300 border-red-400/40',       'icon' => 'fa-magnifying-glass'],
                                                ];
                                                $sc = $statusConfig[$tracer->current_status] ?? ['label' => $tracer->current_status, 'class' => 'bg-white/10 text-white/60 border-white/20', 'icon' => 'fa-circle'];
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $sc['class'] }}">
                                                <i class="fa-solid {{ $sc['icon'] }} text-xs"></i>
                                                {{ $sc['label'] }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-white/70">{{ $tracer->company_name ?: '-' }}</td>
                                        <td class="py-3.5 px-5 text-white/70">{{ $tracer->position ?: '-' }}</td>
                                        <td class="py-3.5 px-5 text-white/70">
                                            @if($tracer->income)
                                                <span class="text-green-300 font-medium">Rp {{ number_format($tracer->income, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-white/30 italic">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

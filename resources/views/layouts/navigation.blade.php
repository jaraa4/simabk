<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-xl border-b border-sky-100 shadow-sm sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center mr-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-sky-500 to-blue-600 rounded-xl flex items-center justify-center shadow-md">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <span class="font-black text-sky-900 text-lg tracking-tight hidden sm:block">SIMABK</span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden md:flex items-center gap-1">
                    @auth
                        @if(auth()->user()->role === 'siswa')
                            <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"><i class="fas fa-home mr-1.5"></i>Dashboard</a>
                            <a href="{{ route('siswa.counseling.index') }}" class="nav-link {{ request()->routeIs('siswa.counseling.*') ? 'active' : '' }}"><i class="fas fa-comments mr-1.5 text-violet-500"></i>E-Counseling</a>
                            <a href="{{ route('siswa.tugas.index') }}" class="nav-link {{ request()->routeIs('siswa.tugas.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list mr-1.5 text-sky-500"></i>Tugas</a>
                            <a href="{{ route('siswa.tagihan.index') }}" class="nav-link {{ request()->routeIs('siswa.tagihan.*') ? 'active' : '' }}"><i class="fas fa-credit-card mr-1.5 text-sky-500"></i>Tagihan</a>
                            <a href="{{ route('siswa.pengaduan.index') }}" class="nav-link {{ request()->routeIs('siswa.pengaduan.*') ? 'active' : '' }}"><i class="fas fa-tools mr-1.5 text-orange-500"></i>Pengaduan</a>
                        @elseif(auth()->user()->role === 'guru')
                            @php
                                $pendingCounselingCount = \App\Models\CounselingSession::where('guru_id', auth()->id())->where('status', 'pending')->count();
                            @endphp
                            <a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}"><i class="fas fa-home mr-1.5"></i>Dashboard</a>
                            <a href="{{ route('guru.counseling.index') }}" class="nav-link {{ request()->routeIs('guru.counseling.*') ? 'active' : '' }}">
                                <i class="fas fa-user-friends mr-1.5 text-indigo-500"></i>Konseling
                                @if($pendingCounselingCount > 0)
                                    <span class="ml-1.5 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $pendingCounselingCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('guru.tugas.index') }}" class="nav-link {{ request()->routeIs('guru.tugas.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list mr-1.5 text-violet-500"></i>Tugas</a>
                            <a href="{{ route('guru.pengaduan.index') }}" class="nav-link {{ request()->routeIs('guru.pengaduan.*') ? 'active' : '' }}"><i class="fas fa-tools mr-1.5 text-orange-500"></i>Pengaduan</a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home mr-1.5"></i>Dashboard</a>
                            <a href="{{ route('admin.tagihan.index') }}" class="nav-link {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}"><i class="fas fa-file-invoice-dollar mr-1.5 text-sky-500"></i>Tagihan</a>
                            <a href="{{ route('admin.pengaduan.index') }}" class="nav-link {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}"><i class="fas fa-tools mr-1.5 text-orange-500"></i>Pengaduan</a>
                            <a href="{{ route('admin.tracer.index') }}" class="nav-link {{ request()->routeIs('admin.tracer.*') ? 'active' : '' }}"><i class="fas fa-user-graduate mr-1.5 text-amber-500"></i>Tracer Study</a>
                        @elseif(auth()->user()->role === 'alumni')
                            <a href="{{ route('alumni.dashboard') }}" class="nav-link {{ request()->routeIs('alumni.*') ? 'active' : '' }}"><i class="fas fa-user-graduate mr-1.5 text-amber-500"></i>Portal Alumni</a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right side: User menu -->
            <div class="flex items-center gap-3">
                @auth
                    <!-- Role Badge -->
                    <div class="hidden sm:block">
                        @php
                            $roleColors = [
                                'admin' => 'bg-red-100 text-red-700 border-red-200',
                                'guru'  => 'bg-sky-100 text-sky-700 border-sky-200',
                                'siswa' => 'bg-blue-100 text-blue-700 border-blue-200',
                                'alumni'=> 'bg-amber-100 text-amber-700 border-amber-200',
                            ];
                            $rc = $roleColors[auth()->user()->role] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="text-xs font-bold px-2.5 py-1 rounded-lg border {{ $rc }} uppercase tracking-wider">{{ auth()->user()->role }}</span>
                    </div>

                    <!-- User Dropdown -->
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-sky-50 transition-colors duration-200 border border-transparent hover:border-sky-200">
                                <div class="w-8 h-8 bg-gradient-to-br from-sky-400 to-blue-600 rounded-lg flex items-center justify-center text-white text-sm font-black shadow-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="hidden sm:block text-left">
                                    <div class="text-sm font-bold text-gray-800 leading-tight">{{ Str::limit(auth()->user()->name, 16) }}</div>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400 hidden sm:block"></i>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="font-bold text-gray-800 text-sm">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                            </div>
                            <x-dropdown-link :href="route('profile.edit')">
                                <i class="fas fa-user-circle mr-2 text-gray-400"></i>{{ __('Profile') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="fas fa-sign-out-alt mr-2 text-gray-400"></i>{{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                <!-- Mobile Hamburger -->
                <button @click="open = !open" class="md:hidden inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-sky-600 hover:bg-sky-50 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden border-t border-sky-100 bg-white/95 backdrop-blur-md">
        <div class="pt-2 pb-3 space-y-1 px-4">
            @auth
                @if(auth()->user()->role === 'siswa')
                    <a href="{{ route('siswa.dashboard') }}" class="mobile-nav-link"><i class="fas fa-home mr-2"></i>Dashboard</a>
                    <a href="{{ route('siswa.counseling.index') }}" class="mobile-nav-link"><i class="fas fa-comments mr-2 text-violet-500"></i>E-Counseling</a>
                    <a href="{{ route('siswa.tugas.index') }}" class="mobile-nav-link"><i class="fas fa-clipboard-list mr-2 text-sky-500"></i>Tugas</a>
                    <a href="{{ route('siswa.tagihan.index') }}" class="mobile-nav-link"><i class="fas fa-credit-card mr-2 text-sky-500"></i>Tagihan</a>
                    <a href="{{ route('siswa.pengaduan.index') }}" class="mobile-nav-link"><i class="fas fa-tools mr-2 text-orange-500"></i>Pengaduan</a>
                @elseif(auth()->user()->role === 'guru')
                    @php
                        $pendingCounselingCount = \App\Models\CounselingSession::where('guru_id', auth()->id())->where('status', 'pending')->count();
                    @endphp
                    <a href="{{ route('guru.dashboard') }}" class="mobile-nav-link"><i class="fas fa-home mr-2"></i>Dashboard</a>
                    <a href="{{ route('guru.counseling.index') }}" class="mobile-nav-link flex items-center justify-between">
                        <div><i class="fas fa-user-friends mr-2 text-indigo-500"></i>Konseling</div>
                        @if($pendingCounselingCount > 0)
                            <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $pendingCounselingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('guru.tugas.index') }}" class="mobile-nav-link"><i class="fas fa-clipboard-list mr-2 text-violet-500"></i>Tugas</a>
                    <a href="{{ route('guru.pengaduan.index') }}" class="mobile-nav-link"><i class="fas fa-tools mr-2 text-orange-500"></i>Pengaduan</a>
                @elseif(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link"><i class="fas fa-home mr-2"></i>Dashboard</a>
                    <a href="{{ route('admin.tagihan.index') }}" class="mobile-nav-link"><i class="fas fa-file-invoice-dollar mr-2 text-sky-500"></i>Tagihan</a>
                    <a href="{{ route('admin.pengaduan.index') }}" class="mobile-nav-link"><i class="fas fa-tools mr-2 text-orange-500"></i>Pengaduan</a>
                    <a href="{{ route('admin.tracer.index') }}" class="mobile-nav-link"><i class="fas fa-user-graduate mr-2 text-amber-500"></i>Tracer Study</a>
                @elseif(auth()->user()->role === 'alumni')
                    <a href="{{ route('alumni.dashboard') }}" class="mobile-nav-link"><i class="fas fa-user-graduate mr-2 text-amber-500"></i>Portal Alumni</a>
                @endif
            @endauth
        </div>
        @auth
        <div class="pt-4 pb-1 border-t border-sky-100 px-4">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-gradient-to-br from-sky-400 to-blue-600 rounded-xl flex items-center justify-center text-white font-black">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-bold text-gray-800">{{ auth()->user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="mobile-nav-link"><i class="fas fa-user-circle mr-2"></i>Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left mobile-nav-link text-red-600"><i class="fas fa-sign-out-alt mr-2"></i>Log Out</button>
            </form>
        </div>
        @endauth
    </div>
</nav>

<style>
.nav-link {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.85rem;
    border-radius: 0.75rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: #4b5563;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.nav-link:hover {
    background-color: #f0f9ff;
    color: #0369a1;
}
.nav-link.active {
    background-color: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
}
.mobile-nav-link {
    display: flex;
    align-items: center;
    padding: 0.6rem 0.75rem;
    border-radius: 0.75rem;
    font-size: 0.9rem;
    font-weight: 600;
    color: #374151;
    transition: all 0.15s ease;
    width: 100%;
    margin-bottom: 2px;
}
.mobile-nav-link:hover {
    background-color: #f0f9ff;
    color: #0369a1;
}
</style>

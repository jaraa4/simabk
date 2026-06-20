<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIMABK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sky-pattern {
            background-color: #f0f9ff;
            background-image: radial-gradient(#bae6fd 1px, transparent 1px);
            background-size: 32px 32px;
        }
        @keyframes blob {
            0%   { transform: translate(0px, 0px) scale(1); }
            33%  { transform: translate(30px, -50px) scale(1.1); }
            66%  { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 10s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .animate-float { animation: float 4s ease-in-out infinite; }
    </style>
</head>
<body class="antialiased sky-pattern min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Animated BG Blobs -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-50">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-sky-300/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[20%] -right-[10%] w-96 h-96 rounded-full bg-blue-300/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-96 h-96 rounded-full bg-cyan-200/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-4xl w-full flex flex-col md:flex-row bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-sky-200/50 overflow-hidden border border-white/60 relative z-10">
        
        <!-- Left Side Branding -->
        <div class="md:w-5/12 bg-gradient-to-br from-sky-700 via-sky-600 to-blue-700 p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-15"></div>
            <div class="absolute -top-24 -left-24 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-sky-400/30 rounded-full blur-3xl"></div>
            
            <!-- Floating Icon -->
            <div class="absolute top-1/2 right-6 -translate-y-1/2 opacity-10 text-[10rem] leading-none pointer-events-none animate-float select-none">🎓</div>

            <div class="relative z-10">
                <a href="/" class="flex items-center gap-3 mb-12 hover:opacity-85 transition group">
                    <div class="bg-white text-sky-700 p-2.5 rounded-xl shadow-md transition-transform group-hover:scale-105">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight block">SIMABK</span>
                </a>
                
                <h2 class="text-3xl font-black mb-4 leading-tight drop-shadow-md">Selamat Datang Kembali!</h2>
                <p class="text-white/80 leading-relaxed mb-8 font-medium">
                    Portal sistem informasi akademik terpadu. Masuk untuk mengakses kelas, jadwal, dan fitur unggulan lainnya.
                </p>

                <!-- Feature pills -->
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-sm text-white/80">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-[10px]"></i></div>
                        Presensi & Jadwal Belajar
                    </div>
                    <div class="flex items-center gap-2 text-sm text-white/80">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-[10px]"></i></div>
                        Kuis Online & Materi Digital
                    </div>
                    <div class="flex items-center gap-2 text-sm text-white/80">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-[10px]"></i></div>
                        E-Counseling & Pengaduan
                    </div>
                </div>
            </div>
            
            <div class="relative z-10 text-sm text-white/60 font-semibold mt-8">
                &copy; {{ date('Y') }} SIMABK
            </div>
        </div>

        <!-- Right Side Form -->
        <div class="md:w-7/12 p-8 md:p-12 relative flex flex-col justify-center">
            
            <!-- STEP 1: PILIH PERAN -->
            <div id="step-role" class="transition-all duration-500 ease-in-out block">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-black text-gray-800 tracking-tight">Pilih Akses Masuk</h3>
                    <p class="text-gray-500 mt-2 font-medium">Masuk sesuai dengan peran Anda di sekolah</p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Kartu Guru -->
                    <button onclick="pilihPeran('guru')" class="group bg-sky-50/50 border-2 border-sky-100 rounded-[2rem] p-8 hover:border-sky-400 hover:bg-white hover:shadow-2xl hover:shadow-sky-100 hover:-translate-y-1.5 transition-all duration-500 flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-sky-100 rounded-[1.25rem] flex items-center justify-center text-sky-600 text-3xl mb-5 group-hover:bg-gradient-to-r group-hover:from-sky-500 group-hover:to-blue-600 group-hover:text-white transition-all duration-500 group-hover:scale-105 group-hover:shadow-lg group-hover:shadow-sky-300/40">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">Guru / Staf</h4>
                        <p class="text-xs font-semibold text-gray-400 mt-2 leading-relaxed">Kelola kelas, absen, dan nilai siswa</p>
                    </button>
                    
                    <!-- Kartu Siswa -->
                    <button onclick="pilihPeran('siswa')" class="group bg-blue-50/50 border-2 border-blue-100 rounded-[2rem] p-8 hover:border-blue-400 hover:bg-white hover:shadow-2xl hover:shadow-blue-100 hover:-translate-y-1.5 transition-all duration-500 flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-[1.25rem] flex items-center justify-center text-blue-600 text-3xl mb-5 group-hover:bg-gradient-to-r group-hover:from-blue-500 group-hover:to-sky-500 group-hover:text-white transition-all duration-500 group-hover:scale-105 group-hover:shadow-lg group-hover:shadow-blue-300/40">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">Siswa</h4>
                        <p class="text-xs font-semibold text-gray-400 mt-2 leading-relaxed">Akses materi, tugas, kuis & presensi</p>
                    </button>
                </div>
            </div>

            <!-- STEP 2: FORM LOGIN -->
            <div id="step-form" class="transition-all duration-500 ease-in-out hidden opacity-0 translate-x-10">
                <button onclick="kembaliPilihPeran()" class="text-gray-400 hover:text-sky-600 transition mb-6 flex items-center gap-2 font-bold text-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
                
                <div class="mb-8">
                    <h3 class="text-2xl font-black text-gray-800 tracking-tight" id="loginTitle">Masuk sebagai ...</h3>
                    <p class="text-gray-500 mt-2 font-medium">Masukkan kredensial Anda untuk melanjutkan</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" id="role_type" name="role_type" value="">

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-sky-400"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-sky-100 focus:border-sky-500 focus:ring focus:ring-sky-200/50 bg-sky-50/50 focus:bg-white transition-all duration-300 text-gray-800 placeholder-gray-400"
                                placeholder="nama@email.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-sky-600 hover:text-sky-800 hover:underline">Lupa Password?</a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-sky-400"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-sky-100 focus:border-sky-500 focus:ring focus:ring-sky-200/50 bg-sky-50/50 focus:bg-white transition-all duration-300 text-gray-800"
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-sky-300 text-sky-600 shadow-sm focus:ring-sky-200 w-4 h-4 cursor-pointer">
                        <label for="remember_me" class="ml-2 text-sm text-gray-500 font-semibold cursor-pointer">Ingat saya</label>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-blue-700 hover:to-sky-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-sky-400/30 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 cursor-pointer">
                        Masuk Sekarang <i class="fas fa-sign-in-alt"></i>
                    </button>
                </form>
            </div>
            
        </div>
    </div>

    <script>
        const stepRole = document.getElementById('step-role');
        const stepForm = document.getElementById('step-form');
        const loginTitle = document.getElementById('loginTitle');
        const roleTypeInput = document.getElementById('role_type');

        function pilihPeran(peran) {
            stepRole.style.opacity = '0';
            stepRole.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                stepRole.classList.add('hidden');
                if (peran === 'guru') {
                    loginTitle.innerHTML = 'Masuk sebagai <span class="text-sky-600">Guru</span>';
                    roleTypeInput.value = 'guru';
                } else {
                    loginTitle.innerHTML = 'Masuk sebagai <span class="text-blue-600">Siswa</span>';
                    roleTypeInput.value = 'siswa';
                }
                stepForm.classList.remove('hidden');
                void stepForm.offsetWidth;
                stepForm.style.opacity = '1';
                stepForm.style.transform = 'translateX(0)';
            }, 300);
        }

        function kembaliPilihPeran() {
            stepForm.style.opacity = '0';
            stepForm.style.transform = 'translateX(20px)';
            setTimeout(() => {
                stepForm.classList.add('hidden');
                stepRole.classList.remove('hidden');
                void stepRole.offsetWidth;
                stepRole.style.opacity = '1';
                stepRole.style.transform = 'translateX(0)';
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', () => {
            @if($errors->any())
                stepRole.classList.add('hidden');
                stepForm.classList.remove('hidden');
                stepForm.style.opacity = '1';
                stepForm.style.transform = 'translateX(0)';
                loginTitle.innerHTML = 'Silakan coba lagi';
            @endif
        });
    </script>
</body>
</html>

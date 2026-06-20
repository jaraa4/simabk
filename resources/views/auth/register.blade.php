<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - SMK Farmako Medika Plus Bogor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-pattern {
            background-color: #f0fdf4;
            background-image: radial-gradient(#86efac 1px, transparent 1px);
            background-size: 32px 32px;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 10s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</head>
<body class="antialiased hero-pattern min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Animated BG Blobs -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-45">
        <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-primary/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[20%] -right-[10%] w-96 h-96 rounded-full bg-green-300/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-96 h-96 rounded-full bg-emerald-200/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-5xl w-full flex flex-col md:flex-row bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl overflow-hidden border border-white/60 relative z-10 my-8">
        
        <!-- Left Side Branding -->
        <div class="md:w-5/12 bg-gradient-to-br from-primary-dark via-green-700 to-emerald-800 p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-15"></div>
            <div class="absolute -top-24 -left-24 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-primary/30 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <a href="/" class="flex items-center gap-3 mb-12 hover:opacity-85 transition group">
                    <div class="bg-white text-primary-dark p-2.5 rounded-xl shadow-md transition-transform group-hover:scale-105">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <span class="font-extrabold text-2xl tracking-tight block">SIMABK</span>
                </a>
                
                <h2 class="text-3xl font-black mb-4 leading-tight drop-shadow-md">Bergabunglah Bersama Kami!</h2>
                <p class="text-white/80 leading-relaxed mb-8 font-medium">
                    Buat akun baru untuk mengakses portal sistem informasi akademik terpadu SMK Farmako Medika Plus Bogor.
                </p>
            </div>
            
            <div class="relative z-10 text-sm text-white/60 font-semibold hidden md:block">
                &copy; {{ date('Y') }} SMK Farmako Medika Plus
            </div>
        </div>

        <!-- Right Side Form -->
        <div class="md:w-7/12 p-8 md:p-12 relative flex flex-col justify-center">
            
            <div class="mb-8">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Pendaftaran Siswa Baru</h3>
                <p class="text-gray-500 mt-2 font-medium">Lengkapi form di bawah ini untuk membuat akun Anda</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:border-primary-dark focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition-all duration-300">
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- NIK / NISN -->
                    <div>
                        <label for="nik_nisn" class="block text-sm font-semibold text-gray-700 mb-2">NIK / NISN</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input id="nik_nisn" type="text" name="nik_nisn" value="{{ old('nik_nisn') }}" required autocomplete="nik_nisn" class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:border-primary-dark focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition-all duration-300">
                        </div>
                        <x-input-error :messages="$errors->get('nik_nisn')" class="mt-2" />
                    </div>
                </div>

                <!-- Program Studi / Jurusan -->
                <div>
                    <label for="program_studi" class="block text-sm font-semibold text-gray-700 mb-2">Program Studi / Jurusan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-layer-group text-gray-400"></i>
                        </div>
                        <select id="program_studi" name="program_studi" required class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:border-primary-dark focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition-all duration-300 appearance-none">
                            <option value="">-- Pilih Jurusan / Program --</option>
                            <option value="Farmasi Klinis & Komunitas" {{ old('program_studi') == 'Farmasi Klinis & Komunitas' ? 'selected' : '' }}>Farmasi Klinis & Komunitas</option>
                            <option value="Asisten Keperawatan" {{ old('program_studi') == 'Asisten Keperawatan' ? 'selected' : '' }}>Asisten Keperawatan</option>
                            <option value="Teknologi Laboratorium Medik" {{ old('program_studi') == 'Teknologi Laboratorium Medik' ? 'selected' : '' }}>Teknologi Laboratorium Medik</option>
                            <option value="Rekayasa Perangkat Lunak" {{ old('program_studi') == 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer & Jaringan" {{ old('program_studi') == 'Teknik Komputer & Jaringan' ? 'selected' : '' }}>Teknik Komputer & Jaringan</option>
                            <option value="Umum" {{ old('program_studi') == 'Umum' ? 'selected' : '' }}>Umum / Lainnya</option>
                        </select>
                    </div>
                    <x-input-error :messages="$errors->get('program_studi')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:border-primary-dark focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition-all duration-300">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:border-primary-dark focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition-all duration-300">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-gray-200 focus:border-primary-dark focus:ring focus:ring-primary/20 bg-gray-50 focus:bg-white transition-all duration-300">
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-primary-dark to-green-600 hover:from-green-700 hover:to-primary-dark text-white font-bold py-3.5 rounded-xl shadow-lg shadow-primary-dark/20 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2 mt-4">
                    Daftar Sekarang <i class="fas fa-user-plus"></i>
                </button>
                
                <div class="text-center mt-6">
                    <p class="text-sm text-gray-600 font-medium">Sudah memiliki akun? 
                        <a href="{{ route('login') }}" class="font-bold text-primary-dark hover:underline hover:text-green-600 transition-colors">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SIMABK - Portal Akademik</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body { font-family: 'Inter', sans-serif; }
            .hero-bg {
                background-color: #f0f9ff;
                background-image: radial-gradient(#bae6fd 1px, transparent 1px);
                background-size: 32px 32px;
            }
            .glass-nav {
                background: rgba(240, 249, 255, 0.88);
                backdrop-filter: blur(16px);
                border-bottom: 1px solid rgba(125, 211, 252, 0.3);
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(186, 230, 253, 0.4);
            }
            .animation-delay-2000 { animation-delay: 2s; }
            .animation-delay-4000 { animation-delay: 4s; }
            @keyframes blob {
                0%   { transform: translate(0px, 0px) scale(1); }
                33%  { transform: translate(30px, -50px) scale(1.1); }
                66%  { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
            .animate-blob { animation: blob 10s infinite; }
            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-10px) rotate(2deg); }
            }
            .animate-float { animation: float 5s ease-in-out infinite; }
        </style>
    </head>
    <body class="antialiased text-gray-800 hero-bg min-h-screen flex flex-col selection:bg-sky-200 selection:text-sky-900">

        <!-- Background Blobs -->
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
            <div class="absolute -top-32 -left-32 w-[500px] h-[500px] rounded-full bg-sky-300/50 mix-blend-multiply filter blur-3xl animate-blob"></div>
            <div class="absolute top-1/3 -right-32 w-[500px] h-[500px] rounded-full bg-blue-300/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] rounded-full bg-cyan-200/50 mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
        </div>

        <!-- Navigation -->
        <nav class="glass-nav fixed w-full top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center gap-3">
                        <div class="bg-gradient-to-br from-sky-500 to-blue-600 text-white p-2.5 rounded-xl shadow-lg shadow-sky-300/40">
                            <i class="fas fa-graduation-cap text-2xl"></i>
                        </div>
                        <div>
                            <span class="font-bold text-2xl text-sky-900 tracking-tight block">SIMABK</span>
                            <span class="text-xs text-sky-600 font-semibold hidden sm:block">Portal Akademik Digital</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 sm:space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="font-semibold text-sky-700 hover:text-sky-900 transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="font-semibold text-sky-700 hover:text-sky-900 transition">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-sky-600 to-blue-600 hover:from-blue-700 hover:to-sky-700 text-white font-semibold py-2.5 px-6 rounded-full shadow-lg shadow-sky-400/30 transition transform hover:-translate-y-0.5">Daftar</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-grow flex items-center justify-center relative pt-28 pb-16 lg:pt-36 lg:pb-24 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-16">
                    
                    <div class="lg:w-1/2 space-y-8 text-center lg:text-left">
                        <!-- Badge -->
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-100 text-sky-700 font-semibold text-sm border border-sky-200 shadow-sm">
                            <span class="relative flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-500 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-600"></span>
                            </span>
                            Sekolah Menengah Kejuruan Reguler
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl tracking-tight font-extrabold text-sky-900 leading-tight">
                            Pendidikan Kejuruan <br class="hidden sm:block" />
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-500 to-blue-600">Berkualitas</span>
                        </h1>

                        <p class="text-base sm:text-lg text-sky-800/70 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                            Selamat datang di Portal SIMABK. Kami mendidik siswa menjadi tenaga profesional di bidang Farmasi, Keperawatan, Teknologi Komputer, dan Teknologi Laboratorium Medik.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 pt-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="rounded-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-blue-700 hover:to-sky-700 text-white px-8 py-3.5 text-lg font-semibold transition transform hover:-translate-y-1 shadow-xl shadow-sky-400/30 flex items-center justify-center gap-2">
                                    Ke Dashboard <i class="fas fa-arrow-right text-sm"></i>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full bg-gradient-to-r from-sky-600 to-blue-600 hover:from-blue-700 hover:to-sky-700 text-white px-8 py-3.5 text-lg font-semibold transition transform hover:-translate-y-1 shadow-xl shadow-sky-400/30 flex items-center justify-center gap-2">
                                    Mulai Belajar <i class="fas fa-arrow-right text-sm"></i>
                                </a>
                                <a href="#tentang" class="rounded-full bg-white text-sky-700 hover:bg-sky-50 border-2 border-sky-200 px-8 py-3.5 text-lg font-semibold transition shadow-sm hover:shadow-md flex items-center justify-center">
                                    Pelajari Lebih Lanjut
                                </a>
                            @endauth
                        </div>

                        <!-- Stats row -->
                        <div class="flex gap-8 justify-center lg:justify-start pt-2">
                            <div class="text-center lg:text-left">
                                <p class="text-2xl font-black text-sky-700">5K+</p>
                                <p class="text-xs text-sky-600 font-medium">Siswa Aktif</p>
                            </div>
                            <div class="w-px bg-sky-200"></div>
                            <div class="text-center lg:text-left">
                                <p class="text-2xl font-black text-sky-700">4</p>
                                <p class="text-xs text-sky-600 font-medium">Program Keahlian</p>
                            </div>
                            <div class="w-px bg-sky-200"></div>
                            <div class="text-center lg:text-left">
                                <p class="text-2xl font-black text-sky-700">A</p>
                                <p class="text-xs text-sky-600 font-medium">Akreditasi</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hero Image -->
                    <div class="lg:w-1/2 relative w-full max-w-lg mx-auto mt-12 lg:mt-0">
                        <div class="absolute top-0 -left-4 w-72 h-72 bg-sky-300 rounded-full mix-blend-multiply filter blur-2xl opacity-50 animate-blob"></div>
                        <div class="absolute top-0 -right-4 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-2xl opacity-50 animate-blob animation-delay-2000"></div>
                        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-cyan-200 rounded-full mix-blend-multiply filter blur-2xl opacity-50 animate-blob animation-delay-4000"></div>
                        
                        <div class="relative glass-card rounded-3xl p-4 shadow-2xl shadow-sky-200/60 transform transition hover:scale-[1.02] duration-500 animate-float">
                            <img src="{{ asset('image/smk.jpeg') }}" alt="Siswa SMK" class="w-full h-auto object-cover rounded-2xl shadow-inner">
                        </div>

                        <!-- Floating Badges -->
                        <div class="absolute -bottom-5 -left-5 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-3 border border-sky-100 hidden sm:flex">
                            <div class="bg-sky-100 p-2.5 rounded-xl text-sky-600">
                                <i class="fas fa-check-circle text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium">Terakreditasi</p>
                                <p class="font-bold text-sky-900 text-sm">Kemdikbudristek</p>
                            </div>
                        </div>
                        
                        <div class="absolute top-10 -right-5 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-3 border border-sky-100 hidden sm:flex">
                            <div class="bg-blue-100 p-2.5 rounded-xl text-blue-600">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sky-900 text-sm">5,000+ Siswa</p>
                                <p class="text-xs text-gray-400">Aktif belajar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Features Section -->
        <section id="tentang" class="bg-white/80 backdrop-blur-sm py-20 relative z-10">
            <div class="absolute inset-0 bg-gradient-to-b from-sky-50/50 to-white pointer-events-none h-40"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-sky-900 mb-4">Mengapa Memilih SIMABK?</h2>
                    <div class="w-20 h-1.5 bg-gradient-to-r from-sky-500 to-blue-600 mx-auto rounded-full mb-6"></div>
                    <p class="text-sky-700/70 max-w-2xl mx-auto text-lg">Sistem kami dirancang untuk mempermudah akses belajar terintegrasi bagi seluruh sivitas akademika.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white p-8 rounded-3xl border border-sky-100 shadow-lg shadow-sky-100/50 hover:shadow-xl hover:shadow-sky-200/60 hover:border-sky-300 hover:-translate-y-2 transition-all duration-300 group">
                        <div class="w-16 h-16 bg-sky-50 border border-sky-100 rounded-2xl flex items-center justify-center text-sky-600 text-2xl mb-6 group-hover:bg-gradient-to-br group-hover:from-sky-500 group-hover:to-blue-600 group-hover:text-white transition-all duration-300 shadow-sm">
                            <i class="fas fa-laptop-house"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 mb-3">Belajar Fleksibel</h3>
                        <p class="text-gray-500 leading-relaxed">Akses materi pelajaran dan tugas kapan saja dan di mana saja. Cocok bagi yang memiliki kesibukan namun tetap ingin meraih kompetensi.</p>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="bg-white p-8 rounded-3xl border border-sky-100 shadow-lg shadow-sky-100/50 hover:shadow-xl hover:shadow-sky-200/60 hover:border-sky-300 hover:-translate-y-2 transition-all duration-300 group">
                        <div class="w-16 h-16 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mb-6 group-hover:bg-gradient-to-br group-hover:from-blue-500 group-hover:to-sky-500 group-hover:text-white transition-all duration-300 shadow-sm">
                            <i class="fas fa-id-badge"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 mb-3">Presensi Pintar</h3>
                        <p class="text-gray-500 leading-relaxed">Absensi terintegrasi berbasis kamera untuk verifikasi kehadiran yang cepat, aman, dan akurat secara real-time.</p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="bg-white p-8 rounded-3xl border border-sky-100 shadow-lg shadow-sky-100/50 hover:shadow-xl hover:shadow-sky-200/60 hover:border-sky-300 hover:-translate-y-2 transition-all duration-300 group">
                        <div class="w-16 h-16 bg-cyan-50 border border-cyan-100 rounded-2xl flex items-center justify-center text-cyan-600 text-2xl mb-6 group-hover:bg-gradient-to-br group-hover:from-cyan-500 group-hover:to-blue-500 group-hover:text-white transition-all duration-300 shadow-sm">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 mb-3">Lulusan Kompeten</h3>
                        <p class="text-gray-500 leading-relaxed">Lulusan mendapatkan Ijazah Resmi SMK dan Sertifikat Kompetensi Profesional (BNSP) untuk bersaing di dunia kerja.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-sky-900 pt-16 pb-8 text-center border-t-4 border-sky-600 mt-auto relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-gradient-to-br from-sky-400 to-blue-500 text-white p-2.5 rounded-xl">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <span class="font-bold text-3xl text-white tracking-tight">SIMABK</span>
                </div>
                <p class="mb-8 max-w-md mx-auto text-sky-300/80 leading-relaxed">
                    Sistem Informasi Manajemen Belajar Mengajar Berbasis Kompetensi. Dipersembahkan untuk pendidikan kejuruan yang unggul dan modern.
                </p>
                <div class="flex space-x-6 mb-12">
                    <a href="https://www.facebook.com/share/18gBs1AJwZ/" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-sky-500 transition-colors"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/smkfarmakomedikaplus?igsh=bHNtY2JhNG9xYW5u" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-sky-500 transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com/@smkfarmakomedikaplus?si=Yacs-VDsVANjgbCV" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-sky-500 transition-colors"><i class="fab fa-youtube"></i></a>
                </div>
                <div class="w-full border-t border-white/10 pt-8 text-sm text-sky-400/60 flex flex-col md:flex-row justify-between items-center">
                    <p>&copy; {{ date('Y') }} SMK Farmako Medika Plus Bogor</p>
                    <p class="mt-2 md:mt-0 font-medium">Developed by Zahra Zaskia Aulia Putri</p>
                </div>
            </div>
        </footer>
    </body>
</html>

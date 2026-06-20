<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMABK') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Inter', sans-serif; }
            .hero-bg {
                background-color: #f0fdf4;
                background-image: radial-gradient(#86efac 1px, transparent 1px);
                background-size: 32px 32px;
            }
        </style>
    </head>
    <body class="antialiased text-gray-800 hero-bg min-h-screen flex flex-col justify-center items-center p-4">
        
        <!-- Animated Background Blobs -->
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-40">
            <div class="absolute -top-[10%] -left-[10%] w-96 h-96 rounded-full bg-primary/40 mix-blend-multiply filter blur-3xl animate-blob"></div>
            <div class="absolute top-[20%] -right-[10%] w-96 h-96 rounded-full bg-green-300/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-[10%] left-[20%] w-96 h-96 rounded-full bg-emerald-200/40 mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
        </div>

        <div class="w-full sm:max-w-md relative z-10 space-y-6">
            <div class="text-center">
                <a href="/" class="inline-flex flex-col items-center gap-2 group">
                    <div class="bg-primary-dark text-white p-3 rounded-2xl shadow-lg transition-transform duration-300 group-hover:scale-105">
                        <i class="fas fa-graduation-cap text-3xl"></i>
                    </div>
                    <span class="font-extrabold text-3xl text-text-dark tracking-tight block">SIMABK</span>
                </a>
            </div>

            <div class="w-full bg-white/80 backdrop-blur-xl border border-white/60 shadow-2xl rounded-[2.5rem] p-8 sm:p-10">
                {{ $slot }}
            </div>
        </div>

        <style>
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
    </body>
</html>

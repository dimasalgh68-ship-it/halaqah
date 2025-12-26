<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaqah - Monitoring Hafalan Quran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: #ffffff;
            color: #064e3b; /* dark green */
        }
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .gradient-text {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-green-gradient {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.1), 0 10px 10px -5px rgba(16, 185, 129, 0.04);
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden selection:bg-emerald-100 selection:text-emerald-900">
    <!-- Navbar -->
    <nav class="fixed w-full z-50 top-0 glass border-b border-emerald-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3 group pointer-events-auto">
                    <div class="w-12 h-12 bg-emerald-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl shadow-xl shadow-emerald-100 group-hover:scale-105 transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-emerald-900">Halaqah</span>
                </div>
                <div class="hidden md:flex items-center gap-10">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-emerald-800 hover:text-emerald-600 transition font-semibold">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-emerald-800 hover:text-emerald-600 transition font-semibold">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-7 py-3 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200 active:scale-95">Mulai Sekarang</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-24 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 pointer-events-none overflow-hidden">
            <div class="absolute -top-24 -right-24 w-[500px] h-[500px] bg-emerald-50 rounded-full blur-[100px] opacity-60 animate-pulse"></div>
            <div class="absolute top-1/2 -left-32 w-[600px] h-[600px] bg-teal-50 rounded-full blur-[120px] opacity-60 animate-pulse" style="animation-delay: 2s"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-5 py-2 mb-8 text-sm font-bold tracking-wide text-emerald-700 uppercase bg-emerald-100/50 rounded-full border border-emerald-200/50 backdrop-blur-sm shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Sistem Monitoring Hafalan Al-Quran
                    </div>
                    
                    <h1 class="text-5xl lg:text-7xl font-bold mb-8 leading-[1.1] text-emerald-950 tracking-tight">
                        Rekam Jejak <br>
                        <span class="gradient-text">Hafalan Quran-mu</span>
                    </h1>
                    
                    <p class="text-lg lg:text-xl text-emerald-800/80 mb-12 max-w-2xl leading-relaxed">
                        Platform modern untuk ustadz dan santri yang dirancang khusus untuk memonitoring progres hafalan Al-Quran secara digital, efisien, dan menyenangkan.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start items-center gap-6">
                        @auth
                            <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-4 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-700 transition shadow-xl shadow-emerald-200 text-lg flex items-center justify-center gap-3 group">
                                Buka Dashboard
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-2 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-700 transition shadow-xl shadow-emerald-200 text-lg flex items-center justify-center gap-3 active:scale-95 group">
                                Mulai Sekarang
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-2 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                            <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 bg-white text-emerald-900 border-2 border-emerald-100 rounded-2xl font-bold hover:border-emerald-200 hover:bg-emerald-50/30 transition text-lg active:scale-95">Masuk Akun</a>
                        @endauth
                    </div>
                </div>
                
                <div class="lg:w-1/2 relative">
                    <div class="relative z-10 rounded-[40px] overflow-hidden shadow-2xl shadow-emerald-200 border-8 border-white group">
                        <img src="{{ asset('images/hero.png') }}" alt="Halaqah Quran" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/40 to-transparent"></div>
                    </div>
                    <!-- Decorative shapes -->
                    <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-emerald-500 rounded-3xl -z-10 rotate-12"></div>
                    <div class="absolute -top-6 -right-6 w-48 h-48 border-4 border-emerald-200 rounded-[50px] -z-10 -rotate-6"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-32 bg-emerald-50/50 relative">
        <!-- Feature Bg Pattern -->
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#064e3b 1px, transparent 1px); background-size: 30px 30px;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-24">
                <h2 class="text-4xl lg:text-5xl font-bold text-emerald-950 mb-6">Manajemen Menjadi Lebih Mudah</h2>
                <div class="h-1.5 w-24 bg-emerald-500 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-10">
                <!-- Card 1 -->
                <div class="group p-10 bg-white rounded-[40px] border border-emerald-100 card-hover transition-all duration-500">
                    <div class="w-20 h-20 bg-emerald-100 rounded-3xl flex items-center justify-center text-emerald-600 mb-8 text-4xl group-hover:bg-emerald-600 group-hover:text-white transition duration-500 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-5 text-emerald-950">Data Santri Terpusat</h3>
                    <p class="text-emerald-800/70 leading-relaxed text-lg italic">"Kelola database santri dengan detail yang rapi, mulai dari NIS hingga profil lengkap masing-masing kelas."</p>
                </div>
                
                <!-- Card 2 -->
                <div class="group p-10 bg-white rounded-[40px] border border-emerald-100 card-hover transition-all duration-500">
                    <div class="w-20 h-20 bg-emerald-100 rounded-3xl flex items-center justify-center text-emerald-600 mb-8 text-4xl group-hover:bg-emerald-600 group-hover:text-white transition duration-500 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-5 text-emerald-950">Input Progress Cepat</h3>
                    <p class="text-emerald-800/70 leading-relaxed text-lg italic">"Catat setoran hafalan Ziyadah dan Murojaah hanya dalam hitungan detik. Tanpa ribet, tanpa kertas."</p>
                </div>
                
                <!-- Card 3 -->
                <div class="group p-10 bg-white rounded-[40px] border border-emerald-100 card-hover transition-all duration-500">
                    <div class="w-20 h-20 bg-emerald-100 rounded-3xl flex items-center justify-center text-emerald-600 mb-8 text-4xl group-hover:bg-emerald-600 group-hover:text-white transition duration-500 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-5 text-emerald-950">Analitik Progres</h3>
                    <p class="text-emerald-800/70 leading-relaxed text-lg italic">"Pantau grafik perkembangan hafalan santri secara visual untuk evaluasi yang lebih tepat sasaran."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-emerald-900 rounded-[60px] p-12 lg:p-24 relative overflow-hidden shadow-2xl">
                <!-- Inner Decoration -->
                <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-800 rounded-full -mr-48 -mt-48 blur-3xl opacity-50"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-700 rounded-full -ml-32 -mb-32 blur-3xl opacity-50"></div>
                
                <div class="relative z-10 flex flex-col items-center text-center">
                    <h2 class="text-4xl lg:text-6xl font-bold text-white mb-10 leading-tight">Siap mendigitalkan <br> halaqa-mu hari ini?</h2>
                    <p class="text-emerald-100 text-xl mb-14 max-w-xl font-light">
                        Bergabunglah dengan ribuan pengajar lainnya yang telah beralih ke monitoring digital yang lebih berkah dan teratur.
                    </p>
                    <a href="{{ route('register') }}" class="px-12 py-6 bg-white text-emerald-900 rounded-3xl font-bold hover:bg-emerald-50 transition shadow-xl text-2xl active:scale-95">Mulai Daftar - Gratis</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-16 bg-emerald-950 text-emerald-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-10">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-emerald-800 rounded-xl flex items-center justify-center text-emerald-100 font-bold">H</div>
                <span class="text-2xl font-bold text-white">Halaqah App</span>
            </div>
            <div class="flex gap-10 text-emerald-400 font-medium">
                <a href="#" class="hover:text-white transition">Tentang Kami</a>
                <a href="#" class="hover:text-white transition">Panduan</a>
                <a href="#" class="hover:text-white transition">Kontak</a>
            </div>
            <p class="text-emerald-500 font-light tracking-wide">© 2025 Halaqah. Monitoring Al-Quran Digital Indonesia.</p>
        </div>
    </footer>
</body>
</html>

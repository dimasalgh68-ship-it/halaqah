<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Halaqah Mobile</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            font-family: 'Outfit', sans-serif; 
            background-color: #064e3b; 
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2310b981' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"), linear-gradient(180deg, #064e3b 0%, #022c22 100%);
            background-attachment: fixed;
            color: white; 
        }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); }
        .safe-area-bottom { padding-bottom: calc(1.5rem + env(safe-area-inset-bottom)); }
    </style>
</head>
<body class="min-h-screen pb-24">

    @yield('content')

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 glass border-t border-white/10 px-6 py-4 flex justify-between items-center z-50 rounded-t-3xl">
        <a href="{{ route('mobile.ustadz.dashboard') }}" class="flex flex-col items-center {{ request()->routeIs('mobile.ustadz.dashboard') ? 'text-emerald-400' : 'text-white/60' }}">
            <i class="fas fa-home text-xl"></i>
            <span class="text-[10px] mt-1">Beranda</span>
        </a>
        <a href="{{ route('mobile.ustadz.attendance') }}" class="flex flex-col items-center {{ request()->routeIs('mobile.ustadz.attendance') || request()->routeIs('ustadz.attendances.report') ? 'text-emerald-400' : 'text-white/60' }}">
            <i class="fas fa-clipboard-user text-xl"></i>
            <span class="text-[10px] mt-1">Absensi</span>
        </a>
        <a href="{{ route('ustadz.memorizations.create') }}" class="bg-emerald-500 w-12 h-12 rounded-full flex items-center justify-center -mt-12 border-4 border-[#064e3b] shadow-lg text-white">
            <i class="fas fa-plus"></i>
        </a>
        <a href="{{ route('ustadz.memorizations.index') }}" class="flex flex-col items-center {{ request()->routeIs('ustadz.memorizations.index') ? 'text-emerald-400' : 'text-white/60' }}">
            <i class="fas fa-book-quran text-xl"></i>
            <span class="text-[10px] mt-1">Hafalan</span>
        </a>
        <a href="{{ route('ustadz.memorizations.report') }}" class="flex flex-col items-center {{ request()->routeIs('ustadz.memorizations.report') ? 'text-emerald-400' : 'text-white/60' }}">
            <i class="fas fa-chart-line text-xl"></i>
            <span class="text-[10px] mt-1">Rekapan</span>
        </a>
    </nav>

    @stack('scripts')
</body>
</html>

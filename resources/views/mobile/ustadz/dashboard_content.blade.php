<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-white/60 text-sm">Selamat Datang,</h1>
            <p class="text-2xl font-bold">{{ auth()->user()->name }}</p>
        </div>
        <div class="w-12 h-12 rounded-full border-2 border-emerald-400 p-0.5 shadow-lg shadow-emerald-500/20">
            <div class="w-full h-full rounded-full bg-emerald-500 flex items-center justify-center text-lg font-bold">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>

    @if($reportMissing)
    <!-- Urgent Alert -->
    <div class="bg-rose-500/20 border border-rose-500/50 p-4 rounded-3xl mb-8 flex items-center gap-4 animate-pulse">
        <div class="w-10 h-10 rounded-2xl bg-rose-500 flex items-center justify-center text-white">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-sm">Laporan Belum Disetor</p>
            <p class="text-[10px] text-white/70">Rekapan bulan ini belum dikirim ke Admin.</p>
        </div>
        <a href="{{ route('ustadz.halaqah-reports.index') }}" class="text-xs font-bold text-rose-400">DETAIL</a>
    </div>
    @endif

    <!-- Main Stats Row -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="glass p-5 rounded-[32px] relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-white/5 rounded-full"></div>
            <p class="text-[10px] text-white/50 uppercase font-bold mb-1">Total Santri</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold leading-none">{{ $totalStudents }}</span>
                <span class="text-[10px] text-emerald-400 mb-1 font-bold">AKTIF</span>
            </div>
        </div>
        <div class="glass p-5 rounded-[32px] relative overflow-hidden">
             <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-white/5 rounded-full"></div>
             <p class="text-[10px] text-white/50 uppercase font-bold mb-1">Capaian Target</p>
             <div class="flex items-end gap-2">
                <span class="text-3xl font-bold leading-none">{{ $achievedTargets }}</span>
                <span class="text-[10px] text-white/30 mb-1">/{{ $totalTargets }}</span>
            </div>
        </div>
    </div>

    <!-- Average Progress Card (inspired by image) -->
    <div class="glass p-6 rounded-[40px] mb-8 flex items-center gap-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/5 rounded-full blur-3xl -mr-10 -mt-10"></div>
        
        <!-- Circular Progress -->
        <div class="relative w-24 h-24 flex items-center justify-center">
            <svg class="w-full h-full transform -rotate-90">
                <circle cx="48" cy="48" r="40" stroke="rgba(255,255,255,0.05)" stroke-width="8" fill="transparent" />
                <circle cx="48" cy="48" r="40" stroke="url(#gradient)" stroke-width="8" fill="transparent" 
                        stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 - (251.2 * $averageProgress / 100) }}"
                        stroke-linecap="round" class="transition-all duration-1000" />
                <defs>
                    <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#34d399" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                </defs>
            </svg>
            <div class="absolute flex flex-col items-center">
                <span class="text-xl font-bold">{{ round($averageProgress) }}%</span>
                <span class="text-[8px] text-white/40 uppercase">Rata-rata</span>
            </div>
        </div>

        <div class="flex-1">
            <h3 class="font-bold text-lg mb-1 leading-tight">Progres Halaqah</h3>
            <p class="text-xs text-white/50 mb-4 tracking-tight">Capaian rata-rata santri secara keseluruhan.</p>
            <div class="flex gap-2">
                <div class="flex -space-x-2">
                    @foreach($topStudents->take(3) as $ts)
                        <div class="w-6 h-6 rounded-full border-2 border-[#064e3b] bg-emerald-500 flex items-center justify-center text-[8px] font-bold uppercase">{{ substr($ts->name, 0, 1) }}</div>
                    @endforeach
                </div>
                <span class="text-[10px] text-white/40 font-bold">+ {{ max(0, $totalStudents - 3) }} lainnya</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <h2 class="font-bold mb-4 opacity-60 flex items-center gap-2 px-2">
        <i class="fas fa-bolt text-amber-400"></i>
        Aksi Cepat
    </h2>
    <div class="grid grid-cols-2 gap-4 mb-10">
        <a href="{{ route('ustadz.attendances.today') }}" class="glass p-5 rounded-[32px] flex flex-col items-center text-center group active:scale-95 transition-all outline-none" style="text-decoration: none;">
            <div class="w-12 h-12 rounded-2xl bg-blue-500/20 flex items-center justify-center text-blue-400 mb-3 group-hover:scale-110 transition-transform">
                <i class="fas fa-clipboard-user text-xl"></i>
            </div>
            <p class="font-bold text-sm text-white">Absensi</p>
            <p class="text-[10px] text-white/40">Presensi santri</p>
        </a>
        <a href="{{ route('ustadz.memorizations.create') }}" class="glass p-5 rounded-[32px] flex flex-col items-center text-center group active:scale-95 transition-all outline-none" style="text-decoration: none;">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 mb-3 group-hover:scale-110 transition-transform">
                <i class="fas fa-book-quran text-xl"></i>
            </div>
            <p class="font-bold text-sm text-white">Input Setoran</p>
            <p class="text-[10px] text-white/40">Catat hafalan</p>
        </a>
    </div>

    <!-- Recent Passive Students (Passive list style) -->
    @if($passiveStudents->count() > 0)
    <div class="flex justify-between items-center mb-4 px-2">
        <h2 class="font-bold opacity-60 flex items-center gap-2">
            <i class="fas fa-clock text-rose-400"></i>
            Belum Setoran (>3 Hari)
        </h2>
    </div>
    <div class="space-y-3 mb-10">
        @foreach($passiveStudents->take(3) as $ps)
        <div class="glass p-4 rounded-3xl flex items-center gap-4">
            <div class="w-10 h-10 rounded-2xl bg-white/5 flex items-center justify-center font-bold">{{ substr($ps->name, 0, 1) }}</div>
            <div class="flex-1">
                <p class="font-bold text-sm">{{ $ps->name }}</p>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] text-white/40">Terakhir: </span>
                    <span class="text-[10px] text-rose-400 font-bold uppercase">{{ $ps->days_since_last_setoran }} Hari Lalu</span>
                </div>
            </div>
            <a href="{{ route('ustadz.memorizations.create', ['student_id' => $ps->id]) }}" class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-white text-xs">
                <i class="fas fa-plus"></i>
            </a>
        </div>
        @endforeach
    </div>
    @endif
</div>

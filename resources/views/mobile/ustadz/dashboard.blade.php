@extends('layouts.mobile')

@section('content')
<div class="px-6 pt-12">
    <!-- Header -->
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-white/60 text-xs font-bold uppercase tracking-widest mb-1">Halaqah {{ $halaqah->name }}</h1>
            <p class="text-xl font-bold">Pengampu: {{ auth()->user()->name }}</p>
        </div>
        <div class="w-10 h-10 rounded-full glass flex items-center justify-center">
            <i class="fas fa-bell"></i>
        </div>
    </div>

    <!-- Stats Cards & Monthly Target -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="space-y-4">
            <div class="glass p-4 rounded-3xl h-[100px] flex flex-col justify-center">
                <p class="text-white/60 text-[10px] uppercase font-bold mb-1">Total Santri</p>
                <div class="flex items-baseline gap-1">
                    <p class="text-2xl font-black">{{ $totalStudents }}</p>
                    <span class="text-[10px] text-white/40">Anak</span>
                </div>
            </div>
            <div class="glass p-4 rounded-3xl h-[100px] flex flex-col justify-center">
                <p class="text-white/60 text-[10px] uppercase font-bold mb-1">Rerata Hafalan</p>
                <div class="flex items-baseline gap-1">
                    <p class="text-2xl font-black">{{ round($averageProgress) }}%</p>
                    <span class="text-[10px] text-white/40">Total</span>
                </div>
            </div>
        </div>
        <!-- Attendance Circular -->
        <div class="glass p-5 rounded-[2.5rem] flex flex-col items-center justify-center relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-20 h-20 bg-cyan-500/10 rounded-full blur-2xl"></div>
            <p class="text-[9px] text-white/40 uppercase font-black mb-3 text-center leading-tight">Kehadiran<br>Hari Ini</p>
            
            <div class="relative w-20 h-20 flex items-center justify-center">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="40" cy="40" r="34" stroke="rgba(255,255,255,0.05)" stroke-width="6" fill="transparent" />
                    <circle cx="40" cy="40" r="34" stroke="url(#cyanGradient)" stroke-width="6" fill="transparent" 
                            stroke-dasharray="213.6" stroke-dashoffset="{{ 213.6 - (213.6 * $attendancePercentage / 100) }}"
                            stroke-linecap="round" class="transition-all duration-1000" />
                    <defs>
                        <linearGradient id="cyanGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#22d3ee" />
                            <stop offset="100%" stop-color="#0891b2" />
                        </linearGradient>
                    </defs>
                </svg>
                <div class="absolute flex flex-col items-center">
                    <span class="text-lg font-black">{{ $attendancePercentage }}%</span>
                </div>
            </div>
            
            <a href="{{ route('mobile.ustadz.attendance') }}" class="mt-3 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[9px] font-bold text-cyan-300 hover:bg-white/10 transition-colors">
                Detail
            </a>
        </div>
    </div>

    <!-- Active Students Horizontal -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold text-lg">Progres Santri</h2>
            <a href="{{ route('ustadz.memorizations.report') }}" class="text-emerald-400 text-sm">Lihat Semua</a>
        </div>
        <div class="flex gap-4 overflow-x-auto pb-4 no-scrollbar">
            @foreach($topStudents as $student)
            <div class="glass min-w-[140px] p-4 rounded-3xl flex flex-col items-center">
                <div class="relative mb-3">
                    <svg class="w-16 h-16 transform -rotate-90">
                        <circle cx="32" cy="32" r="28" stroke="currentColor" stroke-width="4" fill="transparent" class="text-white/10" />
                        <circle cx="32" cy="32" r="28" stroke="currentColor" stroke-width="4" fill="transparent" stroke-dasharray="{{ 2 * pi() * 28 }}" stroke-dashoffset="{{ (1 - ($student->progress_percentage/100)) * (2 * pi() * 28) }}" class="text-emerald-400" />
                    </svg>
                    <span class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-[10px] font-bold">{{ $student->progress_percentage }}%</span>
                </div>
                <p class="font-semibold text-sm truncate w-full text-center">{{ $student->name }}</p>
                <p class="text-[10px] text-white/50">{{ $student->total_juz_completed }} Juz</p>
            </div>
            @endforeach
            
            <!-- Placeholder Selengkapnya -->
            <a href="{{ route('ustadz.memorizations.report') }}" class="glass min-w-[140px] p-4 rounded-3xl flex flex-col items-center justify-center border-dashed border-white/20">
                <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center mb-3">
                    <i class="fas fa-arrow-right-long text-white/30 animate-pulse"></i>
                </div>
                <p class="text-[10px] font-bold text-white/40 text-center uppercase tracking-widest leading-tight">Geser<br>Selengkapnya</p>
            </a>
        </div>
    </div>

    <!-- Latest Memorizations -->
    <div class="mb-8 p-6 glass rounded-[2.5rem] relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl"></div>
        <div class="flex justify-between items-center mb-6 relative z-10">
            <h2 class="font-bold text-lg">Setoran Terbaru</h2>
            <a href="{{ route('ustadz.memorizations.index') }}" class="text-emerald-400 text-xs font-bold uppercase tracking-wider">Semua</a>
        </div>
        <div class="space-y-4 relative z-10">
            @forelse($latestMemorizations as $memo)
                <div class="flex items-center gap-4 group">
                    <div class="w-10 h-10 rounded-2xl bg-white/5 flex items-center justify-center text-xs font-black text-white/40">
                        {{ strtoupper(substr($memo->student->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-sm">{{ $memo->student->name }}</h3>
                            @php $info = $memo->getFluencyInfo(); @endphp
                            <span class="text-[9px] font-black px-1.5 py-0.5 rounded shadow-lg" style="background: {{ $info['bg'] }}; color: {{ $info['color'] }}">
                                {{ $info['arabic'] }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-[9px] font-bold {{ $memo->jenis == 'Ziyadah' ? 'text-emerald-400' : 'text-blue-400' }} uppercase">
                                {{ $memo->jenis }}
                            </span>
                            <span class="w-1 h-1 rounded-full bg-white/10"></span>
                            <p class="text-[10px] text-white/30 truncate max-w-[120px]">{{ $memo->surah }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-white/30 text-xs py-4">Belum ada setoran masuk</p>
            @endforelse
        </div>
    </div>

    <!-- Quick Links -->
    <div class="space-y-4 pb-12">
        <h2 class="font-bold text-lg px-2">Fitur Lainnya</h2>
        <div class="grid grid-cols-2 gap-4 px-2">
            
            <!-- Statistik Absensi -->
            <a href="{{ route('ustadz.attendances.report') }}" class="glass p-5 rounded-[2rem] flex flex-col gap-4">
                <div class="w-10 h-10 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                    <i class="fas fa-chart-pie text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-sm">Statistik</p>
                    <p class="text-[10px] text-white/40 leading-tight">Analisis kehadiran bulanan</p>
                </div>
            </a>

            <!-- Laporan Bulanan (to Admin) -->
            <a href="{{ route('ustadz.halaqah-reports.index') }}" class="glass p-5 rounded-[2rem] flex flex-col gap-4">
                <div class="w-10 h-10 rounded-2xl bg-amber-500/20 flex items-center justify-center text-amber-400">
                    <i class="fas fa-file-export text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-sm">Lap. Bulanan</p>
                    <p class="text-[10px] text-white/40 leading-tight">Kirim rekapan ke Admin</p>
                </div>
            </a>

            <!-- Profil Saya -->
            <a href="{{ route('profile.edit') }}" class="glass p-5 rounded-[2rem] flex flex-col gap-4">
                <div class="w-10 h-10 rounded-2xl bg-sky-500/20 flex items-center justify-center text-sky-400">
                    <i class="fas fa-user-gear text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-sm">Profil</p>
                    <p class="text-[10px] text-white/40 leading-tight">Pengaturan akun & sandi</p>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection

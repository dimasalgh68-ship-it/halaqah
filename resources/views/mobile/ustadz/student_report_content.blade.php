<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <a href="javascript:history.back()" class="w-10 h-10 rounded-full glass flex items-center justify-center">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-white/60 text-[10px] uppercase tracking-widest font-bold">Laporan Santri</h1>
            <p class="text-xl font-bold">{{ $student->name }}</p>
        </div>
    </div>

    <!-- Student Detail Stats (Inspired by screen 5) -->
    <div class="glass p-8 rounded-[40px] text-center mb-8 relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl"></div>
        
        <!-- Large Circular Progress -->
        @php
            $targetJuz = $targets->sum('target_juz') ?: 1;
            $currentJuz = $student->total_juz_completed ?? 0;
            $progress = min(100, round(($currentJuz / $targetJuz) * 100));
        @endphp
        <div class="relative w-40 h-40 mx-auto flex items-center justify-center mb-6">
            <svg class="w-full h-full transform -rotate-90">
                <circle cx="80" cy="80" r="70" stroke="rgba(255,255,255,0.05)" stroke-width="12" fill="transparent" />
                <circle cx="80" cy="80" r="70" stroke="url(#gradientLarge)" stroke-width="12" fill="transparent" 
                        stroke-dasharray="439.8" stroke-dashoffset="{{ 439.8 - (439.8 * $progress / 100) }}"
                        stroke-linecap="round" class="transition-all duration-1000" />
                <defs>
                    <linearGradient id="gradientLarge" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#34d399" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                </defs>
            </svg>
            <div class="absolute flex flex-col items-center">
                <span class="text-4xl font-black">{{ $progress }}%</span>
                <span class="text-[10px] text-white/40 uppercase tracking-widest font-bold">Target Tercapai</span>
                <span class="text-[10px] text-emerald-400 font-bold mt-1">Juz {{ $currentJuz }} Selesai</span>
            </div>
        </div>
    </div>

    <!-- Quick Info Grid -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="glass p-4 rounded-3xl">
            <p class="text-[9px] text-white/40 uppercase font-black mb-1">Kehadiran (Hadir)</p>
            <div class="flex items-center gap-2">
                <span class="text-xl font-bold">{{ $attendance['Hadir'] ?? 0 }}</span>
                <span class="text-[9px] text-white/20">Hari</span>
            </div>
        </div>
        <div class="glass p-4 rounded-3xl">
            <p class="text-[9px] text-white/40 uppercase font-black mb-1">Total Setoran</p>
            <div class="flex items-center gap-2">
                <span class="text-xl font-bold text-emerald-400">{{ $memorizations->count() }}</span>
                <span class="text-[9px] text-white/20">Kali</span>
            </div>
        </div>
    </div>

    <!-- Timeline Style: Riwayat Hafalan (Inspired by screen 5) -->
    <div class="flex justify-between items-center mb-4 px-2">
        <h2 class="font-bold opacity-60 text-sm flex items-center gap-2">
            <i class="fas fa-history text-emerald-400"></i>
            Riwayat Hafalan Terakhir
        </h2>
    </div>
    <div class="space-y-4">
        @forelse($memorizations->take(5) as $memo)
        <div class="relative pl-6 pb-2 border-l border-white/10 ml-2">
            <div class="absolute w-2 h-2 rounded-full bg-emerald-500 -left-[4.5px] top-1 shadow-lg shadow-emerald-500/50"></div>
            <div class="glass p-4 rounded-2xl">
                <div class="flex justify-between items-start mb-1">
                    <p class="font-bold text-sm text-emerald-400">{{ $memo->surah }}</p>
                    <span class="text-[9px] text-white/30">{{ \Carbon\Carbon::parse($memo->tanggal)->format('d M') }}</span>
                </div>
                <p class="text-[10px] text-white/60">Ayat {{ $memo->ayat_awal }}-{{ $memo->ayat_akhir }} • <span class="capitalize">{{ $memo->jenis }}</span></p>
            </div>
        </div>
        @empty
        <p class="text-center text-white/20 text-xs italic py-8">Belum ada riwayat setoran.</p>
        @endforelse
    </div>

    <div class="mt-8">
        <a href="{{ route('ustadz.reports.student.pdf', $student) }}" class="w-full flex items-center justify-center gap-2 py-4 glass border-white/10 rounded-3xl text-sm font-bold active:scale-95 transition-all">
            <i class="fas fa-file-pdf text-rose-500"></i>
            Unduh Raport PDF
        </a>
    </div>
</div>

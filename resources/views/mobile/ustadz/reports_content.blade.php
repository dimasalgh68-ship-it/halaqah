<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-white/60 text-sm">Laporan Bulanan</h1>
            <p class="text-xl font-bold">Rekapan Halaqah</p>
        </div>
        <div class="w-10 h-10 rounded-full glass flex items-center justify-center">
            <i class="fas fa-file-export"></i>
        </div>
    </div>

    <!-- Submit Section -->
    <div class="mb-8">
        @if(!$currentReport || $currentReport->status === 'pending')
        <div class="glass p-6 rounded-3xl bg-emerald-500/10 border-emerald-500/20">
            <h3 class="font-bold text-lg mb-2">Setoran Bulan Ini</h3>
            <p class="text-xs text-white/50 mb-4">Data hafalan dan presensi {{ date('F Y') }} akan dirangkum otomatis.</p>
            <button onclick="document.getElementById('mobileSubmitModal').classList.remove('hidden')" class="w-full py-3 bg-emerald-500 text-white rounded-2xl font-bold shadow-lg shadow-emerald-500/30">
                <i class="fas fa-paper-plane mr-2"></i>Setorkan Laporan
            </button>
        </div>
        @else
        <div class="glass p-6 rounded-3xl bg-blue-500/10 border-blue-500/20">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs">
                    <i class="fas fa-check"></i>
                </div>
                <h3 class="font-bold text-lg">Sudah Disetorkan</h3>
            </div>
            <p class="text-xs text-white/50 mb-0">Laporan {{ date('F Y') }} dalam status <span class="text-blue-400 font-bold uppercase">{{ $currentReport->status }}</span></p>
        </div>
        @endif
    </div>

    <!-- History -->
    <h2 class="font-bold text-lg mb-4">Riwayat Setoran</h2>
    <div class="space-y-4">
        @forelse($reports as $report)
        <div class="glass p-4 rounded-3xl">
            <div class="flex justify-between items-center mb-3">
                <p class="font-bold text-emerald-400">{{ Carbon\Carbon::create()->month($report->month)->translatedFormat('F') }} {{ $report->year }}</p>
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $report->status == 'approved' ? 'bg-emerald-500' : 'bg-blue-500' }}">
                    {{ $report->status }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/5 p-2 rounded-2xl">
                    <p class="text-[10px] text-white/40 uppercase">Total Setoran</p>
                    <p class="font-bold text-sm">{{ $report->total_setoran }}x</p>
                </div>
                <div class="bg-white/5 p-2 rounded-2xl">
                    <p class="text-[10px] text-white/40 uppercase">Rata Attendance</p>
                    <p class="font-bold text-sm text-emerald-400">{{ $report->avg_attendance }}%</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-white/40 py-8 italic">Belum ada riwayat laporan.</p>
        @endforelse
    </div>
</div>

<!-- Mobile Submission Modal -->
<div id="mobileSubmitModal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-[#064e3b] rounded-t-[40px] border-t border-white/10 animate-slide-up">
        <div class="w-12 h-1 bg-white/10 rounded-full mx-auto mb-6"></div>
        <h3 class="text-xl font-bold mb-2">Konfirmasi Setoran</h3>
        <p class="text-sm text-white/60 mb-6">Pastikan seluruh data presensi dan hafalan bulan ini sudah lengkap.</p>
        
        <form action="{{ route('ustadz.halaqah-reports.submit') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-xs font-bold text-white/40 uppercase mb-2">Catatan (Opsional)</label>
                <textarea name="notes" rows="3" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-white text-sm focus:border-emerald-500 outline-none" placeholder="Tulis catatan jika perlu..."></textarea>
            </div>
            <button type="submit" class="w-full py-4 bg-emerald-500 text-white rounded-2xl font-bold shadow-lg shadow-emerald-500/30">
                Kirim Laporan
            </button>
            <button type="button" onclick="document.getElementById('mobileSubmitModal').classList.add('hidden')" class="w-full py-4 text-white/60 font-semibold mt-2">Batal</button>
        </form>
    </div>
</div>

<style>
    @keyframes slide-up { from { transform: translateY(100%); } to { transform: translateY(0); } }
    .animate-slide-up { animation: slide-up 0.3s ease-out; }
</style>

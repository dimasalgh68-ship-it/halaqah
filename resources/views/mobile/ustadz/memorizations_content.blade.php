<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-white/60 text-sm">Monitoring Hafalan</h1>
            <p class="text-xl font-bold">Catatan Setoran</p>
        </div>
        <a href="{{ route('ustadz.memorizations.create') }}" class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    <!-- Filter/Search (Optional) -->
    
    <!-- Memorization List -->
    <div class="space-y-4">
        @forelse($memorizations as $memo)
        <div class="glass p-5 rounded-3xl relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/5 rounded-full blur-2xl"></div>
            
            <div class="flex justify-between items-start mb-3 relative z-10">
                <div>
                    <h3 class="font-bold text-lg leading-tight">{{ $memo->student->name }}</h3>
                    <p class="text-xs text-white/50">{{ \Carbon\Carbon::parse($memo->tanggal)->format('d M Y') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @if($memo->jenis == 'Ziyadah')
                        <span class="px-2 py-0.5 bg-emerald-500 text-white text-[9px] font-bold rounded-md uppercase">Ziyadah</span>
                    @else
                        <span class="px-2 py-0.5 bg-blue-500 text-white text-[9px] font-bold rounded-md uppercase">Murojaah</span>
                    @endif
                    @php $info = $memo->getFluencyInfo(); @endphp
                    <div class="px-2 py-1 rounded-lg flex items-center justify-center text-[10px] font-black shadow-lg" style="background: {{ $info['bg'] }}; color: {{ $info['color'] }};" title="{{ $info['label'] }}">
                        {{ $info['arabic'] }}
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 bg-white/5 p-3 rounded-2xl mb-4">
                <div class="w-8 h-8 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <i class="fas fa-book-open text-xs"></i>
                </div>
                <div>
                    <p class="text-sm font-bold">{{ $memo->surah }}</p>
                    <p class="text-[10px] text-white/40">Ayat {{ $memo->ayat_awal }} s/d {{ $memo->ayat_akhir }}</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-white/5">
                <a href="{{ route('ustadz.memorizations.edit', $memo) }}" class="text-white/40 hover:text-white transition-colors">
                    <i class="fas fa-edit text-sm"></i>
                </a>
                <form action="{{ route('ustadz.memorizations.destroy', $memo) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-rose-500/60 hover:text-rose-500 transition-colors">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-book text-2xl text-white/20"></i>
            </div>
            <p class="text-white/40 text-sm">Belum ada catatan setoran.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination (Simplified for Mobile) -->
    <div class="mt-8 mb-12">
        {{ $memorizations->links() }}
    </div>
</div>

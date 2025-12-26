@extends('layouts.mobile')

@section('content')
<div class="px-4 pt-8 pb-24">
    <!-- Header -->
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('mobile.ustadz.dashboard') }}" class="w-8 h-8 rounded-full glass flex items-center justify-center">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <h1 class="text-lg font-bold">Presensi</h1>
    </div>

    <!-- Date selector -->
    <div class="glass p-3 rounded-2xl mb-6 flex justify-between items-center text-sm">
        <i class="fas fa-chevron-left text-white/20"></i>
        <div class="text-center">
            <p class="font-bold text-xs">{{ now()->translatedFormat('d F Y') }}</p>
            <p class="text-[8px] text-emerald-400 font-bold tracking-tighter uppercase">HARI INI</p>
        </div>
        <i class="fas fa-chevron-right text-white/20"></i>
    </div>

    <!-- Student List -->
    <div class="space-y-2">
        @foreach($students as $student)
        <div class="glass p-3 rounded-2xl flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full glass flex items-center justify-center border border-white/10 shrink-0">
                    <span class="font-bold text-sm">{{ substr($student->name, 0, 1) }}</span>
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-xs truncate">{{ $student->name }}</p>
                    <p class="text-[9px] text-white/40">{{ $student->nis }}</p>
                </div>
            </div>
            <div class="flex gap-1 shrink-0">
                <button class="status-btn w-8 h-8 rounded-lg text-[9px] font-black border border-white/10 glass transition-all active:scale-90 flex items-center justify-center hover:bg-emerald-500" data-id="{{ $student->id }}" data-status="Hadir">H</button>
                <button class="status-btn w-8 h-8 rounded-lg text-[9px] font-black border border-white/10 glass transition-all active:scale-90 flex items-center justify-center hover:bg-blue-500" data-id="{{ $student->id }}" data-status="Sakit">S</button>
                <button class="status-btn w-8 h-8 rounded-lg text-[9px] font-black border border-white/10 glass transition-all active:scale-90 flex items-center justify-center hover:bg-amber-500" data-id="{{ $student->id }}" data-status="Izin">I</button>
                <button class="status-btn w-8 h-8 rounded-lg text-[9px] font-black border border-white/10 glass transition-all active:scale-90 flex items-center justify-center hover:bg-red-500" data-id="{{ $student->id }}" data-status="Alpha">A</button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="fixed bottom-24 left-6 right-6 z-50">
    <button class="w-full bg-emerald-500 py-3 rounded-2xl text-sm font-bold shadow-xl shadow-emerald-500/20 active:scale-95 transition-transform">
        Simpan Kehadiran
    </button>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.status-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const studentId = this.dataset.id;
            const status = this.dataset.status;
            const parent = this.closest('.status-btn-group') || this.parentElement;

            // Reset other buttons in the same group
            parent.querySelectorAll('.status-btn').forEach(b => {
                b.classList.remove('bg-emerald-500', 'bg-amber-500', 'bg-red-500', 'bg-blue-500', 'text-white');
                b.classList.add('glass');
            });

            // Set active color
            let colorClass = 'bg-emerald-500';
            if (status === 'Izin') colorClass = 'bg-amber-500';
            if (status === 'Sakit') colorClass = 'bg-blue-500';
            if (status === 'Alpha') colorClass = 'bg-red-500';
            
            this.classList.remove('glass');
            this.classList.add(colorClass, 'text-white', 'border-transparent');

            try {
                const response = await fetch('/api/ustadz/attendances', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Authorization': 'Bearer ' + (localStorage.getItem('token') || '') // If using token
                    },
                    body: JSON.stringify({ student_id: studentId, status: status })
                });
                
                if (!response.ok) throw new Error('Gagal menyimpan');
                
                console.log('Absensi ' + status + ' disimpan untuk ID ' + studentId);
            } catch (err) {
                alert('Gagal menyimpan absensi');
                // Revert UI if needed
            }
        });
    });
</script>
@endpush

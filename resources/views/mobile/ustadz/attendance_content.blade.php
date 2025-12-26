<div class="px-4 pt-8 pb-24">
    <!-- Header -->
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('mobile.ustadz.dashboard') }}" class="w-8 h-8 rounded-full glass flex items-center justify-center">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <h1 class="text-lg font-bold">Presensi Hari Ini</h1>
    </div>

    <!-- Date Info -->
    <div class="glass p-3 rounded-2xl mb-6 flex justify-between items-center text-sm">
        <div class="text-center w-full">
            <p class="font-bold text-xs">{{ $today }}</p>
        </div>
    </div>

    <!-- Student List -->
    <div class="space-y-2">
        @foreach($students as $student)
        @php $att = $attendanceMap->get($student->id); @endphp
        <div class="glass p-3 rounded-2xl flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full glass flex items-center justify-center border border-white/10 shrink-0">
                    <span class="font-bold text-sm">{{ substr($student->name, 0, 1) }}</span>
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-xs truncate">{{ Str::limit($student->name, 15) }}</p>
                    <p class="text-[9px] text-white/40 truncate">{{ $student->nis }} • {{ $student->classroom }}</p>
                </div>
            </div>
            
            <div class="flex gap-1 shrink-0" id="btn-group-{{ $student->id }}">
                @foreach(['Hadir'=>'H', 'Sakit'=>'S', 'Izin'=>'I', 'Alpha'=>'A'] as $status => $label)
                    @php
                        $isActive = $att && $att->status == $status;
                        $colorClass = 'hover:bg-white/10';
                        if ($isActive) {
                            if($status == 'Hadir') $colorClass = 'bg-emerald-500 border-transparent';
                            elseif($status == 'Sakit') $colorClass = 'bg-blue-500 border-transparent';
                            elseif($status == 'Izin') $colorClass = 'bg-amber-500 border-transparent';
                            elseif($status == 'Alpha') $colorClass = 'bg-red-500 border-transparent';
                        }
                    @endphp
                    <button onclick="markAttendance('{{ $student->id }}', '{{ $status }}', this)" 
                            class="attendance-btn w-8 h-8 rounded-lg text-[9px] font-black border border-white/10 glass transition-all active:scale-90 flex items-center justify-center {{ $colorClass }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Toast Notification -->
<div id="attendance-toast" class="fixed top-6 left-1/2 transform -translate-x-1/2 bg-[#064e3b] border border-emerald-500/50 text-white px-5 py-3 rounded-full shadow-2xl shadow-emerald-900/50 flex items-center gap-3 transition-all duration-500 opacity-0 -translate-y-20 z-[9999] pointer-events-none">
    <div class="w-6 h-6 rounded-full bg-emerald-500 flex items-center justify-center shrink-0 animate-bounce">
        <i class="fas fa-check text-[10px]"></i>
    </div>
    <span class="text-xs font-bold tracking-wide">Data Berhasil Disimpan</span>
</div>

<script>
    function showToast(msg) {
        const toast = document.getElementById('attendance-toast');
        const span = toast.querySelector('span');
        if(msg) span.innerText = msg;
        
        toast.classList.remove('opacity-0', '-translate-y-20');
        toast.classList.add('opacity-100', 'translate-y-0');
        
        // Reset timeout
        if(toast.timeoutId) clearTimeout(toast.timeoutId);
        
        toast.timeoutId = setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', '-translate-y-20');
        }, 2000);
    }

    async function markAttendance(studentId, status, btn) {
        // Simple visual feedback
        const parent = btn.parentElement;
        parent.querySelectorAll('button').forEach(b => {
             b.className = 'attendance-btn w-8 h-8 rounded-lg text-[9px] font-black border border-white/10 glass transition-all active:scale-90 flex items-center justify-center hover:bg-white/10';
        });

        // Set loading state
        btn.innerHTML = '<i class="fas fa-spinner fa-spin text-[8px]"></i>';
        
        try {
            console.log('Sending request to:', "{{ route('ustadz.attendances.mark_today') }}");
            
            const res = await fetch("{{ route('ustadz.attendances.mark_today') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ student_id: studentId, status: status })
            });

            const data = await res.json();
            console.log('Response:', data);

            if (res.ok && data.success) {
                // Apply active color
                let colorClass = 'bg-emerald-500 border-transparent';
                if(status === 'Sakit') colorClass = 'bg-blue-500 border-transparent';
                if(status === 'Izin') colorClass = 'bg-amber-500 border-transparent';
                if(status === 'Alpha') colorClass = 'bg-red-500 border-transparent';

                btn.className = `attendance-btn w-8 h-8 rounded-lg text-[9px] font-black border border-white/10 glass transition-all active:scale-90 flex items-center justify-center ${colorClass}`;
                btn.innerHTML = status.charAt(0);
                
                // Show Success Toast
                showToast(`Data Tersimpan: ${status}`);
            } else {
                console.error('Server Error:', data);
                alert('Gagal menyimpan: ' + (data.message || 'Error tidak diketahui'));
                btn.innerHTML = status.charAt(0);
            }
        } catch (e) {
            console.error('Network Error:', e);
            alert('Gagal terhubung ke server. Cek koneksi internet Anda.');
            btn.innerHTML = status.charAt(0);
        }
    }
</script>

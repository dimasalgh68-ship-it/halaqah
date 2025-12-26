<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-white/60 text-sm">Target Hafalan</h1>
            <p class="text-xl font-bold">Progress Capaian</p>
        </div>
        <a href="{{ route('ustadz.targets.create') }}" class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    <!-- Target List -->
    <div class="space-y-4">
        @forelse($targets as $target)
        @php
            $student = $target->student;
            if (!$student) continue;
            
            $progress = 0;
            if ($target->target_juz > 0) {
                $progress = ($student->total_juz_completed / $target->target_juz) * 100;
            }
            $progress = min(100, round($progress, 1));
            $isOverdue = $target->deadline->isPast() && $progress < 100;
        @endphp
        <div class="glass p-5 rounded-3xl relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/5 rounded-full blur-2xl"></div>
            
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <h3 class="font-bold text-lg leading-tight">{{ $student->name }}</h3>
                    <p class="text-xs text-white/50">{{ $student->classroom }} • Target: {{ $target->target_juz }} Juz</p>
                </div>
                <div>
                    @if($target->reward_granted_at)
                        <span class="px-3 py-1 bg-emerald-500 text-white text-[10px] font-bold rounded-full">REWARD OK</span>
                    @elseif($progress >= 100)
                        <span class="px-3 py-1 bg-amber-500 text-white text-[10px] font-bold rounded-full">READY REWARD</span>
                    @elseif($isOverdue)
                        <span class="px-3 py-1 bg-rose-500 text-white text-[10px] font-bold rounded-full">OVERDUE</span>
                    @else
                        <span class="px-3 py-1 bg-white/10 text-white/40 text-[10px] font-bold rounded-full uppercase">On Track</span>
                    @endif
                </div>
            </div>

            <div class="mb-4">
                <div class="flex justify-between text-xs mb-2">
                    <span class="text-white/60">Progres Capaian</span>
                    <span class="font-bold {{ $progress >= 100 ? 'text-emerald-400' : 'text-white' }}">{{ $progress }}%</span>
                </div>
                <div class="w-full h-2 bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-1000" style="width: {{ $progress }}%"></div>
                </div>
            </div>

            <div class="flex justify-between items-center pt-2 border-t border-white/5">
                <div class="text-[10px] text-white/40">
                    <i class="fas fa-calendar-alt mr-1"></i> Deadline: {{ $target->deadline->format('d M Y') }}
                </div>
                <div class="flex gap-2">
                    @if($progress >= 100 && !$target->reward_granted_at)
                    <form action="{{ route('ustadz.targets.grantReward', $target) }}" method="POST">
                        @csrf
                        <button class="bg-emerald-500 text-white px-4 py-1.5 rounded-2xl text-[10px] font-bold">Kasih Rehat</button>
                    </form>
                    @endif
                    <a href="{{ route('ustadz.targets.edit', $target) }}" class="text-white/40 p-1">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-bullseye text-2xl text-white/20"></i>
            </div>
            <p class="text-white/40 text-sm">Belum ada target ditetapkan.</p>
        </div>
        @endforelse
    </div>
</div>

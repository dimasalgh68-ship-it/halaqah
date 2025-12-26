<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('ustadz.targets.index') }}" class="w-10 h-10 rounded-full glass flex items-center justify-center">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold">Tetapkan Target</h1>
    </div>

    <form action="{{ route('ustadz.targets.store') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <!-- Sasaran Target -->
            <div class="glass p-5 rounded-[2rem]">
                <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-4">Sasaran Target</label>
                
                <div class="grid grid-cols-1 gap-3">
                    <label class="relative flex items-center p-4 rounded-2xl bg-white/5 border border-white/10 cursor-pointer pointer-events-auto">
                        <input type="radio" name="target_scope" value="individu" class="hidden peer" {{ old('target_scope', 'individu') == 'individu' ? 'checked' : '' }}>
                        <div class="w-5 h-5 rounded-full border-2 border-white/20 peer-checked:border-emerald-500 peer-checked:bg-emerald-500 mr-3 flex items-center justify-center transition-all">
                            <i class="fas fa-check text-[10px] text-white hidden peer-checked:block"></i>
                        </div>
                        <span class="text-sm font-semibold">Santri Tertentu (Individu)</span>
                    </label>

                    <label class="relative flex items-center p-4 rounded-2xl bg-white/5 border border-white/10 cursor-pointer pointer-events-auto">
                        <input type="radio" name="target_scope" value="kelas" class="hidden peer" {{ old('target_scope') == 'kelas' ? 'checked' : '' }}>
                        <div class="w-5 h-5 rounded-full border-2 border-white/20 peer-checked:border-emerald-500 peer-checked:bg-emerald-500 mr-3 flex items-center justify-center transition-all">
                            <i class="fas fa-check text-[10px] text-white hidden peer-checked:block"></i>
                        </div>
                        <span class="text-sm font-semibold">Berdasarkan Ruang Kelas</span>
                    </label>

                    <label class="relative flex items-center p-4 rounded-2xl bg-white/5 border border-white/10 cursor-pointer pointer-events-auto">
                        <input type="radio" name="target_scope" value="halaqah" class="hidden peer" {{ old('target_scope') == 'halaqah' ? 'checked' : '' }}>
                        <div class="w-5 h-5 rounded-full border-2 border-white/20 peer-checked:border-emerald-500 peer-checked:bg-emerald-500 mr-3 flex items-center justify-center transition-all">
                            <i class="fas fa-check text-[10px] text-white hidden peer-checked:block"></i>
                        </div>
                        <span class="text-sm font-semibold">Semua Santri Halaqah</span>
                    </label>
                </div>

                <div class="mt-6">
                    <!-- Individual Selector -->
                    <div id="m_selector_individu" class="m-scope-selector {{ old('target_scope', 'individu') != 'individu' ? 'hidden' : '' }}">
                        <select name="student_id" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:ring-emerald-500 appearance-none">
                            <option value="">-- Cari Nama Santri --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" class="bg-[#064e3b]">{{ $student->name }} ({{ $student->classroom }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Classroom Selector -->
                    <div id="m_selector_kelas" class="m-scope-selector {{ old('target_scope') != 'kelas' ? 'hidden' : '' }}">
                        <select name="classroom" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:ring-emerald-500 appearance-none">
                            <option value="">-- Pilih Ruang Kelas --</option>
                            @foreach($classrooms as $room)
                                <option value="{{ $room }}" class="bg-[#064e3b]">Kelas {{ $room }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Halaqah Info -->
                    <div id="m_selector_halaqah" class="m-scope-selector {{ old('target_scope') != 'halaqah' ? 'hidden' : '' }}">
                        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-400">
                            <i class="fas fa-info-circle mr-2"></i> Target akan diberikan ke seluruh santri di halaqah Anda.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Target Detail -->
            <div class="glass p-5 rounded-[2rem] space-y-4">
                <div>
                    <label class="block text-white/60 text-[10px] uppercase font-bold mb-2">Target Hafalan (Juz)</label>
                    <div class="relative">
                        <input type="number" step="0.1" name="target_juz" value="{{ old('target_juz') }}" placeholder="Contoh: 2" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-lg font-bold focus:ring-emerald-500" required>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-white/30 font-bold">JUZ</span>
                    </div>
                </div>

                <div>
                    <label class="block text-white/60 text-[10px] uppercase font-bold mb-2">Batas Waktu (Deadline)</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:ring-emerald-500" required>
                </div>

                <div>
                    <label class="block text-white/60 text-[10px] uppercase font-bold mb-2">Keterangan</label>
                    <textarea name="description" rows="3" class="w-full bg-white/5 border border-white/10 rounded-2xl p-4 text-sm focus:ring-emerald-500" placeholder="Opsional: Tambahkan motivasi...">{{ old('description') }}</textarea>
                </div>
            </div>

            <button type="submit" class="w-full bg-emerald-500 py-5 rounded-[2rem] font-black shadow-2xl shadow-emerald-500/20 active:scale-95 transition-all">
                <i class="fas fa-save mr-2"></i> Tetapkan Target
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('input[name="target_scope"]');
        const selectors = document.querySelectorAll('.m-scope-selector');

        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                selectors.forEach(s => s.classList.add('hidden'));
                const target = document.getElementById('m_selector_' + this.value);
                if (target) target.classList.remove('hidden');
            });
        });
    });
</script>

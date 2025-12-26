<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('ustadz.memorizations.index') }}" class="w-10 h-10 rounded-full glass flex items-center justify-center">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold">Input Setoran</h1>
    </div>

    <!-- Form -->
    <form action="{{ route('ustadz.memorizations.store') }}" method="POST" id="memorizationForm" class="space-y-6">
        @csrf
        <!-- Student Selection -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Pilih Santri</label>
            <div class="relative">
                <select name="student_id" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white appearance-none focus:ring-2 focus:ring-emerald-400">
                    <option value="">-- Pilih Santri --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ (old('student_id') ?? ($selectedStudentId ?? '')) == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
                    @endforeach
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-white/40">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
            @error('student_id') <p class="text-rose-400 text-[10px] ml-2">{{ $message }}</p> @enderror
        </div>

        <!-- Surah Selection -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Surah</label>
            <div class="relative">
                <select name="surah_id" id="surahSelect" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white appearance-none focus:ring-2 focus:ring-emerald-400">
                    <option value="">-- Pilih Surah --</option>
                    @foreach($surahs as $surah)
                        <option value="{{ $surah->id }}" data-max="{{ $surah->ayat_count }}" data-juz-id="{{ $surah->juz_id }}" {{ old('surah_id') == $surah->id ? 'selected' : '' }}>{{ $surah->number }}. {{ $surah->name_latin }} ({{ $surah->ayat_count }} Ayat)</option>
                    @endforeach
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-white/40">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
            @error('surah_id') <p class="text-rose-400 text-[10px] ml-2">{{ $message }}</p> @enderror
        </div>

        <!-- Juz Selection -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Juz (Opsional)</label>
            <div class="relative">
                <select name="juz_id" id="juzSelect" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white appearance-none focus:ring-2 focus:ring-emerald-400">
                    <option value="">-- Pilih Juz --</option>
                    @foreach($juzs as $juz)
                        <option value="{{ $juz->id }}" {{ old('juz_id') == $juz->id ? 'selected' : '' }}>Juz {{ $juz->number }} - {{ $juz->name_latin }}</option>
                    @endforeach
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-white/40">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
            @error('juz_id') <p class="text-rose-400 text-[10px] ml-2">{{ $message }}</p> @enderror
        </div>

        <!-- Ayat Range -->
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Ayat Awal</label>
                <input type="number" name="ayat_awal" value="{{ old('ayat_awal') }}" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white focus:ring-2 focus:ring-emerald-400" placeholder="0">
                @error('ayat_awal') <p class="text-rose-400 text-[10px] ml-2">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Ayat Akhir</label>
                <input type="number" name="ayat_akhir" value="{{ old('ayat_akhir') }}" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white focus:ring-2 focus:ring-emerald-400" placeholder="0">
                @error('ayat_akhir') <p class="text-rose-400 text-[10px] ml-2">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Jenis -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Jenis Catatan</label>
            <div class="grid grid-cols-2 gap-4">
                <label class="flex items-center justify-center gap-2 glass p-4 rounded-3xl cursor-pointer has-[:checked]:bg-emerald-500 has-[:checked]:text-white transition-all">
                    <input type="radio" name="jenis" value="Ziyadah" {{ old('jenis', 'Ziyadah') == 'Ziyadah' ? 'checked' : '' }} class="hidden">
                    <span class="text-sm font-bold uppercase tracking-wide">Ziyadah</span>
                </label>
                <label class="flex items-center justify-center gap-2 glass p-4 rounded-3xl cursor-pointer has-[:checked]:bg-blue-500 has-[:checked]:text-white transition-all">
                    <input type="radio" name="jenis" value="Murojaah" {{ old('jenis') == 'Murojaah' ? 'checked' : '' }} class="hidden">
                    <span class="text-sm font-bold uppercase tracking-wide">Murojaah</span>
                </label>
            </div>
        </div>

        <!-- Date -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white focus:ring-2 focus:ring-emerald-400">
            @error('tanggal') <p class="text-rose-400 text-[10px] ml-2">{{ $message }}</p> @enderror
        </div>

        <!-- Nilai Kelancaran (Tahfidz) -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Kelancaran (طَلَاقَة الحِفْظ)</label>
            <div class="relative">
                <select name="nilai" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white appearance-none focus:ring-2 focus:ring-emerald-400">
                    <option value="">-- Pilih Kelancaran --</option>
                    @foreach(\App\Models\Memorization::fluencyLevels() as $key => $level)
                        <option value="{{ $key }}" {{ old('nilai') == $key ? 'selected' : '' }}>
                            {{ $level['arabic'] }} - {{ $level['label'] }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-white/40">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
            @error('nilai') <p class="text-rose-400 text-[10px] ml-2">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-emerald-500 py-4 rounded-3xl font-bold shadow-2xl shadow-emerald-500/20 active:scale-95 transition-transform">
                <i class="fas fa-save mr-2"></i>Simpan Hafalan
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('surahSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const juzId = selectedOption.getAttribute('data-juz-id');
        if (juzId) {
            document.getElementById('juzSelect').value = juzId;
        }
    });
</script>

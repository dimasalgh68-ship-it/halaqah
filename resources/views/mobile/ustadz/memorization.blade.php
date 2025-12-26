@extends('layouts.mobile')

@section('content')
<div class="px-6 pt-12 pb-24">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('mobile.ustadz.dashboard') }}" class="w-10 h-10 rounded-full glass flex items-center justify-center">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold">Input Setoran</h1>
    </div>

    <!-- Form -->
    <form id="memorizationForm" class="space-y-6">
        @csrf
        <!-- Student Selection -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Pilih Santri</label>
            <select name="student_id" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white appearance-none focus:ring-2 focus:ring-emerald-400">
                <option value="">-- Pilih Santri --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Surah Selection -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Surah</label>
            <div class="relative">
                <select name="surah_id" id="surahSelect" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white appearance-none focus:ring-2 focus:ring-emerald-400">
                    <option value="">-- Pilih Surah --</option>
                    @foreach($surahs as $surah)
                        <option value="{{ $surah->id }}" data-max="{{ $surah->ayat_count }}" data-juz-id="{{ $surah->juz_id }}">{{ $surah->number }}. {{ $surah->name_latin }} ({{ $surah->ayat_count }} Ayat)</option>
                    @endforeach
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-white/40">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
        </div>

        <!-- Juz Selection -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Juz</label>
            <div class="relative">
                <select name="juz_id" id="juzSelect" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white appearance-none focus:ring-2 focus:ring-emerald-400">
                    <option value="">-- Pilih Juz --</option>
                    @foreach($juzs as $juz)
                        <option value="{{ $juz->id }}">Juz {{ $juz->number }} - {{ $juz->name_latin }}</option>
                    @endforeach
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-white/40">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
        </div>

        <!-- Ayat Range -->
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Ayat Awal</label>
                <input type="number" name="ayat_awal" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white focus:ring-2 focus:ring-emerald-400" placeholder="0">
            </div>
            <div class="space-y-2">
                <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Ayat Akhir</label>
                <input type="number" name="ayat_akhir" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white focus:ring-2 focus:ring-emerald-400" placeholder="0">
            </div>
        </div>

        <!-- Jenis -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Jenis Setoran</label>
            <div class="grid grid-cols-2 gap-4">
                <label class="flex items-center justify-center gap-2 glass p-4 rounded-3xl cursor-pointer has-[:checked]:bg-emerald-500 has-[:checked]:text-white">
                    <input type="radio" name="jenis" value="Ziyadah" checked class="hidden">
                    <span>Ziyadah</span>
                </label>
                <label class="flex items-center justify-center gap-2 glass p-4 rounded-3xl cursor-pointer has-[:checked]:bg-amber-500 has-[:checked]:text-white">
                    <input type="radio" name="jenis" value="Murojaah" class="hidden">
                    <span>Murojaah</span>
                </label>
            </div>
        </div>

        <!-- Date -->
        <div class="space-y-2">
            <label class="text-xs text-white/60 ml-2 uppercase tracking-wider">Tanggal</label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full glass bg-emerald-900/50 p-4 rounded-3xl border-none text-white focus:ring-2 focus:ring-emerald-400">
        </div>
    </form>
</div>

<div class="fixed bottom-24 left-6 right-6 z-50">
    <button type="button" onclick="submitMemorization()" class="w-full bg-emerald-500 py-4 rounded-3xl font-bold shadow-2xl shadow-emerald-500/20 active:scale-95 transition-transform">
        Simpan Setoran
    </button>
</div>

<script>
    // Surah to Juz sync
    document.getElementById('surahSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const juzId = selectedOption.getAttribute('data-juz-id');
        if (juzId) {
            document.getElementById('juzSelect').value = juzId;
        }
    });

    async function submitMemorization() {
        const form = document.getElementById('memorizationForm');
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch('/api/ustadz/memorizations', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.status === 'success') {
                alert('Setoran berhasil disimpan!');
                form.reset();
            } else {
                alert('Gagal: ' + (result.message || 'Cek kembali inputan Anda'));
            }
        } catch (err) {
            alert('Kesalahan sistem saat menyimpan data');
        }
    }
</script>
@endsection

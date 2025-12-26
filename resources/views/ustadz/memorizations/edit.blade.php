@extends('layouts.sbadmin')

@section('title', 'Edit Catatan Hafalan')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Catatan Hafalan</h1>
        <a href="{{ route('ustadz.memorizations.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Setoran: {{ $memorization->student->name }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('ustadz.memorizations.update', $memorization) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="student_id" class="font-weight-bold">Santri</label>
                        <select id="student_id" name="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                            <option value="">Pilih Santri</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id', $memorization->student_id) == $student->id ? 'selected' : '' }}>{{ $student->name }} ({{ $student->nis }})</option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tanggal" class="font-weight-bold">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $memorization->tanggal->format('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jenis" class="font-weight-bold">Jenis Hafalan</label>
                        <select id="jenis" name="jenis" class="form-control @error('jenis') is-invalid @enderror" required>
                            <option value="Ziyadah" {{ old('jenis', $memorization->jenis) == 'Ziyadah' ? 'selected' : '' }}>Ziyadah (Tambah Baru)</option>
                            <option value="Murojaah" {{ old('jenis', $memorization->jenis) == 'Murojaah' ? 'selected' : '' }}>Murojaah (Mengulang)</option>
                        </select>
                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="surah_id" class="font-weight-bold">Surah</label>
                        <select id="surah_id" name="surah_id" class="form-control @error('surah_id') is-invalid @enderror" required>
                            <option value="">Pilih Surah</option>
                            @foreach($surahs as $s)
                                <option value="{{ $s->id }}" data-ayat-count="{{ $s->ayat_count }}" data-juz-id="{{ $s->juz_id }}" {{ (old('surah_id', $memorization->surah_id) == $s->id) ? 'selected' : '' }}>{{ $s->number }} - {{ $s->name_latin }} ({{ $s->ayat_count }} ayat)</option>
                            @endforeach
                        </select>
                        @error('surah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small id="surah_info" class="form-text text-muted">Pilih surah untuk melihat jumlah ayat.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="juz_id" class="font-weight-bold">Juz (Opsional)</label>
                        <select id="juz_id" name="juz_id" class="form-control @error('juz_id') is-invalid @enderror">
                            <option value="">Pilih Juz</option>
                            @foreach($juzs as $j)
                                <option value="{{ $j->id }}" {{ old('juz_id', $memorization->juz_id) == $j->id ? 'selected' : '' }}>Juz {{ $j->number }} - {{ $j->name_latin }}</option>
                            @endforeach
                        </select>
                        @error('juz_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="ayat_awal" class="font-weight-bold">Dari Ayat</label>
                        <input type="number" id="ayat_awal" name="ayat_awal" class="form-control @error('ayat_awal') is-invalid @enderror" value="{{ old('ayat_awal', $memorization->ayat_awal) }}" min="1" required>
                        @error('ayat_awal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="ayat_akhir" class="font-weight-bold">Sampai Ayat</label>
                        <input type="number" id="ayat_akhir" name="ayat_akhir" class="form-control @error('ayat_akhir') is-invalid @enderror" value="{{ old('ayat_akhir', $memorization->ayat_akhir) }}" min="1" required>
                        @error('ayat_akhir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small id="ayat_hint" class="form-text text-muted"></small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nilai" class="font-weight-bold">Kelancaran Hafalan (طَلَاقَة الحِفْظ)</label>
                        <select id="nilai" name="nilai" class="form-control @error('nilai') is-invalid @enderror">
                            <option value="">Pilih Kelancaran</option>
                            @foreach(\App\Models\Memorization::fluencyLevels() as $key => $level)
                                <option value="{{ $key }}" {{ old('nilai', $memorization->nilai) == $key ? 'selected' : '' }}>
                                    {{ $level['arabic'] }} - {{ $level['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('nilai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label for="keterangan" class="font-weight-bold">Keterangan (Opsional)</label>
                        <textarea id="keterangan" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan', $memorization->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('ustadz.memorizations.index') }}" class="btn btn-light mr-2">Batal</a>
                    <button type="submit" id="save_button" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Perbarui Hafalan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function(){
        const surahSelect = document.getElementById('surah_id');
        const surahInfo = document.getElementById('surah_info');
        const ayatHint = document.getElementById('ayat_hint');
        const ayatAwal = document.getElementById('ayat_awal');
        const ayatAkhir = document.getElementById('ayat_akhir');
        const saveBtn = document.getElementById('save_button');

        function updateSurahInfo() {
            const opt = surahSelect.options[surahSelect.selectedIndex];
            const ayatCount = opt ? opt.dataset.ayatCount : null;
            const juzId = opt ? opt.dataset.juzId : null;

            if (ayatCount) {
                surahInfo.textContent = `Surah ini memiliki ${ayatCount} ayat.`;
                ayatHint.textContent = `Masukkan angka antara 1 dan ${ayatCount}.`;
                ayatAwal.max = ayatCount;
                ayatAkhir.max = ayatCount;

                // Sync juz only if it's currently empty or we want to force it
                // For edit mode, maybe we don't want to auto-change if it's already set?
                // But usually Surah and Juz are linked.
                if (juzId && !document.getElementById('juz_id').value) {
                    document.getElementById('juz_id').value = juzId;
                }
            } else {
                surahInfo.textContent = 'Pilih surah untuk melihat jumlah ayat and batasan.';
                ayatHint.textContent = '';
                ayatAwal.removeAttribute('max');
                ayatAkhir.removeAttribute('max');
            }
        }

        function validateRange(e) {
            const start = parseInt(ayatAwal.value || '0', 10);
            const end = parseInt(ayatAkhir.value || '0', 10);
            const opt = surahSelect.options[surahSelect.selectedIndex];
            const ayatCount = opt ? parseInt(opt.dataset.ayatCount || '0', 10) : 0;

            // reset custom validity
            ayatAwal.setCustomValidity('');
            ayatAkhir.setCustomValidity('');

            if (start && end && start > end) {
                ayatAwal.setCustomValidity('Ayat awal tidak boleh lebih besar dari ayat akhir.');
                ayatAwal.reportValidity();
                e && e.preventDefault();
                return false;
            }

            if (end && ayatCount && end > ayatCount) {
                ayatAkhir.setCustomValidity('Ayat akhir melebihi jumlah ayat surah.');
                ayatAkhir.reportValidity();
                e && e.preventDefault();
                return false;
            }

            return true;
        }

        surahSelect.addEventListener('change', updateSurahInfo);
        ayatAwal.addEventListener('input', validateRange);
        ayatAkhir.addEventListener('input', validateRange);

        // Prevent submit if validation fails
        saveBtn.addEventListener('click', function(e) {
            if (!validateRange(e)) {
                e.preventDefault();
            }
        });

        // Init
        updateSurahInfo();
    })();
</script>
@endsection

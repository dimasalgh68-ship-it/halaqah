@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@extends('layouts.sbadmin')

@section('title', 'Tetapkan Target Hafalan')

@section('content')

@if($isMobile)
    @include('mobile.ustadz.targets_create')
@else
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('ustadz.targets.index') }}" class="btn btn-white btn-sm border shadow-sm me-3" style="border-radius: 10px;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Tetapkan Target Baru</h1>
                <p class="text-muted mb-0 small">Tahun Akademik: {{ $activeYear->name ?? '-' }}</p>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-4">
                <form action="{{ route('ustadz.targets.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label class="font-weight-bold text-gray-700">Sasaran Target</label>
                            <div class="d-flex gap-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="target_scope" id="scope_individu" value="individu" {{ old('target_scope', 'individu') == 'individu' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="scope_individu">Individu</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="target_scope" id="scope_kelas" value="kelas" {{ old('target_scope') == 'kelas' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="scope_kelas">Per Ruang Kelas</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="target_scope" id="scope_halaqah" value="halaqah" {{ old('target_scope') == 'halaqah' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="scope_halaqah">Seluruh Halaqah</label>
                                </div>
                            </div>

                            <!-- Selector for Individual -->
                            <div id="selector_individu" class="scope-selector {{ old('target_scope', 'individu') != 'individu' ? 'd-none' : '' }}">
                                <select name="student_id" class="form-control select2 @error('student_id') is-invalid @enderror">
                                    <option value="">-- Cari Nama Santri --</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->name }} ({{ $student->classroom }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Selector for Classroom -->
                            <div id="selector_kelas" class="scope-selector {{ old('target_scope') != 'kelas' ? 'd-none' : '' }}">
                                <select name="classroom" class="form-control @error('classroom') is-invalid @enderror">
                                    <option value="">-- Pilih Ruang Kelas --</option>
                                    @foreach($classrooms as $room)
                                        <option value="{{ $room }}" {{ old('classroom') == $room ? 'selected' : '' }}>Kelas {{ $room }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted mt-1 d-block">Target akan diberikan ke semua santri di kelas ini yang ada di halaqah Anda.</small>
                            </div>

                            <!-- Info for Halaqah -->
                            <div id="selector_halaqah" class="scope-selector {{ old('target_scope') != 'halaqah' ? 'd-none' : '' }}">
                                <div class="alert alert-light border mb-0">
                                    <i class="fas fa-users text-primary me-2"></i>Target akan diberikan ke <strong>semua santri ({{ $students->count() }})</strong> di halaqah {{ auth()->user()->halaqah->name }}.
                                </div>
                            </div>

                            @error('student_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            @error('classroom') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="target_juz" class="font-weight-bold text-gray-700">Target Hafalan (Juz)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="target_juz" id="target_juz" class="form-control @error('target_juz') is-invalid @enderror" value="{{ old('target_juz') }}" placeholder="Contoh: 2" required>
                                <span class="input-group-text bg-light border-start-0">JUZ</span>
                            </div>
                            @error('target_juz')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Gunakan desimal (misal 1.5) untuk target tengah juz.</small>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="deadline" class="font-weight-bold text-gray-700">Batas Waktu (Deadline)</label>
                            <input type="date" name="deadline" id="deadline" class="form-control @error('deadline') is-invalid @enderror" value="{{ old('deadline') }}" required>
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-4">
                            <label for="description" class="font-weight-bold text-gray-700">Keterangan / Motivasi</label>
                            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Contoh: Target Selesai Juz Amma untuk semester ini">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4" style="border-style: dashed;">

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); border: none; border-radius: 12px; font-weight: 700;">
                            <i class="fas fa-save me-2"></i>Tetapkan Target Sekarang
                        </button>
                        <a href="{{ route('ustadz.targets.index') }}" class="btn btn-light btn-lg" style="border-radius: 12px; font-weight: 600;">Batal</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-4 p-3 bg-light rounded-3 border">
            <h6 class="font-weight-bold text-gray-800"><i class="fas fa-info-circle text-info me-2"></i>Tips Penetapan Target</h6>
            <ul class="small text-muted mb-0 ps-3">
                <li>Berikan target yang realistis sesuai dengan kemampuan menghafal masing-masing santri.</li>
                <li>Target akan otomatis tercapai jika akumulasi hafalan santri (*total juz completed*) menyamai atau melebihi angka target.</li>
                <li>Gunakan kolom keterangan untuk memberikan catatan khusus atau pesan penyemangat bagi santri.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('input[name="target_scope"]');
        const selectors = document.querySelectorAll('.scope-selector');

        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                // Hide all selectors
                selectors.forEach(s => s.classList.add('d-none'));
                
                // Show relevant selector
                const target = document.getElementById('selector_' + this.value);
                if (target) {
                    target.classList.remove('d-none');
                }
            });
        });
    });
</script>
@endif
@endsection

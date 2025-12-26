@extends('layouts.sbadmin')

@section('title', 'Catat Absensi')

@section('content')
<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading">
        <h1 class="page-title">Catat Absensi</h1>
        <p class="page-subtitle">Tambah data kehadiran santri</p>
    </div>
    <a href="{{ route('ustadz.attendances.index') }}" class="btn btn-secondary" style="border-radius: 12px; padding: 0.75rem 1.5rem; font-weight: 600;">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Form Card -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clipboard-check me-2"></i>Form Absensi
            </div>
            <div class="card-body">
                <form action="{{ route('ustadz.attendances.store') }}" method="POST">
                    @csrf

                    <!-- Santri -->
                    <div class="mb-4">
                        <label for="student_id" class="form-label" style="font-weight: 600; color: #5a5c69;">
                            <i class="fas fa-user me-2"></i>Santri <span class="text-danger">*</span>
                        </label>
                        <select id="student_id" name="student_id" class="form-select" style="border-radius: 10px; padding: 0.75rem;" required>
                            <option value="">-- Pilih Santri --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->classroom }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="text-danger mt-2" style="font-size: 0.875rem;">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-4">
                        <label for="tanggal" class="form-label" style="font-weight: 600; color: #5a5c69;">
                            <i class="fas fa-calendar-alt me-2"></i>Tanggal <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control" style="border-radius: 10px; padding: 0.75rem;" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="text-danger mt-2" style="font-size: 0.875rem;">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Status Kehadiran -->
                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #5a5c69;">
                            <i class="fas fa-info-circle me-2"></i>Status Kehadiran <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-3 flex-wrap">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_hadir" value="Hadir" {{ old('status', 'Hadir') == 'Hadir' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_hadir" style="cursor: pointer;">
                                    <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600;">
                                        <i class="fas fa-check-circle me-1"></i>Hadir
                                    </span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_izin" value="Izin" {{ old('status') == 'Izin' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_izin" style="cursor: pointer;">
                                    <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600;">
                                        <i class="fas fa-info-circle me-1"></i>Izin
                                    </span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_sakit" value="Sakit" {{ old('status') == 'Sakit' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_sakit" style="cursor: pointer;">
                                    <span class="badge" style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600;">
                                        <i class="fas fa-heartbeat me-1"></i>Sakit
                                    </span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_alpha" value="Alpha" {{ old('status') == 'Alpha' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_alpha" style="cursor: pointer;">
                                    <span class="badge" style="background: #fee2e2; color: #991b1b; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600;">
                                        <i class="fas fa-times-circle me-1"></i>Alpha
                                    </span>
                                </label>
                            </div>
                        </div>
                        @error('status')
                            <div class="text-danger mt-2" style="font-size: 0.875rem;">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label" style="font-weight: 600; color: #5a5c69;">
                            <i class="fas fa-comment me-2"></i>Keterangan (Opsional)
                        </label>
                        <textarea id="keterangan" name="keterangan" class="form-control" rows="4" style="border-radius: 10px;" placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="text-danger mt-2" style="font-size: 0.875rem;">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('ustadz.attendances.index') }}" class="btn btn-secondary" style="border-radius: 10px; padding: 0.75rem 1.5rem; font-weight: 600;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 10px; padding: 0.75rem 1.5rem; font-weight: 600;">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="col-lg-4">
        <div class="card" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white;">
            <div class="card-body">
                <h5 class="card-title" style="color: white; font-weight: 700;">
                    <i class="fas fa-info-circle me-2"></i>Informasi
                </h5>
                <hr style="border-color: rgba(255,255,255,0.3);">
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Hadir:</strong> Santri mengikuti halaqah
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Izin:</strong> Santri tidak hadir dengan izin
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-heartbeat me-2"></i>
                        <strong>Sakit:</strong> Santri tidak hadir karena sakit
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-times-circle me-2"></i>
                        <strong>Alpha:</strong> Santri tidak hadir tanpa keterangan
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.sbadmin')

@section('title', 'Edit Absensi')

@section('content')
<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading">
        <h1 class="page-title">Edit Absensi</h1>
        <p class="page-subtitle">Perbarui data kehadiran santri</p>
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
                <i class="fas fa-edit me-2"></i>Form Edit Absensi
            </div>
            <div class="card-body">
                <form action="{{ route('ustadz.attendances.update', $attendance) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Santri (Disabled) -->
                    <div class="mb-4">
                        <label for="student_id" class="form-label" style="font-weight: 600; color: #5a5c69;">
                            <i class="fas fa-user me-2"></i>Santri
                        </label>
                        <select id="student_id" class="form-select" style="border-radius: 10px; padding: 0.75rem; background-color: #e9ecef;" disabled>
                            <option value="{{ $attendance->student_id }}">{{ $attendance->student->name }}</option>
                        </select>
                        <input type="hidden" name="student_id" value="{{ $attendance->student_id }}">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Nama santri tidak dapat diubah
                        </small>
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-4">
                        <label for="tanggal" class="form-label" style="font-weight: 600; color: #5a5c69;">
                            <i class="fas fa-calendar-alt me-2"></i>Tanggal <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control" style="border-radius: 10px; padding: 0.75rem;" value="{{ old('tanggal', $attendance->tanggal) }}" required>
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
                                <input class="form-check-input" type="radio" name="status" id="status_hadir" value="Hadir" {{ old('status', $attendance->status) == 'Hadir' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_hadir" style="cursor: pointer;">
                                    <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600;">
                                        <i class="fas fa-check-circle me-1"></i>Hadir
                                    </span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_izin" value="Izin" {{ old('status', $attendance->status) == 'Izin' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_izin" style="cursor: pointer;">
                                    <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600;">
                                        <i class="fas fa-info-circle me-1"></i>Izin
                                    </span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_sakit" value="Sakit" {{ old('status', $attendance->status) == 'Sakit' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_sakit" style="cursor: pointer;">
                                    <span class="badge" style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600;">
                                        <i class="fas fa-heartbeat me-1"></i>Sakit
                                    </span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_alpha" value="Alpha" {{ old('status', $attendance->status) == 'Alpha' ? 'checked' : '' }}>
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
                        <textarea id="keterangan" name="keterangan" class="form-control" rows="4" style="border-radius: 10px;" placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan', $attendance->keterangan) }}</textarea>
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
                            <i class="fas fa-save me-2"></i>Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="col-lg-4">
        <div class="card" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); color: white;">
            <div class="card-body">
                <h5 class="card-title" style="color: white; font-weight: 700;">
                    <i class="fas fa-lightbulb me-2"></i>Tips
                </h5>
                <hr style="border-color: rgba(255,255,255,0.3);">
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <i class="fas fa-check me-2"></i>
                        Pastikan tanggal sudah benar
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check me-2"></i>
                        Pilih status kehadiran yang sesuai
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-check me-2"></i>
                        Tambahkan keterangan jika diperlukan
                    </li>
                </ul>
            </div>
        </div>

        <!-- Data Info -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title" style="font-weight: 700; color: #5a5c69;">
                    <i class="fas fa-info-circle me-2"></i>Informasi Data
                </h6>
                <hr>
                <div class="mb-2">
                    <small class="text-muted">Santri:</small>
                    <div style="font-weight: 600; color: #5a5c69;">{{ $attendance->student->name }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Kelas:</small>
                    <div style="font-weight: 600; color: #5a5c69;">{{ $attendance->student->classroom }}</div>
                </div>
                <div>
                    <small class="text-muted">Tanggal Awal:</small>
                    <div style="font-weight: 600; color: #5a5c69;">{{ \Carbon\Carbon::parse($attendance->tanggal)->format('d M Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

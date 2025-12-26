@extends('layouts.sbadmin')

@section('title', 'Detail Halaqah - ' . $halaqah->name)

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Halaqah: {{ $halaqah->name }}</h1>
        <a href="{{ route('admin.halaqahs.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row">
        <!-- Info Card -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 border-0" style="border-radius: 15px;">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center shadow-lg" style="width: 100px; height: 100px; font-size: 2.5rem; background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%) !important;">
                            <i class="fas fa-mosque"></i>
                        </div>
                    </div>
                    <h4 class="font-weight-bold text-gray-900 mb-1">{{ $halaqah->name }}</h4>
                    <p class="text-muted mb-4">Kelompok Halaqah</p>

                    <div class="text-left px-3">
                        <div class="small font-weight-bold text-muted text-uppercase mb-1">Ustadz Pengampu</div>
                        <div class="h6 mb-3 text-gray-800 d-flex align-items-center">
                            <i class="fas fa-user-tie text-primary mr-2"></i>
                            {{ $halaqah->user->name ?? 'Belum ditentukan' }}
                        </div>

                        <div class="small font-weight-bold text-muted text-uppercase mb-1">Total Santri</div>
                        <div class="h6 mb-3 text-gray-800 d-flex align-items-center">
                            <i class="fas fa-users text-info mr-2"></i>
                            {{ $halaqah->students->count() }} Orang
                        </div>

                        <div class="small font-weight-bold text-muted text-uppercase mb-1">Dibuat Pada</div>
                        <div class="h6 mb-0 text-gray-800">
                            {{ $halaqah->created_at->format('d M Y') }}
                        </div>
                    </div>

                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.halaqahs.edit', $halaqah) }}" class="btn btn-warning btn-sm px-3 text-white">
                            <i class="fas fa-edit mr-1"></i> Edit Halaqah
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Students List Column -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4 border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-graduate mr-2"></i>Daftar Santri Anggota</h6>
                    <a href="{{ route('admin.halaqahs.assign', $halaqah) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                        <i class="fas fa-user-plus mr-1"></i> Pilih Santri
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 border-0">NIS</th>
                                    <th class="py-3 border-0">NAMA SANTRI</th>
                                    <th class="py-3 border-0">KELAS</th>
                                    <th class="pe-4 py-3 text-end border-0">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($halaqah->students as $student)
                                    <tr>
                                        <td class="ps-4 py-3 text-muted small">{{ $student->nis }}</td>
                                        <td class="py-3">
                                            <div class="font-weight-bold text-gray-800">{{ $student->name }}</div>
                                            <div class="small text-muted">{{ $student->asrama ?? '-' }}</div>
                                        </td>
                                        <td class="py-3">
                                            <span class="badge badge-light border">{{ $student->classroom }}</span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-circle btn-light border text-primary" title="Detail Santri">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-user-slash fa-3x mb-3 text-gray-200"></i>
                                                <p>Belum ada santri di halaqah ini.</p>
                                                <a href="{{ route('admin.students.create', ['halaqah_id' => $halaqah->id]) }}" class="btn btn-sm btn-outline-primary mt-2">
                                                    <i class="fas fa-plus mr-1"></i> Tambah Santri
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

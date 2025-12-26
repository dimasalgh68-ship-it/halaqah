@extends('layouts.sbadmin')

@section('title', 'Detail Ustadz - ' . $ustadz->name)

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Profil Ustadz: {{ $ustadz->name }}</h1>
    <a href="{{ route('admin.ustadz.index') }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i> Kembali
    </a>
</div>

<div class="row">
    <!-- Profil Card -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px; overflow: hidden;">
            <div class="card-body text-center py-5" style="background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);">
                <div class="mb-3">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px; font-size: 2rem; background: #0f766e !important;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
                <h4 class="font-weight-bold text-gray-900 mb-1">{{ $ustadz->name }}</h4>
                <p class="text-muted small mb-4">{{ $ustadz->email }}</p>
                
                <div class="text-left px-3">
                    <div class="p-3 bg-light rounded-3 mb-3">
                        <label class="small font-weight-bold text-muted text-uppercase d-block mb-1">Status Halaqah</label>
                        @if($ustadz->halaqah)
                            <div class="h6 mb-0 text-teal font-weight-bold">
                                <i class="fas fa-mosque mr-1"></i> {{ $ustadz->halaqah->name }}
                            </div>
                        @else
                            <div class="text-danger small italic"><i class="fas fa-exclamation-circle mr-1"></i> Belum Mengampu Halaqah</div>
                        @endif
                    </div>

                    <div class="p-3 bg-light rounded-3">
                        <label class="small font-weight-bold text-muted text-uppercase d-block mb-1">Total Santri</label>
                        <div class="h5 mb-0 text-gray-800 font-weight-bold">
                            {{ $ustadz->halaqah ? $ustadz->halaqah->students->count() : 0 }} <small class="font-weight-normal text-muted">Santri</small>
                        </div>
                    </div>
                </div>

                <div class="mt-4 px-3">
                    <a href="{{ route('admin.ustadz.edit', $ustadz) }}" class="btn btn-outline-primary btn-sm btn-block" style="border-radius: 8px;">
                        <i class="fas fa-edit mr-1"></i> Edit Akun
                    </a>
                </div>
            </div>
        </div>

        @if(!$ustadz->halaqah)
            <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 12px;">
                <h6 class="font-weight-bold"><i class="fas fa-info-circle mr-1"></i> Belum Ada Halaqah</h6>
                <p class="small mb-2">Ustadz ini belum dihubungkan dengan kelompok halaqah. Silakan buat halaqah baru atau hubungkan di menu Halaqah.</p>
                <a href="{{ route('admin.halaqahs.create', ['user_id' => $ustadz->id]) }}" class="btn btn-sm btn-warning font-weight-bold">Buat Halaqah</a>
            </div>
        @endif
    </div>

    <!-- Students List -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-user-graduate mr-2 text-primary"></i>Daftar Santri Diampu</h6>
                @if($ustadz->halaqah)
                    <a href="{{ route('admin.students.create', ['halaqah_id' => $ustadz->halaqah->id]) }}" class="btn btn-sm btn-primary" style="border-radius: 8px;">
                        <i class="fas fa-plus fa-sm"></i> Tambah Santri
                    </a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 border-0">NIS</th>
                                <th class="py-3 border-0">NAMA SANTRI</th>
                                <th class="py-3 border-0">PROGRES</th>
                                <th class="pe-4 py-3 text-end border-0">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($ustadz->halaqah && $ustadz->halaqah->students->count() > 0)
                                @foreach($ustadz->halaqah->students as $student)
                                    <tr>
                                        <td class="ps-4 py-3 text-muted small">{{ $student->nis }}</td>
                                        <td class="py-3">
                                            <div class="font-weight-bold text-gray-900">{{ $student->name }}</div>
                                            <div class="small text-muted">{{ $student->classroom }}</div>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <span class="mr-2 small font-weight-bold">{{ $student->total_juz_completed ?? 0 }} Juz</span>
                                                <div class="progress flex-grow-1" style="height: 5px; width: 60px;">
                                                    <div class="progress-bar bg-success" style="width: {{ ($student->total_juz_completed / 30) * 100 }}%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-light border text-primary" style="border-radius: 8px;" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <img src="https://illustrations.popsy.co/gray/crashed-error.svg" style="width: 120px;" class="mb-3 opacity-50">
                                        <p class="text-muted">Tidak ada santri yang terhubung.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

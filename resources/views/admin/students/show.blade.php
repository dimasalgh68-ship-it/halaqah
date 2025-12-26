@extends('layouts.sbadmin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Santri</h1>
        <div>
            @if(auth()->user()->hasRole('ustadz'))
            <a href="{{ route('ustadz.reports.student.pdf', $student) }}" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm me-2">
                <i class="fas fa-file-pdf fa-sm text-white-50 mr-1"></i> Cetak Raport
            </a>
            @endif
            <a href="{{ route('admin.students.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Profil Santri -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Profil Santri</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="small font-weight-bold text-gray-600 uppercase">Nama Lengkap</label>
                    <div class="h5 font-weight-bold text-gray-800">{{ $student->name }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="small font-weight-bold text-gray-600 uppercase">NIS</label>
                    <div class="h5 text-gray-800">{{ $student->nis }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="small font-weight-bold text-gray-600 uppercase">Kelas/Jenjang</label>
                    <div class="h5 text-gray-800">{{ $student->classroom }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="small font-weight-bold text-gray-600 uppercase">Asrama/Kamar</label>
                    <div class="h5 text-gray-800">{{ $student->asrama ?? '-' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="small font-weight-bold text-gray-600 uppercase">No. HP Orang Tua</label>
                    <div class="h5 text-gray-800">{{ $student->phone ?? '-' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="small font-weight-bold text-gray-600 uppercase">Status</label>
                    <div class="mb-2">
                        <span class="badge {{ $student->status == 'Aktif' ? 'badge-success' : ($student->status == 'Alumni' ? 'badge-info' : 'badge-danger') }}">
                            {{ $student->status }}
                        </span>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="small font-weight-bold text-gray-600 uppercase">Halaqah</label>
                    <div class="h5 font-weight-bold text-primary">
                        <i class="fas fa-mosque mr-1"></i>
                        {{ $student->halaqah->name ?? 'Belum ada' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Hafalan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Hafalan (Ziyadah & Murojaah)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="bg-gray-100">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Surah</th>
                            <th>Ayat</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($student->memorizations->sortByDesc('tanggal') as $memo)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($memo->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $memo->jenis == 'Ziyadah' ? 'badge-success' : 'badge-primary' }}">
                                        {{ $memo->jenis }}
                                    </span>
                                </td>
                                <td class="font-weight-bold">{{ $memo->surah }}</td>
                                <td>{{ $memo->ayat_awal }} - {{ $memo->ayat_akhir }}</td>
                                <td class="text-muted italic small">{{ $memo->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada riwayat hafalan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Riwayat Absensi -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Absensi Halaqah</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="bg-gray-100">
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($student->attendances->sortByDesc('tanggal') as $attendance)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($attendance->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge 
                                        {{ $attendance->status == 'Hadir' ? 'badge-success' : 
                                           ($attendance->status == 'Izin' ? 'badge-primary' : 
                                           ($attendance->status == 'Sakit' ? 'badge-warning' : 'badge-danger')) }}">
                                        {{ $attendance->status }}
                                    </span>
                                </td>
                                <td class="text-muted italic small">{{ $attendance->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada riwayat absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

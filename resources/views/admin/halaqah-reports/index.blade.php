@extends('layouts.sbadmin')

@section('title', 'Manajemen Rekapan Halaqah')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Monitoring Rekapan Bulanan</h1>
    <p class="mb-0 text-muted">Daftar setoran rekapan dari seluruh Ustadz pengampu.</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8f9fc;">
                    <tr>
                        <th class="ps-4 py-3 border-0">HALAQAH / USTADZ</th>
                        <th class="py-3 border-0">PERIODE</th>
                        <th class="py-3 border-0">STATISTIK</th>
                        <th class="py-3 border-0 text-center">PRESENSI</th>
                        <th class="py-3 border-0 text-center">STATUS</th>
                        <th class="pe-4 py-3 border-0 text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="font-weight-bold text-gray-900">{{ $report->halaqah->name }}</div>
                                <div class="small text-muted">{{ $report->ustadz->name }}</div>
                            </td>
                            <td class="py-3">
                                {{ Carbon\Carbon::create()->month($report->month)->translatedFormat('F') }} {{ $report->year }}
                            </td>
                            <td class="py-3">
                                <span class="badge bg-light text-dark border">{{ $report->total_students }} Santri</span>
                                <span class="badge bg-light text-dark border">{{ $report->total_setoran }} Setoran</span>
                            </td>
                            <td class="py-3 text-center">
                                <div class="font-weight-bold {{ $report->avg_attendance > 80 ? 'text-success' : 'text-warning' }}">
                                    {{ $report->avg_attendance }}%
                                </div>
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge {{ $report->status === 'approved' ? 'bg-success' : ($report->status === 'rejected' ? 'bg-danger' : 'bg-info') }} px-3 py-2" style="border-radius: 50px;">
                                    {{ strtoupper($report->status) }}
                                </span>
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <div class="dropdown no-arrow">
                                    <button class="btn btn-sm btn-white border shadow-sm dropdown-toggle" type="button" id="dropdownMenuButton{{ $report->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 8px;">
                                        Ubah Status
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in text-center" aria-labelledby="dropdownMenuButton{{ $report->id }}">
                                        <form action="{{ route('admin.halaqah-reports.update-status', $report) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" name="status" value="approved" class="dropdown-item text-success font-weight-bold">✓ APPROVE</button>
                                            <button type="submit" name="status" value="rejected" class="dropdown-item text-danger font-weight-bold">✗ REJECT</button>
                                            <button type="submit" name="status" value="submitted" class="dropdown-item text-muted">RESET STATUS</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <p class="text-muted">Belum ada setoran rekapan bulanan dari para Ustadz.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $reports->links() }}
</div>
@endsection

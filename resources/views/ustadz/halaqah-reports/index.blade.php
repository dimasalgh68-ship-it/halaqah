@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@extends('layouts.sbadmin')

@section('title', 'Setoran Rekapan Bulanan')

@section('content')

@if($isMobile)
    @include('mobile.ustadz.reports_content')
@else
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Rekapan Bulanan Halaqah</h1>
        <p class="text-muted">Setorkan laporan perkembangan halaqah setiap akhir bulan kepada Admin.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <!-- Submit Current Month Section -->
    <div class="col-lg-12 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 15px; background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white;">
            <div class="card-body p-4">
                @if(!$currentReport || $currentReport->status === 'pending')
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="font-weight-bold mb-2">Siap untuk Setoran Rekapan?</h4>
                            <p class="mb-0 opacity-75">Sistem akan merangkum otomatis data hafalan dan presensi bulan <strong>{{ date('F Y') }}</strong>.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <button type="button" class="btn btn-light btn-lg px-4" style="border-radius: 12px; font-weight: 700; color: #0f766e;" data-bs-toggle="modal" data-bs-target="#submitReportModal">
                                <i class="fas fa-paper-plane me-2"></i>Setorkan Sekarang
                            </button>
                        </div>
                    </div>
                @else
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="font-weight-bold mb-2"><i class="fas fa-check-double me-2"></i>Rekapan Bulan Ini Sudah Disetor</h4>
                            <p class="mb-0 opacity-75">Terima kasih! Rekapan bulan {{ date('F Y') }} telah dikirim pada {{ $currentReport->submitted_at->format('d M Y, H:i') }}.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <span class="badge bg-white text-success px-4 py-2" style="border-radius: 50px; font-size: 0.9rem;">
                                STATUS: {{ strtoupper($currentReport->status) }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="col-lg-12">
        <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-history me-2"></i>Riwayat Setoran Laporan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: #f8f9fc;">
                            <tr>
                                <th class="ps-4 py-3 border-0">PERIODE</th>
                                <th class="py-3 border-0">TOTAL SANTRI</th>
                                <th class="py-3 border-0">TOTAL SETORAN</th>
                                <th class="py-3 border-0 text-center">PRESENSI RATA-RATA</th>
                                <th class="py-3 border-0 text-center">STATUS</th>
                                <th class="pe-4 py-3 border-0 text-end">WAKTU SETOR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reports as $report)
                                <tr>
                                    <td class="ps-4 py-3 font-weight-bold text-gray-900">
                                        {{ Carbon\Carbon::create()->month($report->month)->translatedFormat('F') }} {{ $report->year }}
                                    </td>
                                    <td class="py-3">{{ $report->total_students }} Santri</td>
                                    <td class="py-3">{{ $report->total_setoran }} Kali</td>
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
                                    <td class="pe-4 py-3 text-end text-muted small">
                                        {{ $report->submitted_at ? $report->submitted_at->format('d/m/Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="https://illustrations.popsy.co/gray/waiting-for-notification.svg" style="width: 150px;" class="mb-3 opacity-50">
                                        <p class="text-muted">Belum ada riwayat rekapan yang disetorkan.</p>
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
    </div>
</div>

<!-- Modal Submit Report -->
<div class="modal fade" id="submitReportModal" tabindex="-1" aria-labelledby="submitReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold text-gray-800" id="submitReportModalLabel">Konfirmasi Setoran Rekapan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('ustadz.halaqah-reports.submit') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted small">Anda akan menyetorkan seluruh rekapan performa halaqah bulan ini kepada Admin. Pastikan absensi dan setoran hari ini sudah terinput semua.</p>
                    <div class="mb-3">
                        <label for="notes" class="font-weight-bold text-gray-700 small">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Misal: Kendala bulan ini ada pada santri A yang sakit..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" style="border-radius: 10px; background: #0f766e; border: none;">Ya, Setorkan Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@extends('layouts.sbadmin')

@section('title', 'Laporan Santri: ' . $student->name)

@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@section('content')

@if($isMobile)
    @include('mobile.ustadz.student_report_content')
@else
    <div class="container-fluid">
        <!-- Breadcrumb & Actions -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Laporan Perkembangan Santri</h1>
            <div class="d-flex gap-2">
                <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary shadow-sm">
                    <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i> Kembali
                </a>
                <a href="{{ route('ustadz.reports.student.pdf', $student) }}" class="btn btn-sm btn-danger shadow-sm">
                    <i class="fas fa-file-pdf fa-sm text-white-50 mr-1"></i> Unduh PDF
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Summary Column -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">Informasi Santri</h6>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                             <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; font-weight: 700;">
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </div>
                        </div>
                        <h5 class="font-weight-bold">{{ $student->name }}</h5>
                        <p class="text-muted small">NIS: {{ $student->nist ?? '-' }} | Kelompok: {{ $halaqah->name ?? '-' }}</p>
                        
                        <hr>
                        
                        <div class="row text-center mt-4">
                            <div class="col">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kehadiran (H)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $attendance['Hadir'] ?? 0 }}</div>
                            </div>
                            <div class="col">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Setoran</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $memorizations->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Column -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Riwayat Setoran Bulan Ini ({{ $period }})</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Surah</th>
                                        <th>Ayat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($memorizations as $memo)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($memo->tanggal)->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge {{ $memo->jenis == 'Ziyadah' ? 'badge-success' : 'badge-primary' }}">
                                                {{ $memo->jenis }}
                                            </span>
                                        </td>
                                        <td>{{ $memo->surah }}</td>
                                        <td>{{ $memo->ayat_awal }} - {{ $memo->ayat_akhir }}</td>
                                    </tr>
                                    @endforeach
                                    @if($memorizations->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center text-muted italic">Tidak ada setoran.</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection

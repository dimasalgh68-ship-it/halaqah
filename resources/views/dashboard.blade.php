@extends('layouts.sbadmin')

@section('title', 'Dashboard')

@section('content')
<!-- Page Heading -->
<div class="page-heading">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Selamat datang di Sistem Manajemen Halaqah</p>
</div>

<!-- Content Row - Statistics -->
<div class="row">
    <!-- Total Santri Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="stats-label">Total Santri</div>
                        <div class="stats-value">{{ $totalStudents }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Hafalan Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card success">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="stats-label" style="color: #1cc88a;">Total Hafalan</div>
                        <div class="stats-value">{{ $totalMemorizations }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book-quran stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ziyadah Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card info">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="stats-label" style="color: #36b9cc;">Ziyadah</div>
                        <div class="stats-value">{{ $latestMemorizations->where('jenis', 'Ziyadah')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-plus-circle stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Muroja'ah Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card warning">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="stats-label" style="color: #f6c23e;">Muroja'ah</div>
                        <div class="stats-value">{{ $latestMemorizations->where('jenis', 'Muroja\'ah')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-sync-alt stats-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row - Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i>Aktivitas Hafalan Terakhir</span>
                @if(auth()->user()->hasRole('ustadz'))
                    <a href="{{ route('ustadz.memorizations.index') }}" class="btn btn-sm" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 8px; padding: 0.5rem 1rem;">
                        <i class="fas fa-eye me-1"></i> Lihat Semua
                    </a>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead style="background: #f8f9fc;">
                            <tr>
                                <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                                    <i class="fas fa-calendar-alt me-2"></i>TANGGAL
                                </th>
                                <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                                    <i class="fas fa-user me-2"></i>SANTRI
                                </th>
                                <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                                    <i class="fas fa-book me-2"></i>SURAH
                                </th>
                                <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                                    <i class="fas fa-tag me-2"></i>JENIS
                                </th>
                                <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                                    <i class="fas fa-star me-2"></i>NILAI
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestMemorizations as $memo)
                                <tr style="border-bottom: 1px solid #e3e6f0;">
                                    <td style="padding: 1rem; color: #858796;">
                                        {{ \Carbon\Carbon::parse($memo->tanggal)->format('d M Y') }}
                                    </td>
                                    <td style="padding: 1rem;">
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.85rem;">
                                                {{ strtoupper(substr($memo->student->name, 0, 1)) }}
                                            </div>
                                            <span style="font-weight: 600; color: #5a5c69;">{{ $memo->student->name }}</span>
                                        </div>
                                    </td>
                                    <td style="padding: 1rem; color: #5a5c69; font-weight: 500;">
                                        {{ $memo->surah }}
                                    </td>
                                    <td style="padding: 1rem;">
                                        @if($memo->jenis == 'Ziyadah')
                                            <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                                <i class="fas fa-plus-circle me-1"></i>Ziyadah
                                            </span>
                                        @else
                                            <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                                <i class="fas fa-sync-alt me-1"></i>Muroja'ah
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 1rem;">
                                        <div class="d-flex align-items-center">
                                            @php
                                                $nilai = $memo->nilai ?? 0;
                                                $color = $nilai >= 80 ? '#1cc88a' : ($nilai >= 60 ? '#f6c23e' : '#e74a3b');
                                            @endphp
                                            <div style="width: 50px; height: 50px; border-radius: 50%; background: {{ $color }}20; display: flex; align-items: center; justify-content: center; font-weight: 700; color: {{ $color }}; font-size: 1rem;">
                                                {{ $nilai }}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center" style="padding: 3rem; color: #858796;">
                                        <i class="fas fa-inbox fa-3x mb-3" style="color: #dddfeb;"></i>
                                        <p class="mb-0">Belum ada aktivitas hafalan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $latestMemorizations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bolt me-2"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="row">
                    @if(auth()->user()->hasRole('admin'))
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('admin.students.create') }}" class="btn btn-lg w-100" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 12px; padding: 1.25rem; font-weight: 600;">
                                <i class="fas fa-user-plus fa-2x mb-2 d-block"></i>
                                Tambah Santri Baru
                            </a>
                        </div>
                    @endif
                    
                    @if(auth()->user()->hasRole('ustadz'))
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('ustadz.memorizations.create') }}" class="btn btn-lg w-100" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); color: white; border: none; border-radius: 12px; padding: 1.25rem; font-weight: 600;">
                                <i class="fas fa-book-quran fa-2x mb-2 d-block"></i>
                                Catat Hafalan
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('ustadz.attendances.create') }}" class="btn btn-lg w-100" style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); color: white; border: none; border-radius: 12px; padding: 1.25rem; font-weight: 600;">
                                <i class="fas fa-clipboard-check fa-2x mb-2 d-block"></i>
                                Catat Presensi
                            </a>
                        </div>
                    @endif
                    
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('profile.edit') }}" class="btn btn-lg w-100" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); color: white; border: none; border-radius: 12px; padding: 1.25rem; font-weight: 600;">
                            <i class="fas fa-user-cog fa-2x mb-2 d-block"></i>
                            Pengaturan Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


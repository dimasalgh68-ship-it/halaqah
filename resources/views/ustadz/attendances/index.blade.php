@extends('layouts.sbadmin')

@section('title', 'Daftar Absensi')

@section('content')
<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading">
        <h1 class="page-title">Daftar Absensi Halaqah</h1>
        <p class="page-subtitle">Kelola presensi santri halaqah</p>
    </div>
    <a href="{{ route('ustadz.attendances.create') }}" class="btn btn-lg" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 12px; padding: 0.75rem 1.5rem; font-weight: 600;">
        <i class="fas fa-plus-circle me-2"></i>Catat Absensi
    </a>
</div>

<!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; border-left: 4px solid #1cc88a;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Data Table -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-clipboard-check me-2"></i>Data Absensi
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
                            <i class="fas fa-user me-2"></i>NAMA SANTRI
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-2"></i>STATUS
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-comment me-2"></i>KETERANGAN
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-cog me-2"></i>AKSI
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr style="border-bottom: 1px solid #e3e6f0;">
                            <td style="padding: 1rem; color: #858796;">
                                {{ \Carbon\Carbon::parse($attendance->tanggal)->format('d M Y') }}
                            </td>
                            <td style="padding: 1rem;">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.85rem;">
                                        {{ strtoupper(substr($attendance->student->name, 0, 1)) }}
                                    </div>
                                    <span style="font-weight: 600; color: #5a5c69;">{{ $attendance->student->name }}</span>
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                @if($attendance->status == 'Hadir')
                                    <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                        <i class="fas fa-check-circle me-1"></i>Hadir
                                    </span>
                                @elseif($attendance->status == 'Izin')
                                    <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                        <i class="fas fa-info-circle me-1"></i>Izin
                                    </span>
                                @elseif($attendance->status == 'Sakit')
                                    <span class="badge" style="background: #fef3c7; color: #92400e; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                        <i class="fas fa-heartbeat me-1"></i>Sakit
                                    </span>
                                @else
                                    <span class="badge" style="background: #fee2e2; color: #991b1b; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                        <i class="fas fa-times-circle me-1"></i>{{ $attendance->status }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 1rem; color: #858796;">
                                {{ $attendance->keterangan ?? '-' }}
                            </td>
                            <td style="padding: 1rem;">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('ustadz.attendances.edit', $attendance) }}" class="btn btn-sm" style="background: #f6c23e; color: white; border-radius: 8px 0 0 8px; padding: 0.5rem 1rem;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('ustadz.attendances.destroy', $attendance) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background: #e74a3b; color: white; border-radius: 0 8px 8px 0; padding: 0.5rem 1rem;" onclick="return confirm('Hapus data absensi ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center" style="padding: 3rem; color: #858796;">
                                <i class="fas fa-inbox fa-3x mb-3" style="color: #dddfeb;"></i>
                                <p class="mb-0">Belum ada data absensi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-center">
            {{ $attendances->links() }}
        </div>
    </div>
</div>
@endsection

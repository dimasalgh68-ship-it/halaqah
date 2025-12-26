@extends('layouts.sbadmin')

@section('title', 'Daftar Santri')

@section('content')
<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading">
        <h1 class="page-title">Daftar Santri</h1>
        <p class="page-subtitle">Kelola data santri halaqah</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="btn btn-lg" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 12px; padding: 0.75rem 1.5rem; font-weight: 600;">
        <i class="fas fa-plus-circle me-2"></i>Tambah Santri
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
        <i class="fas fa-users me-2"></i>Data Santri
    </div>
    <div class="card-body">
        <style>
            .user-avatar { width: 35px; height: 35px; font-size: .85rem; border-radius: 50%; display:inline-flex; align-items:center; justify-content:center; background:#6c757d; color:#fff; }
            @media (max-width: 575.98px) {
                .table td, .table th { padding: .5rem; font-size: .9rem; }
                .card .user-avatar { width: 36px; height:36px; }
                .card .btn { padding: .25rem .5rem; font-size: .8rem; }
            }
        </style>
        <div class="table-responsive d-none d-sm-block">
            <table class="table table-hover align-middle">
                <thead style="background: #f8f9fc;">
                    <tr>
                        <th class="d-none d-sm-table-cell" style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-id-card me-2"></i>NIS
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-user me-2"></i>NAMA
                        </th>
                        <th class="d-none d-sm-table-cell" style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-school me-2"></i>KELAS
                        </th>
                        <th class="d-none d-sm-table-cell" style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-home me-2"></i>ASRAMA
                        </th>
                        <th class="d-none d-sm-table-cell" style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-mosque me-2"></i>HALAQAH
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-2"></i>STATUS
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-cog me-2"></i>AKSI
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr style="border-bottom: 1px solid #e3e6f0;">
                            <td class="d-none d-sm-table-cell" style="padding: 1rem; color: #858796;">
                                {{ $student->nis }}
                            </td>
                            <td style="padding: 1rem;">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <span style="font-weight: 600; color: #5a5c69;">{{ $student->name }}</span>
                                </div>
                            </td>
                            <td class="d-none d-sm-table-cell" style="padding: 1rem; color: #5a5c69;">
                                {{ $student->classroom }}
                            </td>
                            <td class="d-none d-sm-table-cell" style="padding: 1rem; color: #858796;">
                                {{ $student->asrama ?? '-' }}
                            </td>
                            <td class="d-none d-sm-table-cell" style="padding: 1rem; color: #5a5c69; font-weight: 500;">
                                {{ $student->halaqah->name ?? '-' }}
                            </td>
                            <td style="padding: 1rem;">
                                @if($student->status == 'Aktif')
                                    <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                        <i class="fas fa-check-circle me-1"></i>Aktif
                                    </span>
                                @elseif($student->status == 'Alumni')
                                    <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                        <i class="fas fa-graduation-cap me-1"></i>Alumni
                                    </span>
                                @else
                                    <span class="badge" style="background: #fee2e2; color: #991b1b; padding: 0.5rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                        <i class="fas fa-times-circle me-1"></i>{{ $student->status }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 1rem;">
                                <div class="dropdown">
                                    <button class="btn btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: #6c757d; color: white; border: none; border-radius: 8px; padding: 0.5rem 1rem;">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('admin.students.show', $student) }}">
                                            <i class="fas fa-eye me-2"></i>Lihat Detail
                                        </a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.students.edit', $student) }}">
                                            <i class="fas fa-edit me-2"></i>Edit
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus santri ini?')">
                                                    <i class="fas fa-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 3rem; color: #858796;">
                                <i class="fas fa-inbox fa-3x mb-3" style="color: #dddfeb;"></i>
                                <p class="mb-0">Belum ada data santri.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile List -->
        <div class="d-block d-sm-none">
            @forelse ($students as $student)
                <div class="card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="d-flex align-items-center mb-1">
                                <div class="user-avatar me-2">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $student->name }}</div>
                                    <div class="text-muted small">{{ $student->classroom ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="small mt-1 text-muted">
                                <span>NIS: </span>{{ $student->nis }}
                                <span class="mx-2">•</span>
                                <span>Asrama: </span>{{ $student->asrama ?? '-' }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div>
                                @if($student->status == 'Aktif')
                                    <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.4rem 0.75rem; border-radius: 50px; font-weight: 600; font-size: 0.72rem;">
                                        <i class="fas fa-check-circle me-1"></i>Aktif
                                    </span>
                                @elseif($student->status == 'Alumni')
                                    <span class="badge" style="background: #dbeafe; color: #1e40af; padding: 0.4rem 0.75rem; border-radius: 50px; font-weight: 600; font-size: 0.72rem;">
                                        <i class="fas fa-graduation-cap me-1"></i>Alumni
                                    </span>
                                @else
                                    <span class="badge" style="background: #fee2e2; color: #991b1b; padding: 0.4rem 0.75rem; border-radius: 50px; font-weight: 600; font-size: 0.72rem;">
                                        <i class="fas fa-times-circle me-1"></i>{{ $student->status }}
                                    </span>
                                @endif
                            </div>
                            <div class="mt-2">
                                <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-primary me-1">Lihat</a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus santri ini?')">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-2x mb-2" style="color: #dddfeb;"></i>
                    <p class="mb-0">Belum ada data santri.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-center">
            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection

@extends('layouts.sbadmin')

@section('title', 'Manajemen Halaqah')

@section('content')
<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading">
        <h1 class="page-title">Manajemen Halaqah</h1>
        <p class="page-subtitle">Kelola kelompok halaqah dan ustadz pengampu</p>
    </div>
    <a href="{{ route('admin.halaqahs.create') }}" class="btn btn-lg" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 12px; padding: 0.75rem 1.5rem; font-weight: 600;">
        <i class="fas fa-plus-circle me-2"></i>Tambah Halaqah
    </a>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 12px; border-left: 5px solid #1cc88a;">
        <i class="fas fa-check-circle me-2 text-success"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 12px; border-left: 5px solid #e74a3b;">
        <i class="fas fa-exclamation-circle me-2 text-danger"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Data Table -->
<div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
    <div class="card-header bg-white py-3 border-0">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-mosque me-2"></i>Daftar Halaqah</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8f9fc;">
                    <tr>
                        <th class="ps-4 py-3" style="color: #5a5c69; font-weight: 700; font-size: 0.85rem; border: none;">NAMA HALAQAH</th>
                        <th class="py-3" style="color: #5a5c69; font-weight: 700; font-size: 0.85rem; border: none;">USTADZ PENGAMPU</th>
                        <th class="py-3 text-center" style="color: #5a5c69; font-weight: 700; font-size: 0.85rem; border: none;">TOTAL SANTRI</th>
                        <th class="pe-4 py-3 text-end" style="color: #5a5c69; font-weight: 700; font-size: 0.85rem; border: none;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($halaqahs as $halaqah)
                        <tr style="border-bottom: 1px solid #f1f1f1;">
                            <td class="ps-4 py-3">
                                <span class="fw-bold text-gray-800">{{ $halaqah->name }}</span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; border: 1px solid #e3e6f0;">
                                        <i class="fas fa-user-tie text-primary small"></i>
                                    </div>
                                    <span class="text-gray-700">{{ $halaqah->user->name ?? 'Belum ada' }}</span>
                                </div>
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge rounded-pill bg-light text-primary border" style="font-weight: 600; padding: 0.5rem 1rem;">
                                    {{ $halaqah->students->count() }} Santri
                                </span>
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <a href="{{ route('admin.halaqahs.show', $halaqah) }}" class="btn btn-sm btn-white text-primary shadow-sm border" style="border-radius: 8px;" title="Lihat Santri">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.halaqahs.edit', $halaqah) }}" class="btn btn-sm btn-white text-warning shadow-sm border" style="border-radius: 8px;" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.halaqahs.destroy', $halaqah) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-white text-danger shadow-sm border" style="border-radius: 8px;" title="Hapus" onclick="return confirm('Yakin ingin menghapus halaqah ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 text-gray-300"></i>
                                    <p class="mb-0">Belum ada data halaqah.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($halaqahs->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-center">
                {{ $halaqahs->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

@extends('layouts.sbadmin')

@section('title', 'Manajemen Ustadz')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Daftar Ustadz Pengampu</h1>
    <a href="{{ route('admin.ustadz.create') }}" class="btn btn-sm btn-primary shadow-sm" style="border-radius: 10px; padding: 10px 20px;">
        <i class="fas fa-plus fa-sm text-white-50 mr-2"></i> Tambah Ustadz
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8f9fc;">
                    <tr>
                        <th class="ps-4 py-3 border-0">NAMA USTADZ</th>
                        <th class="py-3 border-0">EMAIL</th>
                        <th class="py-3 border-0">HALAQAH PENGAMPU</th>
                        <th class="py-3 border-0 text-center">TOTAL SANTRI</th>
                        <th class="pe-4 py-3 border-0 text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ustadzList as $ustadz)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; border: 1px solid #e2e8f0;">
                                        <i class="fas fa-user-tie text-primary"></i>
                                    </div>
                                    <div class="font-weight-bold text-gray-900">{{ $ustadz->name }}</div>
                                </div>
                            </td>
                            <td class="py-3">{{ $ustadz->email }}</td>
                            <td class="py-3">
                                @if($ustadz->halaqah)
                                    <span class="badge bg-teal-light text-teal px-3 py-2" style="border-radius: 50px; background: #e0f2f1; color: #00796b;">
                                        {{ $ustadz->halaqah->name }}
                                    </span>
                                @else
                                    <span class="text-muted small italic">Belum ada halaqah</span>
                                @endif
                            </td>
                            <td class="py-3 text-center">
                                @if($ustadz->halaqah)
                                    <span class="font-weight-bold">{{ $ustadz->halaqah->students()->count() }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <div class="dropdown no-arrow">
                                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $ustadz->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink{{ $ustadz->id }}">
                                        <a class="dropdown-item" href="{{ route('admin.ustadz.show', $ustadz) }}">
                                            <i class="fas fa-eye fa-sm fa-fw mr-2 text-gray-400"></i> Lihat Detail
                                        </a>
                                        <a class="dropdown-item" href="{{ route('admin.ustadz.edit', $ustadz) }}">
                                            <i class="fas fa-edit fa-sm fa-fw mr-2 text-gray-400"></i> Edit Profil
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('admin.ustadz.destroy', $ustadz) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Ustadz ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash fa-sm fa-fw mr-2 text-danger"></i> Hapus Akun
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/gray/waiting-for-notification.svg" style="width: 150px;" class="mb-3 opacity-50">
                                <p class="text-muted">Belum ada data Ustadz yang terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $ustadzList->links() }}
</div>
@endsection

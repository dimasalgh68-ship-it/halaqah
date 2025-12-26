@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@extends('layouts.sbadmin')

@section('title', 'Monitoring Hafalan')

@section('content')

@if($isMobile)
    @include('mobile.ustadz.memorizations_content')
@else
<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading">
        <h1 class="page-title">Monitoring Hafalan</h1>
        <p class="page-subtitle">Kelola catatan hafalan santri</p>
    </div>
    <a href="{{ route('ustadz.memorizations.create') }}" class="btn btn-lg" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 12px; padding: 0.75rem 1.5rem; font-weight: 600;">
        <i class="fas fa-plus-circle me-2"></i>Catat Hafalan Baru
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
        <i class="fas fa-book-quran me-2"></i>Catatan Hafalan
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
                            <i class="fas fa-tag me-2"></i>JENIS
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-book me-2"></i>SURAH
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-list-ol me-2"></i>AYAT
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-star me-2"></i>KELANCARAN
                        </th>
                        <th style="border: none; padding: 1rem; color: #5a5c69; font-weight: 700; font-size: 0.85rem;">
                            <i class="fas fa-cog me-2"></i>AKSI
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($memorizations as $memo)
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
                            <td style="padding: 1rem; color: #5a5c69; font-weight: 500;">
                                {{ $memo->surah }}
                            </td>
                            <td style="padding: 1rem; color: #858796;">
                                {{ $memo->ayat_awal }} - {{ $memo->ayat_akhir }}
                            </td>
                            <td style="padding: 1rem;">
                                @php
                                    $info = $memo->getFluencyInfo();
                                @endphp
                                <div class="px-3 py-2 rounded-pill d-inline-block shadow-sm" style="background: {{ $info['bg'] }}; color: {{ $info['color'] }}; font-weight: 800; border: 1px solid {{ $info['color'] }}20; font-size: 0.85rem;" title="{{ $info['label'] }}">
                                    {{ $info['arabic'] }}
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('ustadz.memorizations.edit', $memo) }}" class="btn btn-sm" style="background: #f6c23e; color: white; border-radius: 8px 0 0 8px; padding: 0.5rem 1rem;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('ustadz.memorizations.destroy', $memo) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background: #e74a3b; color: white; border-radius: 0 8px 8px 0; padding: 0.5rem 1rem;" onclick="return confirm('Yakin ingin menghapus catatan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 3rem; color: #858796;">
                                <i class="fas fa-inbox fa-3x mb-3" style="color: #dddfeb;"></i>
                                <p class="mb-0">Belum ada catatan hafalan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-center">
            {{ $memorizations->links() }}
        </div>
    </div>
</div>
@endif
@endsection

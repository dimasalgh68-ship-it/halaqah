@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@extends('layouts.sbadmin')

@section('title', 'Target Hafalan Santri')

@section('content')

@if($isMobile)
    @include('mobile.ustadz.targets_content')
@else
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading">
        <h1 class="page-title text-primary"><i class="fas fa-bullseye me-2"></i>Target Hafalan</h1>
        <p class="page-subtitle">Tetapkan dan pantau target capaian santri</p>
    </div>
    <a href="{{ route('ustadz.targets.create') }}" class="btn btn-lg" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); color: white; border: none; border-radius: 12px; padding: 0.75rem 1.5rem; font-weight: 600;">
        <i class="fas fa-plus-circle me-2"></i>Tetapkan Target
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; border-left: 5px solid #1cc88a;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
    <div class="card-header bg-white py-3 border-0">
        <h6 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-tasks me-2"></i>Status Target Santri</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8f9fc;">
                    <tr>
                        <th class="ps-4 py-3 border-0">SANTRI</th>
                        <th class="py-3 border-0">TARGET</th>
                        <th class="py-3 border-0">CAPAIAN SAAT INI</th>
                        <th class="py-3 border-0">PROGRES</th>
                        <th class="py-3 border-0 text-center">DEADLINE</th>
                        <th class="py-3 border-0 text-center">MONTHLY BREAK</th>
                        <th class="pe-4 py-3 border-0 text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($targets as $target)
                        @php
                            $student = $target->student;
                            $progress = 0;
                            if ($student && $target->target_juz > 0) {
                                $progress = ($student->total_juz_completed / $target->target_juz) * 100;
                            }
                            $progress = min(100, round($progress, 1));
                            $isOverdue = $target->deadline->isPast() && $progress < 100;
                        @endphp
                        @if(!$student) @continue @endif
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; border: 1px solid #eee;">
                                        <span class="font-weight-bold text-primary">{{ strtoupper(substr($target->student->name, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold text-gray-900">{{ $target->student->name }}</div>
                                        <div class="small text-muted">{{ $target->student->classroom }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="badge bg-primary px-3 py-2" style="border-radius: 50px;">{{ $target->target_juz }} Juz</span>
                            </td>
                            <td class="py-3">
                                <span class="text-gray-800 font-weight-bold">{{ $target->student->total_juz_completed ?? 0 }} Juz</span>
                            </td>
                            <td class="py-3" style="min-width: 150px;">
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1" style="height: 8px; border-radius: 10px; background-color: #f1f1f1;">
                                        <div class="progress-bar {{ $progress >= 100 ? 'bg-success' : ($isOverdue ? 'bg-danger' : 'bg-info') }}" 
                                             role="progressbar" 
                                             style="width: {{ $progress }}%; border-radius: 10px;" 
                                             aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <small class="ms-2 font-weight-bold {{ $progress >= 100 ? 'text-success' : ($isOverdue ? 'text-danger' : 'text-info') }}">
                                        {{ $progress }}%
                                    </small>
                                </div>
                            </td>
                            <td class="py-3 text-center">
                                <div class="small font-weight-bold {{ $isOverdue ? 'text-danger' : 'text-gray-800' }}">
                                    {{ $target->deadline->format('d M Y') }}
                                </div>
                                @if($isOverdue)
                                    <span class="badge bg-danger-light text-danger" style="font-size: 0.6rem; text-transform: uppercase;">Terlambat</span>
                                @endif
                            </td>
                            <td class="py-3 text-center">
                                @if($target->reward_granted_at)
                                    <span class="badge bg-success px-2 py-1" style="border-radius: 50px;">
                                        <i class="fas fa-home me-1"></i> Izin Pulang
                                    </span>
                                    <div class="small text-muted mt-1" style="font-size: 0.7rem;">Diberikan: {{ $target->reward_granted_at->format('d/m') }}</div>
                                @elseif($progress >= 100)
                                    <form action="{{ route('ustadz.targets.grantReward', $target) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success animate-pulse" style="border-radius: 50px; font-size: 0.75rem; font-weight: 700;">
                                            <i class="fas fa-gift me-1"></i> Kasih Rehat
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">Belum Capai</span>
                                @endif
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <div class="dropdown no-arrow">
                                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $target->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink{{ $target->id }}">
                                        <a class="dropdown-item" href="{{ route('ustadz.targets.edit', $target) }}">
                                            <i class="fas fa-edit fa-sm fa-fw mr-2 text-gray-400"></i>Edit Target
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('ustadz.targets.destroy', $target) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus target ini?')">
                                                <i class="fas fa-trash-alt fa-sm fa-fw mr-2 text-danger"></i>Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-bullseye fa-3x mb-3 text-gray-200"></i>
                                    <p>Belum ada target yang ditetapkan.</p>
                                    <a href="{{ route('ustadz.targets.create') }}" class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="fas fa-plus mr-1"></i> Tetapkan Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .bg-danger-light { background-color: #fee2e2; }
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: .8; transform: scale(1.05); }
    }
</style>
@endif
@endsection

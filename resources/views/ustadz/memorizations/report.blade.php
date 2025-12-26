@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@extends('layouts.sbadmin')

@section('title', 'Rekapan Hafalan')

@push('styles')
<style>
    /* Premium Look for Desktop */
    .report-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
    .nav-pills-premium { background: #f8f9fc; padding: 0.5rem; border-radius: 15px; display: inline-flex; }
    .nav-pills-premium .nav-link { border-radius: 12px; padding: 0.6rem 1.5rem; font-weight: 600; color: #858796; transition: all 0.3s; }
    .nav-pills-premium .nav-link.active { background: #10b981; color: white; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    
    /* Mobile Specific Styles */
    @media (max-width: 768px) {
        body { background-color: #042f26 !important; }
        .mobile-container { padding: 1.5rem; padding-bottom: 6rem; color: white; }
        .glass { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px; }
        .mobile-tab-btn { padding: 0.5rem 1rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600; color: rgba(255,255,255,0.6); }
        .mobile-tab-btn.active { background: #10b981; color: white; }
        .student-card { margin-bottom: 1rem; padding: 1rem; }
        .indicator { width: 4px; height: 100%; position: absolute; left: 0; top: 0; border-radius: 4px; }
    }
</style>
@endpush

@section('content')

@if($isMobile)
    <div class="mobile-container">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-white/60 text-xs uppercase tracking-widest">Laporan Progress</h1>
                <p class="text-2xl font-black">Rekapan Hafalan</p>
            </div>
            <div class="w-12 h-12 rounded-2xl glass flex items-center justify-center">
                <i class="fas fa-chart-pie text-emerald-400"></i>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex justify-center mb-8">
            <div class="glass p-1 flex gap-1">
                <a href="?type=daily" class="mobile-tab-btn {{ request('type', 'daily') == 'daily' ? 'active' : '' }}">Harian</a>
                <a href="?type=weekly" class="mobile-tab-btn {{ request('type') == 'weekly' ? 'active' : '' }}">Mingguan</a>
                <a href="?type=monthly" class="mobile-tab-btn {{ request('type') == 'monthly' ? 'active' : '' }}">Bulanan</a>
            </div>
        </div>

        <!-- Filter Area -->
        <div class="glass p-4 mb-6">
            @if(request('type', 'daily') == 'daily')
                <form action="" method="GET" class="flex items-center gap-3">
                    <input type="hidden" name="type" value="daily">
                    <div class="flex-1">
                        <input type="date" name="date" value="{{ $selectedDate }}" class="w-full bg-transparent border-none text-white focus:ring-0 text-sm" onchange="this.form.submit()">
                    </div>
                    <div class="text-white/40 text-xs">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </form>
            @elseif(request('type') == 'weekly')
                <form action="" method="GET" class="flex items-center gap-3">
                    <input type="hidden" name="type" value="weekly">
                    <div class="flex-1">
                        <input type="week" name="week" value="{{ $weekFilter }}" class="w-full bg-transparent border-none text-white focus:ring-0 text-sm" onchange="this.form.submit()">
                    </div>
                </form>
            @else
                <form action="" method="GET" class="flex items-center gap-3">
                    <input type="hidden" name="type" value="monthly">
                    <div class="flex-1">
                        <input type="month" name="month" value="{{ $monthFilter }}" class="w-full bg-transparent border-none text-white focus:ring-0 text-sm" onchange="this.form.submit()">
                    </div>
                </form>
            @endif
        </div>

        <!-- Summary Diagrams Section -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <!-- Left Chart: Ziyadah vs Murojaah -->
            <div class="glass p-6 flex flex-col items-center relative overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-emerald-500/5 rounded-full blur-2xl"></div>
                @php
                    $total = request('type', 'daily') == 'daily' ? $stats['daily']['total_records'] : (request('type') == 'weekly' ? $stats['weekly']['total_records'] : $stats['monthly']['total_records']);
                    
                    if (request('type', 'daily') == 'daily') {
                        $ziyadah = $stats['daily']['ziyadah'];
                    } else {
                        // For weekly/monthly, calculate from current record set
                        $currentSet = request('type') == 'weekly' ? $weeklyRecords->flatten() : $monthlyRecords->flatten();
                        $ziyadah = $currentSet->where('jenis', 'Ziyadah')->count();
                    }
                    
                    $ziyadahRatio = $total > 0 ? ($ziyadah / $total) * 100 : 0;
                    $dashArray = 2 * pi() * 32; // Radius 32
                @endphp
                <div class="relative w-24 h-24 mb-4">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="48" cy="48" r="32" stroke="rgba(255,255,255,0.05)" stroke-width="8" fill="transparent" />
                        <circle cx="48" cy="48" r="32" stroke="#10b981" stroke-width="8" fill="transparent" 
                                stroke-dasharray="{{ $dashArray }}" stroke-dashoffset="{{ $dashArray - ($dashArray * $ziyadahRatio / 100) }}"
                                stroke-linecap="round" class="transition-all duration-1000" />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center flex-col">
                        <span class="text-xs font-black text-white/40">Z:</span>
                        <span class="text-sm font-black">{{ round($ziyadahRatio) }}%</span>
                    </div>
                </div>
                <p class="text-[10px] text-white/40 uppercase font-black text-center leading-tight">Ziyadah vs Murojaah</p>
            </div>

            <!-- Right Chart: Page Progress -->
            @php
                $totalPages = request('type', 'daily') == 'daily' ? ($dailyRecords->flatten()->sum('ayat_count') / 15) : (request('type') == 'weekly' ? $stats['weekly']['total_pages'] : $stats['monthly']['total_pages']);
                // Target page (heuristic: 1 page/day for daily, 5 pages/week for weekly, 20 pages/month for monthly)
                $target = request('type', 'daily') == 'daily' ? 1 : (request('type') == 'weekly' ? 5 : 20);
                $pageRatio = min(100, ($totalPages / $target) * 100);
            @endphp
            <div class="glass p-6 flex flex-col items-center relative overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-blue-500/5 rounded-full blur-2xl"></div>
                <div class="relative w-24 h-24 mb-4">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="48" cy="48" r="32" stroke="rgba(255,255,255,0.05)" stroke-width="8" fill="transparent" />
                        <circle cx="48" cy="48" r="32" stroke="#3b82f6" stroke-width="8" fill="transparent" 
                                stroke-dasharray="{{ $dashArray }}" stroke-dashoffset="{{ $dashArray - ($dashArray * $pageRatio / 100) }}"
                                stroke-linecap="round" class="transition-all duration-1000" />
                        <defs>
                             <linearGradient id="blueGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#60a5fa" />
                                <stop offset="100%" stop-color="#3b82f6" />
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center flex-col">
                        <span class="text-sm font-black">{{ number_format($totalPages, 1) }}</span>
                        <span class="text-[8px] text-white/40">Hal</span>
                    </div>
                </div>
                <p class="text-[10px] text-white/40 uppercase font-black text-center leading-tight">Pencapaian Halaman</p>
            </div>
        </div>

        <!-- Student List -->
        <div class="space-y-4">
            @foreach($students as $student)
                @php
                    $records = collect();
                    if(request('type', 'daily') == 'daily') $records = $dailyRecords->get($student->id, collect());
                    elseif(request('type') == 'weekly') $records = $weeklyRecords->get($student->id, collect());
                    else $records = $monthlyRecords->get($student->id, collect());
                @endphp
                <div class="glass relative overflow-hidden p-4">
                    <div class="indicator" style="background: {{ $records->count() > 0 ? '#10b981' : '#ff4d4d20' }}"></div>
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-bold text-sm">{{ $student->name }}</h3>
                            <p class="text-[10px] text-white/40">NIS: {{ $student->nis }}</p>
                        </div>
                        <div class="px-2 py-0.5 rounded bg-white/5 text-[10px] font-bold text-white/60">
                            {{ $records->count() }} Setoran
                        </div>
                    </div>

                    @forelse($records as $memo)
                        <div class="flex items-center gap-3 bg-white/5 p-2 rounded-xl mb-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-500/20 flex items-center justify-center text-[10px] text-emerald-400 font-bold">
                                {{ $memo->jenis == 'Ziyadah' ? 'Z' : 'M' }}
                            </div>
                            <div class="flex-1">
                                <p class="text-[11px] font-bold leading-none">{{ $memo->surah }}</p>
                                <p class="text-[10px] text-white/40">Ayat {{ $memo->ayat_awal }}-{{ $memo->ayat_akhir }}</p>
                            </div>
                            <div class="text-right">
                                @php $info = $memo->getFluencyInfo(); @endphp
                                <p class="text-[11px] font-bold" style="color: {{ $info['color'] }}">{{ $info['arabic'] }}</p>
                                <p class="text-[9px] text-white/20">{{ \Carbon\Carbon::parse($memo->tanggal)->format('d/m') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-2">
                            <p class="text-[10px] text-white/20 italic">Belum ada catatan hafalan</p>
                        </div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>

@else
    <!-- Desktop View -->
    <div class="container-fluid">
        <div class="d-flex justify-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Rekapan Hafalan</h1>
                <p class="text-muted">Monitoring progress hafalan seluruh santri</p>
            </div>
        </div>

        <div class="card report-card mb-4">
            <div class="card-body">
                <ul class="nav nav-pills nav-pills-premium mb-4" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ request('type', 'daily') == 'daily' ? 'active' : '' }}" id="pills-daily-tab" data-bs-toggle="pill" data-bs-target="#daily" type="button" role="tab">Harian</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ request('type') == 'weekly' ? 'active' : '' }}" id="pills-weekly-tab" data-bs-toggle="pill" data-bs-target="#weekly" type="button" role="tab">Mingguan</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ request('type') == 'monthly' ? 'active' : '' }}" id="pills-monthly-tab" data-bs-toggle="pill" data-bs-target="#monthly" type="button" role="tab">Bulanan</button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <!-- Daily Tab -->
                    <div class="tab-pane fade {{ request('type', 'daily') == 'daily' ? 'show active' : '' }}" id="daily" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <form action="" method="GET" class="d-flex gap-2">
                                <input type="hidden" name="type" value="daily">
                                <input type="date" name="date" value="{{ $selectedDate }}" class="form-control" onchange="this.form.submit()">
                            </form>
                            <div class="text-end">
                                <span class="badge bg-emerald-100 text-emerald-700 px-3 py-2 rounded-pill">
                                    <i class="fas fa-check-circle me-1"></i> {{ $stats['daily']['total_records'] }} Setoran Hari Ini
                                </span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>SANTRI</th>
                                        <th>JENIS</th>
                                        <th>SURAH</th>
                                        <th>AYAT</th>
                                        <th>KELANCARAN</th>
                                        <th>CATATAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $hasDaily = false; @endphp
                                    @foreach($students as $student)
                                        @php $records = $dailyRecords->get($student->id, collect()); @endphp
                                        @foreach($records as $memo)
                                            @php $hasDaily = true; @endphp
                                            <tr>
                                                <td>
                                                    <div class="fw-bold">{{ $student->name }}</div>
                                                    <small class="text-muted">{{ $student->nis }}</small>
                                                </td>
                                                <td>
                                                    @if($memo->jenis == 'Ziyadah')
                                                        <span class="badge bg-emerald-100 text-emerald-700">Ziyadah</span>
                                                    @else
                                                        <span class="badge bg-blue-100 text-blue-700">Muroja'ah</span>
                                                    @endif
                                                </td>
                                                <td class="fw-bold text-dark">{{ $memo->surah }}</td>
                                                <td>{{ $memo->ayat_awal }} - {{ $memo->ayat_akhir }}</td>
                                                <td>
                                                    @php $info = $memo->getFluencyInfo(); @endphp
                                                    <span class="badge" style="background: {{ $info['bg'] }}; color: {{ $info['color'] }}">
                                                        {{ $info['arabic'] }}
                                                    </span>
                                                </td>
                                                <td class="small">{{ $memo->keterangan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                    @if(!$hasDaily)
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted italic">Tidak ada setoran pada tanggal ini</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Weekly Tab -->
                    <div class="tab-pane fade {{ request('type') == 'weekly' ? 'show active' : '' }}" id="weekly" role="tabpanel">
                         <div class="d-flex justify-content-between align-items-center mb-4">
                            <form action="" method="GET" class="d-flex gap-2">
                                <input type="hidden" name="type" value="weekly">
                                <input type="week" name="week" value="{{ $weekFilter }}" class="form-control" onchange="this.form.submit()">
                            </form>
                            <div class="text-end text-muted small">
                                Periode: {{ $startOfWeek->translatedFormat('d M') }} - {{ $startOfWeek->copy()->endOfWeek()->translatedFormat('d M Y') }}
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>SANTRI</th>
                                        @for($i=0; $i<7; $i++)
                                            @php $d = $startOfWeek->copy()->addDays($i); @endphp
                                            <th class="text-center {{ $d->isToday() ? 'bg-light font-weight-bold' : '' }}">
                                                <div class="small">{{ $d->translatedFormat('D') }}</div>
                                                <div class="text-muted small">{{ $d->format('d/m') }}</div>
                                            </th>
                                        @endfor
                                        <th class="text-center bg-light">TOTAL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        @php $records = $weeklyRecords->get($student->id, collect())->groupBy(fn($m) => $m->tanggal->format('Y-m-d')); @endphp
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $student->name }}</div>
                                            </td>
                                            @for($i=0; $i<7; $i++)
                                                @php 
                                                    $d = $startOfWeek->copy()->addDays($i)->format('Y-m-d');
                                                    $dayRecords = $records->get($d, collect());
                                                @endphp
                                                <td class="text-center">
                                                    @foreach($dayRecords as $memo)
                                                        <div class="mb-1 p-1 rounded small {{ $memo->jenis == 'Ziyadah' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}" style="font-size: 8px;">
                                                            {{ $memo->surah }}
                                                        </div>
                                                    @endforeach
                                                </td>
                                            @endfor
                                            <td class="text-center bg-light fw-bold">{{ $records->flatten()->count() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Monthly Tab -->
                    <div class="tab-pane fade {{ request('type') == 'monthly' ? 'show active' : '' }}" id="monthly" role="tabpanel">
                         <div class="d-flex justify-content-between align-items-center mb-4">
                            <form action="" method="GET" class="d-flex gap-2">
                                <input type="hidden" name="type" value="monthly">
                                <input type="month" name="month" value="{{ $monthFilter }}" class="form-control" onchange="this.form.submit()">
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>SANTRI</th>
                                        <th class="text-center">ZIYADAH</th>
                                        <th class="text-center">MUROJAAH</th>
                                        <th class="text-center">TOTAL AYAT</th>
                                        <th class="text-center">ESTIMASI HAL</th>
                                        <th class="text-center">PROGRESS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        @php 
                                            $records = $monthlyRecords->get($student->id, collect());
                                            $totalAyat = $records->sum('ayat_count');
                                            $ziyadahCount = $records->where('jenis', 'Ziyadah')->count();
                                            $murojaahCount = $records->where('jenis', 'Murojaah')->count();
                                        @endphp
                                        <tr>
                                            <td class="fw-bold">{{ $student->name }}</td>
                                            <td class="text-center"><span class="badge bg-emerald-100 text-emerald-700">{{ $ziyadahCount }}</span></td>
                                            <td class="text-center"><span class="badge bg-blue-100 text-blue-700">{{ $murojaahCount }}</span></td>
                                            <td class="text-center">{{ $totalAyat }}</td>
                                            <td class="text-center fw-bold">{{ number_format($totalAyat / 15, 1) }}</td>
                                            <td>
                                                <div class="progress" style="height: 6px; border-radius: 10px;">
                                                    <div class="progress-bar bg-emerald-500" role="progressbar" style="width: {{ min(100, ($totalAyat / 100) * 100) }}%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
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

@push('scripts')
<script>
    // Tab persistence
    document.addEventListener('DOMContentLoaded', function () {
        var triggerTabList = [].slice.call(document.querySelectorAll('#pills-tab button'))
        triggerTabList.forEach(function (triggerEl) {
            var tabTrigger = new bootstrap.Tab(triggerEl)
            triggerEl.addEventListener('click', function (event) {
                event.preventDefault()
                // Replace URL type parameter without reloading
                const url = new URL(window.location);
                url.searchParams.set('type', event.target.id.replace('pills-', '').replace('-tab', ''));
                window.history.pushState({}, '', url);
                tabTrigger.show()
            })
        })
    });
</script>
@endpush

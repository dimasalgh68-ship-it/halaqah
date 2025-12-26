@extends('layouts.sbadmin')

@section('title', 'Laporan Absensi')

@section('content')

@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@if($isMobile)
    {{-- ========================================== --}}
    {{--            MOBILE VERSION (TOUCH)          --}}
    {{-- ========================================== --}}
    <style>
        /* Force allow horizontal scrolling on mobile */
        html, body, #wrapper, #content-wrapper {
            overflow-x: visible !important;
        }
        .scroll-box-mobile {
            display: block !important;
            width: 100% !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            -webkit-overflow-scrolling: touch !important;
            touch-action: pan-x !important;
            position: relative;
        }
        .table-weekly-compact {
            width: max-content !important;
            min-width: 600px !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }
        .table-monthly-compact {
            width: max-content !important;
            min-width: 1100px !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }
        .name-col {
            background: #04332a !important;
            width: 80px !important;
            min-width: 80px !important;
            max-width: 80px !important;
            border-right: 1px solid rgba(255,255,255,0.05) !important;
            font-weight: 900;
        }
        .mobile-monthly-scroll {
            display: flex !important;
            overflow-x: auto !important;
            gap: 4px;
            padding-bottom: 8px;
            -webkit-overflow-scrolling: touch !important;
            touch-action: pan-x !important;
        }
        .dot-cell {
            width: 22px !important;
            height: 22px !important;
            flex-shrink: 0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            font-weight: 800;
        }
    </style>
    <div class="px-3 pt-6 pb-24">
        <div class="flex justify-between items-center mb-6 px-1">
            <div>
                <h1 class="text-3xl font-black text-white tracking-tight">Presensi</h1>
                <p class="text-white/50 text-[10px] font-bold uppercase tracking-widest mt-1">Laporan Halaqah</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('ustadz.attendances.today') }}" class="w-10 h-10 rounded-2xl bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/40">
                    <i class="fas fa-plus text-sm"></i>
                </a>
                
                {{-- User Profile Dropdown --}}
                <div class="relative" id="mobileProfileDropdown">
                    <button onclick="toggleProfileDropdown()" class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-white border border-white/20 font-black text-sm uppercase shadow-lg active:scale-90 transition-all">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </button>
                    
                    <div id="profileMenu" class="hidden absolute right-0 mt-3 w-48 bg-[#064e40] border border-white/10 rounded-2xl shadow-2xl z-[100] overflow-hidden py-1 backdrop-blur-xl">
                        <div class="px-4 py-3 border-b border-white/5 mb-1">
                            <p class="text-[10px] font-black text-white truncate leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[8px] text-emerald-400 font-bold uppercase tracking-tighter">Ustadz Pengajar</p>
                        </div>
                        <a href="{{ route('ustadz.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-[10px] font-bold text-white/80 hover:bg-white/5">
                            <i class="fas fa-th-large text-emerald-400"></i>
                            <span>Dashboard</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-[10px] font-bold text-rose-400 hover:bg-rose-500/10 text-left">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Keluar Aplikasi</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-start mb-6">
            <div class="glass rounded-xl p-0.5 flex items-center border border-white/10 shadow-lg overflow-hidden">
                <button class="mobile-tab-btn active px-4 py-1.5 text-[9px] font-black transition-all" onclick="switchMobileTab('daily')">HARIAN</button>
                <button class="mobile-tab-btn px-4 py-1.5 text-[9px] font-black transition-all" onclick="switchMobileTab('weekly')">MINGGUAN</button>
                <button class="mobile-tab-btn px-4 py-1.5 text-[9px] font-black transition-all" onclick="switchMobileTab('monthly')">BULANAN</button>
            </div>
        </div>

        <div id="mobile-daily" class="mobile-tab-pane active">
            <form action="{{ route('ustadz.attendances.report') }}" method="GET" class="mb-4">
                <input type="hidden" name="tab" value="daily">
                <div class="glass p-3 rounded-2xl flex items-center justify-between border border-white/10">
                    <div class="flex flex-col">
                        <span class="text-[9px] text-white/40 font-bold uppercase">Pilih Tanggal</span>
                        <input type="date" name="date" class="bg-transparent border-0 text-white font-black text-sm p-0 focus:ring-0" value="{{ $selectedDate }}" onchange="this.form.submit()">
                    </div>
                </div>
            </form>
            
            <div class="bg-[#053d33] rounded-2xl border border-white/10 shadow-2xl overflow-hidden p-0.5">
                <div class="scroll-box-mobile">
                    <table class="w-full text-left border-collapse" style="min-width: 400px;">
                        <thead>
                            <tr class="bg-white/5 font-black text-[9px] text-white/40">
                                <th class="p-3 name-col">SANTRI</th>
                                <th class="p-3 text-center">STATUS</th>
                                <th class="p-3 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($students as $student)
                                @php $att = $dailyAttendances[$student->id] ?? null; @endphp
                                <tr class="text-[10px] font-black text-white">
                                    <td class="p-3 name-col truncate capitalize">{{ strtolower($student->name) }}</td>
                                    <td class="p-3 text-center">
                                        <a href="{{ $att ? route('ustadz.attendances.edit', $att) : route('ustadz.attendances.create', ['student_id' => $student->id, 'tanggal' => $selectedDate]) }}" class="active:scale-95 transition-transform inline-block">
                                            @if($att)
                                                <span class="px-3 py-1.5 rounded-lg {{ $att->status == 'Hadir' ? 'bg-emerald-500 shadow-lg shadow-emerald-500/20' : 'bg-rose-500 shadow-lg shadow-rose-500/20' }} text-[8px] uppercase">
                                                    {{ $att->status }}
                                                </span>
                                            @else
                                                <div class="w-7 h-7 rounded-lg bg-white/5 flex items-center justify-center text-white/20">
                                                    <i class="fas fa-plus-circle text-xs"></i>
                                                </div>
                                            @endif
                                        </a>
                                    </td>
                                    <td class="p-3 text-center">
                                        @if($att)
                                            <a href="{{ route('ustadz.attendances.edit', $att) }}" class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center active:scale-90 transition-all mx-auto">
                                                <i class="fas fa-edit text-[10px]"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('ustadz.attendances.create', ['student_id' => $student->id, 'tanggal' => $selectedDate]) }}" class="w-8 h-8 rounded-lg bg-white/5 text-white/30 flex items-center justify-center active:scale-90 transition-all mx-auto border border-white/5">
                                                <i class="fas fa-plus text-[10px]"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="mobile-weekly" class="mobile-tab-pane hidden">
            <form action="{{ route('ustadz.attendances.report') }}" method="GET" class="mb-6">
                <input type="hidden" name="tab" value="weekly">
                <div class="glass p-4 rounded-3xl flex items-center justify-between border border-white/10">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-white/40 font-bold uppercase">Pilih Minggu</span>
                        <input type="week" name="week" class="bg-transparent border-0 text-white font-black text-lg p-0 focus:ring-0" value="{{ $weekFilter }}" onchange="this.form.submit()">
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-500/20 flex items-center justify-center">
                        <i class="fas fa-calendar-week text-blue-400 text-xl"></i>
                    </div>
                </div>
            </form>

            <div class="bg-[#053d33] rounded-[2rem] border border-white/10 shadow-2xl overflow-hidden p-0.5">
                <div class="scroll-box-mobile">
                    <table class="table-weekly-compact text-left">
                        <thead>
                            <tr class="bg-white/5">
                                <th class="name-col p-3 text-[9px] text-white/40 uppercase tracking-widest">SANTRI</th>
                                @for($i = 0; $i < 7; $i++)
                                    @php $date = $startOfWeek->copy()->addDays($i); @endphp
                                    <th class="p-3 text-center border-l border-white/5">
                                        <p class="text-[8px] font-black text-white/30 uppercase leading-none">{{ substr($date->translatedFormat('D'), 0, 1) }}</p>
                                        <p class="text-[10px] font-black text-white mt-0.5">{{ $date->format('d/m') }}</p>
                                    </th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($students as $student)
                                @php $atts = $weeklyAttendances->get($student->id, collect()); @endphp
                                <tr class="bg-transparent font-black text-[10px] text-white">
                                    <td class="name-col p-3 truncate capitalize">
                                        {{ strtolower($student->name) }}
                                    </td>
                                    @for($i = 0; $i < 7; $i++)
                                        @php 
                                            $date = $startOfWeek->copy()->addDays($i);
                                            $att = $atts->first(fn($a) => $a->tanggal->format('Y-m-d') === $date->format('Y-m-d'));
                                        @endphp
                                        <td class="p-2 text-center border-l border-white/5">
                                            <a href="{{ $att ? route('ustadz.attendances.edit', $att) : route('ustadz.attendances.create', ['student_id' => $student->id, 'tanggal' => $date->format('Y-m-d')]) }}" class="active:scale-95 transition-transform block">
                                                <div class="w-6 h-6 rounded-lg mx-auto flex items-center justify-center text-[9px] font-black shadow-inner {{ $att ? ($att->status == 'Hadir' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white') : 'bg-white/5 text-white/10' }}">
                                                    {{ $att ? substr($att->status, 0, 1) : '-' }}
                                                </div>
                                            </a>
                                        </td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="text-center text-[10px] text-white/30 uppercase tracking-widest mt-4 font-bold animate-pulse">Geser tabel untuk melihat hari &rarr;</p>
        </div>

        <div id="mobile-monthly" class="mobile-tab-pane hidden">
             <form action="{{ route('ustadz.attendances.report') }}" method="GET" class="mb-4">
                <input type="hidden" name="tab" value="monthly">
                <div class="glass p-4 rounded-3xl flex items-center justify-between border border-white/10">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-white/40 font-bold uppercase">Pilih Bulan</span>
                        <input type="month" name="month" class="bg-transparent border-0 text-white font-black text-lg p-0 focus:ring-0" value="{{ $monthFilter }}" onchange="this.form.submit()">
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/20 flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-amber-400 text-xl"></i>
                    </div>
                </div>
            </form>

            <div class="bg-[#053d33] rounded-[2rem] border border-white/10 shadow-2xl overflow-hidden p-0.5">
                <div class="scroll-box-mobile">
                    <table class="table-monthly-compact text-left">
                        <thead>
                            <tr class="bg-white/5">
                                <th class="name-col p-3 text-[9px] text-white/40 uppercase tracking-widest">SANTRI</th>
                                @for($day = 1; $day <= $startOfMonth->daysInMonth; $day++)
                                    @php $date = $startOfMonth->copy()->setDay($day); @endphp
                                    <th class="p-3 text-center border-l border-white/5">
                                        <p class="text-[8px] font-black text-white/30 uppercase leading-none">{{ substr($date->translatedFormat('D'), 0, 1) }}</p>
                                        <p class="text-[10px] font-black text-white mt-0.5">{{ $day }}</p>
                                    </th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($students as $student)
                                @php $atts = $monthlyAttendances->get($student->id, collect()); @endphp
                                <tr class="bg-transparent font-black text-[10px] text-white">
                                    <td class="name-col p-3 truncate capitalize">
                                        {{ strtolower($student->name) }}
                                    </td>
                                    @for($day = 1; $day <= $startOfMonth->daysInMonth; $day++)
                                        @php 
                                            $date = $startOfMonth->copy()->setDay($day);
                                            $dateStr = $date->format('Y-m-d');
                                            $att = $atts->first(fn($a) => $a->tanggal->format('Y-m-d') === $dateStr);
                                        @endphp
                                        <td class="p-2 text-center border-l border-white/5">
                                            <a href="{{ $att ? route('ustadz.attendances.edit', $att) : route('ustadz.attendances.create', ['student_id' => $student->id, 'tanggal' => $dateStr]) }}" class="active:scale-95 transition-transform block">
                                                <div class="w-6 h-6 rounded-lg mx-auto flex items-center justify-center text-[9px] font-black shadow-inner {{ $att ? ($att->status == 'Hadir' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white') : 'bg-white/5 text-white/10' }}">
                                                    {{ $att ? substr($att->status, 0, 1) : '-' }}
                                                </div>
                                            </a>
                                        </td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="text-center text-[10px] text-white/30 uppercase tracking-widest mt-4 font-bold animate-pulse">Geser tabel untuk melihat tanggal &rarr;</p>
        </div>
    </div>
@else
    {{-- ========================================== --}}
    {{--            DESKTOP VERSION (SB ADMIN)      --}}
    {{-- ========================================== --}}
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Laporan Real-time Presensi</h1>
            <a href="{{ route('ustadz.attendances.today') }}" class="btn btn-primary btn-icon-split shadow">
                <span class="icon text-white-50"><i class="fas fa-clipboard-check"></i></span>
                <span class="text">Lakukan Presensi Hari Ini</span>
            </a>
        </div>

        <div class="d-flex flex-wrap justify-content-around gap-2 mb-3">
            <div class="d-flex align-items-center"><div class="legend-box me-2 bg-hadir"></div><span class="small fw-bold text-muted">Hadir</span></div>
            <div class="d-flex align-items-center"><div class="legend-box me-2 bg-alpha"></div><span class="small fw-bold text-muted">Mangkir/Lainnya</span></div>
            <div class="d-flex align-items-center"><div class="legend-box me-2 bg-belum"></div><span class="small fw-bold text-muted">Belum</span></div>
        </div>

        <div class="card shadow mb-4 border-0 rounded-lg overflow-hidden">
            <div class="card-header py-3 bg-white border-0 d-flex justify-content-between align-items-center">
                <ul class="nav nav-pills nav-pills-custom" id="pills-tab" role="tablist" style="background: #f8f9fc; padding: 6px; border-radius: 14px; width: 100%; max-width: 450px; border: 2px solid #eaecf4;">
                    <li class="nav-item" style="flex: 1;">
                        <a class="nav-link active" id="daily-tab" data-bs-toggle="pill" data-toggle="pill" href="javascript:void(0)" data-bs-target="#pills-daily" role="tab" style="border-radius: 10px; text-align: center; font-weight: 800; transition: all 0.3s; margin: 2px;">Harian</a>
                    </li>
                    <li class="nav-item" style="flex: 1;">
                        <a class="nav-link" id="weekly-tab" data-bs-toggle="pill" data-toggle="pill" href="javascript:void(0)" data-bs-target="#pills-weekly" role="tab" style="border-radius: 10px; text-align: center; font-weight: 800; transition: all 0.3s; margin: 2px;">Mingguan</a>
                    </li>
                    <li class="nav-item" style="flex: 1;">
                        <a class="nav-link" id="monthly-tab" data-bs-toggle="pill" data-toggle="pill" href="javascript:void(0)" data-bs-target="#pills-monthly" role="tab" style="border-radius: 10px; text-align: center; font-weight: 800; transition: all 0.3s; margin: 2px;">Bulanan</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="pills-tabContent">
                    {{-- Desktop Daily --}}
                    <div class="tab-pane fade show active" id="pills-daily" role="tabpanel">
                        <form action="{{ route('ustadz.attendances.report') }}" method="GET" class="mb-4">
                            <input type="hidden" name="tab" value="daily">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white border-0"><i class="fas fa-calendar text-primary"></i></span></div>
                                        <input type="date" name="date" class="form-control border-0" value="{{ $selectedDate }}" onchange="this.form.submit()">
                                    </div>
                                </div>
                                <div class="col-md-9 text-right">
                                    <span class="badge badge-success p-2 mr-2">Hadir: {{ $dailyStats['Hadir'] }}</span>
                                    <span class="badge badge-danger p-2">Alpha: {{ $dailyStats['Alpha'] }}</span>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table class="table table-hover border-bottom">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">SANTRI</th>
                                        <th class="border-0">NIS</th>
                                        <th class="border-0">STATUS</th>
                                        <th class="border-0">CATATAN</th>
                                        <th class="border-0 text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        @php $att = $dailyAttendances[$student->id] ?? null; @endphp
                                        <tr>
                                            <td><span class="font-weight-bold">{{ $student->name }}</span></td>
                                            <td>{{ $student->nis }}</td>
                                            <td>
                                                @if($att)
                                                    <span class="badge badge-{{ $att->status == 'Hadir' ? 'success' : 'warning' }} px-3 py-2 rounded-pill">{{ $att->status }}</span>
                                                @else
                                                    <span class="badge badge-light text-muted px-3 py-2 rounded-pill border">Belum Isi</span>
                                                @endif
                                            </td>
                                            <td class="small">{{ $att->keterangan ?? '-' }}</td>
                                            <td class="text-center">
                                                @if($att)
                                                    <a href="{{ route('ustadz.attendances.edit', $att) }}" class="btn btn-sm btn-outline-primary rounded-circle"><i class="fas fa-edit"></i></a>
                                                @else
                                                    <a href="{{ route('ustadz.attendances.create', ['student_id' => $student->id, 'tanggal' => $selectedDate]) }}" class="btn btn-sm btn-primary rounded-circle"><i class="fas fa-plus"></i></a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Desktop Weekly --}}
                    <div class="tab-pane fade" id="pills-weekly" role="tabpanel">
                        <form action="{{ route('ustadz.attendances.report') }}" method="GET" class="mb-4">
                            <input type="hidden" name="tab" value="weekly">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <input type="week" name="week" class="form-control border-0 shadow-sm" value="{{ $weekFilter }}" onchange="this.form.submit()">
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive" style="max-height: 500px">
                            <table class="table table-bordered text-center table-sm">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th class="p-3 text-left" style="min-width: 200px">NAMA SANTRI</th>
                                        @for($i = 0; $i < 7; $i++)
                                            @php $date = $startOfWeek->copy()->addDays($i); @endphp
                                            <th class="p-3 {{ $date->isToday() ? 'bg-info' : '' }}">
                                                {{ $date->translatedFormat('D') }}<br>
                                                <small>{{ $date->format('d M') }}</small>
                                            </th>
                                        @endfor
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        @php $atts = $weeklyAttendances->get($student->id, collect()); @endphp
                                        <tr>
                                            <td class="text-left font-weight-bold p-2 bg-light capitalize">{{ strtolower($student->name) }}</td>
                                            @for($i = 0; $i < 7; $i++)
                                                @php 
                                                    $dateStr = $startOfWeek->copy()->addDays($i)->format('Y-m-d');
                                                    $att = $atts->first(fn($a) => $a->tanggal->format('Y-m-d') === $dateStr);
                                                @endphp
                                            <td class="text-center align-middle">
                                                @if($att)
                                                    <div class="mx-auto flex items-center justify-center rounded-circle text-white shadow-sm" 
                                                         style="width: 24px; height: 24px; background-color: {{ $att->status == 'Hadir' ? '#10b981' : '#f43f5e' }};"
                                                         data-toggle="tooltip" 
                                                         title="{{ $att->status }} ({{ $dateStr }})">
                                                         <span style="font-size: 10px; font-weight: 900;">{{ substr($att->status, 0, 1) }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted opacity-25">-</span>
                                                @endif
                                            </td>
                                            @endfor
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Desktop Monthly --}}
                    <div class="tab-pane fade" id="pills-monthly" role="tabpanel">
                        <form action="{{ route('ustadz.attendances.report') }}" method="GET" class="mb-4">
                            <input type="hidden" name="tab" value="monthly">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <input type="month" name="month" class="form-control border-0 shadow-sm" value="{{ $monthFilter }}" onchange="this.form.submit()">
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive overflow-auto" style="max-height: 500px">
                            <table class="table table-bordered table-sm text-center">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th style="min-width: 150px" class="p-2 text-left">SANTRI</th>
                                        @for($day = 1; $day <= $startOfMonth->daysInMonth; $day++)
                                            <th class="p-2 small" style="min-width: 30px">{{ $day }}</th>
                                        @endfor
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        @php $atts = $monthlyAttendances->get($student->id, collect()); @endphp
                                        <tr>
                                            <td class="text-left bg-light font-weight-bold p-2 capitalize">{{ strtolower($student->name) }}</td>
                                            @for($day = 1; $day <= $startOfMonth->daysInMonth; $day++)
                                                @php 
                                                    $dateStr = $startOfMonth->copy()->setDay($day)->format('Y-m-d');
                                                    $att = $atts->first(fn($a) => $a->tanggal->format('Y-m-d') === $dateStr);
                                                @endphp
                                                <td class="p-0 align-middle">
                                                    @php 
                                                        $color = $att ? ($att->status == 'Hadir' ? '#10b981' : '#f43f5e') : '#f1f5f9';
                                                    @endphp
                                                    <div class="w-100 h-100" 
                                                         style="height: 30px !important; background-color: {{ $color }}; opacity: {{ $att ? '1' : '0.5' }};"
                                                         data-toggle="tooltip" title="{{ $att ? $att->status : 'Kosong' }}"></div>
                                                </td>
                                            @endfor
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

@push('styles')
<style>
    /* Desktop Tab High Contrast */
    .nav-pills-custom .nav-link {
        color: #495057 !important;
        background: transparent;
        padding: 0.8rem 1.5rem;
    }
    .nav-pills-custom .nav-link.active {
        color: white !important;
        background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    /* Mobile Tab Styling */
    .mobile-tab-btn.active {
        background: #ffffff !important;
        color: #064e3b !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        opacity: 1 !important;
        border-radius: 1.5rem;
    }
    .mobile-tab-btn {
        color: #ffffff !important;
        opacity: 0.4;
        border-radius: 1.5rem;
    }

    .mobile-tab-pane.hidden { display: none; }
    .mobile-tab-pane.active { display: block; animation: slideIn 0.3s ease-out; }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    /* Common Card Styling */
    .glass { 
        background: rgba(255, 255, 255, 0.08); 
        backdrop-filter: blur(25px); 
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(255,255,255,0.12); 
    }
    
    /* Color Utilities */
    .bg-hadir { background-color: #10b981 !important; }
    .bg-alpha { background-color: #f43f5e !important; }
    .bg-belum { background-color: #f1f5f9 !important; }
    .legend-box { width: 14px; height: 14px; border-radius: 3px; border: 1px solid rgba(0,0,0,0.05); }

    /* Desktop Sticky Column Hack */
    .sticky-top { position: sticky; top: 0; z-index: 100; }
    .sticky-left { position: sticky; left: 0; z-index: 90; }

    /* Custom Mobile Scrollbar */
    .overflow-x-auto::-webkit-scrollbar { height: 0px; }
</style>
@endpush

@push('scripts')
<script>
    function switchMobileTab(tabName) {
        // Toggle Buttons
        document.querySelectorAll('.mobile-tab-btn').forEach(btn => {
            btn.classList.remove('active');
            if(btn.textContent.toLowerCase().includes(tabName === 'daily' ? 'harian' : (tabName === 'weekly' ? 'mingguan' : 'bulanan'))) {
                btn.classList.add('active');
            }
        });

        // Toggle Panes
        document.querySelectorAll('.mobile-tab-pane').forEach(pane => {
            pane.classList.add('hidden');
            pane.classList.remove('active');
        });
        document.getElementById(`mobile-${tabName}`).classList.remove('hidden');
        document.getElementById(`mobile-${tabName}`).classList.add('active');
    }

    // Profile Dropdown Toggle
    function toggleProfileDropdown() {
        const menu = document.getElementById('profileMenu');
        menu.classList.toggle('hidden');
    }

    // Close dropdown when clicking outside
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('mobileProfileDropdown');
        const menu = document.getElementById('profileMenu');
        if (dropdown && !dropdown.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });

    // Handle initial tab from URL for mobile
    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const activeTab = params.get('tab');
        if (activeTab && window.innerWidth < 768) {
            switchMobileTab(activeTab);
        }
    });

    // Initialize desktop tooltips
    $(function () {
        if(typeof $ !== 'undefined' && $.fn.tooltip) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
</script>
@endpush

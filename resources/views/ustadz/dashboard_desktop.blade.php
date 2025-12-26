<style>
    .premium-container-ustadz {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
        color: #f0f0f0;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    .card-premium {
        background: rgba(255,255,255,0.1);
        border-radius: 12px;
        backdrop-filter: blur(8px);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 30px rgba(0,0,0,0.5);
        transition: transform 0.2s ease;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .card-premium:hover {
        transform: translateY(-4px);
    }
    .grid-premium {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        color: #ffdd57;
    }
    .stat-label {
        font-size: 0.9rem;
        opacity: 0.85;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .progress-bar-premium {
        background: rgba(255,255,255,0.2);
        border-radius: 8px;
        overflow: hidden;
        height: 10px;
        margin-top: 0.5rem;
    }
    .progress-fill-premium {
        height: 100%;
        background: linear-gradient(90deg, #ff9a9e, #fad0c4);
        width: 0%;
        transition: width 0.8s ease;
    }
    .top-students-table {
        width: 100%;
        border-collapse: collapse;
        color: #fff;
    }
    .top-students-table th, .top-students-table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .top-students-table th {
        background: rgba(255,255,255,0.1);
        font-size: 0.8rem;
        text-transform: uppercase;
    }
    .top-students-table tr:hover {
        background: rgba(255,255,255,0.05);
    }
    .chart-container-premium {
        position: relative;
        height: 300px;
    }
</style>

<div class="container-fluid">
    <div class="premium-container-ustadz shadow-lg">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 font-weight-bold mb-0" style="color:#ffdd57;">📊 Dashboard - {{ $halaqah->name }}</h1>
            <a href="{{ route('ustadz.memorizations.create') }}" class="btn btn-warning font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Catat Hafalan
            </a>
        </div>
        
        <div class="grid-premium">
            <div class="card-premium">
                <div class="stat-number">{{ $totalStudents }}</div>
                <div class="stat-label">Santri</div>
            </div>
            <div class="card-premium">
                <div class="stat-number">{{ $totalMemorizations }}</div>
                <div class="stat-label">Total Setoran</div>
            </div>
            <div class="card-premium">
                <div class="stat-number">{{ $averageProgress }}%</div>
                <div class="stat-label">Rata‑Rata Progres</div>
                <div class="progress-bar-premium">
                    <div class="progress-fill-premium" style="width: {{ $averageProgress }}%;"></div>
                </div>
            </div>
            <div class="card-premium">
                <div class="stat-number">{{ $achievedTargets }}/{{ $totalTargets }}</div>
                <div class="stat-label">Target Tercapai</div>
                <div class="progress-bar-premium">
                    <div class="progress-fill-premium" style="width: {{ $totalTargets > 0 ? ($achievedTargets/$totalTargets)*100 : 0 }}%; background: linear-gradient(90deg, #10b981, #34d399);"></div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-xl-8 col-lg-7">
                <div class="card-premium">
                    <h5 class="font-weight-bold mb-4" style="color:#ffdd57;">📈 Progres Hafalan Bulanan</h5>
                    <div class="chart-container-premium">
                        <canvas id="monthlyProgressChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5">
                <div class="card-premium h-100">
                    <h5 class="font-weight-bold mb-4" style="color:#ffdd57;">📅 Info Halaqah</h5>
                    <div class="mb-3">
                        <label class="small text-uppercase opacity-75 d-block">Ustadz Pengampu</label>
                        <div class="h6 font-weight-bold">{{ Auth::user()->name }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase opacity-75 d-block">Program</label>
                        <div class="h6 font-weight-bold">Tahfizul Qur'an</div>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase opacity-75 d-block">Tahun Akademik</label>
                        <div class="h6 font-weight-bold">2024/2025 Ganjil</div>
                    </div>
                    <hr style="border-color: rgba(255,255,255,0.1);">
                    <a href="{{ route('ustadz.attendances.today') }}" class="btn btn-outline-light btn-block btn-sm">
                        <i class="fas fa-check-square mr-1"></i> Buka Absensi Hari Ini
                    </a>
                </div>
            </div>
        </div>

        @if($reportMissing)
        <div class="card shadow-sm border-0 mb-4 animate-slide-in" style="border-radius: 15px; border-left: 5px solid #f6c23e !important; background: #fffcf0;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px;">
                            <i class="fas fa-file-export"></i>
                        </div>
                        <div>
                            <h5 class="font-weight-bold text-warning mb-0">Laporan Bulanan Wajib</h5>
                            <p class="text-muted small mb-0">Rekapan bulan <strong>{{ date('F Y') }}</strong> belum disetorkan ke Admin. Silakan sampaikan rekapan performa halaqah Anda.</p>
                        </div>
                    </div>
                    <a href="{{ route('ustadz.halaqah-reports.index') }}" class="btn btn-warning btn-sm px-4 text-white" style="border-radius: 10px; font-weight: 700; background: #f6c23e; border: none;">
                        Setor Laporan
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if($passiveStudents->count() > 0)
        <div class="card shadow-sm border-0 mb-4 animate-slide-in" style="border-radius: 15px; border-left: 5px solid #e74a3b !important; background: #fff5f5;">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-bold text-danger mb-0">Perhatian: Santri Pasif</h5>
                        <p class="text-muted small mb-0">{{ $passiveStudents->count() }} santri belum menyetorkan hafalan lebih dari 3 hari.</p>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                    @foreach($passiveStudents as $student)
                        <div class="col">
                            <div class="bg-white p-3 rounded-3 shadow-sm border h-100 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="font-weight-bold text-gray-800">{{ $student->name }}</div>
                                    <div class="small {{ $student->last_setoran_date ? 'text-danger' : 'text-muted' }}">
                                        {{ $student->last_setoran_date ? 'Terakhir: ' . $student->last_setoran_date->diffForHumans() : 'Belum pernah setoran' }}
                                    </div>
                                </div>
                                <a href="{{ route('ustadz.memorizations.create', ['student_id' => $student->id]) }}" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">
                                    <i class="fas fa-plus"></i> Catat
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        @if($readyForBreak > 0)
        <div class="card shadow-sm border-0 mb-4 animate-slide-in" style="border-radius: 15px; border-left: 5px solid #1cc88a !important; background: #f0fff4;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px;">
                            <i class="fas fa-gift"></i>
                        </div>
                        <div>
                            <h5 class="font-weight-bold text-success mb-0">Reward: Monthly Break</h5>
                            <p class="text-muted small mb-0">Ada {{ $readyForBreak }} santri yang telah mencapai target dan berhak mendapatkan izin pulang.</p>
                        </div>
                    </div>
                    <a href="{{ route('ustadz.targets.index') }}" class="btn btn-success btn-sm px-4" style="border-radius: 10px; font-weight: 600;">
                        Lihat Daftar
                    </a>
                </div>
            </div>
        </div>
        @endif

        <div class="card-premium mt-4">
            <h5 class="font-weight-bold mb-4" style="color:#ffdd57;">🏅 Top 5 Santri Tergiat</h5>
            <div class="table-responsive">
                <table class="top-students-table">
                    <thead>
                        <tr>
                            <th>Nama Santri</th>
                            <th>Total Juz</th>
                            <th>Progress</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topStudents as $student)
                        <tr>
                            <td class="font-weight-bold">{{ $student->name }}</td>
                            <td><span class="badge badge-light text-dark font-weight-bold">{{ $student->total_juz_completed ?? 0 }} Juz</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="mr-2">{{ $student->progress_percentage ?? 0 }}%</span>
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: {{ $student->progress_percentage ?? 0 }}%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-link text-white p-0" title="Detail"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-premium mt-4">
            <h5 class="font-weight-bold mb-4" style="color:#ffdd57;">👨‍🎓 Seluruh Santri Halaqah</h5>
            <div class="table-responsive">
                <table class="top-students-table">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Santri</th>
                            <th>Kelas</th>
                            <th>Progres</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($halaqah->students as $student)
                        <tr>
                            <td class="small opacity-75">{{ $student->nis }}</td>
                            <td class="font-weight-bold">
                                <div>{{ $student->name }}</div>
                                <div class="small font-weight-normal opacity-75">{{ $student->asrama ?? '-' }}</div>
                            </td>
                            <td>{{ $student->classroom }}</td>
                            <td>
                                <span class="badge badge-light text-dark">{{ $student->total_juz_completed ?? 0 }} Juz</span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-warning" title="Lihat Progress">
                                    <i class="fas fa-chart-line mr-1"></i> Detail
                                </a>
                                <a href="{{ route('ustadz.reports.student.pdf', $student) }}" class="btn btn-sm btn-outline-light" title="Cetak Raport">
                                    <i class="fas fa-file-pdf mr-1"></i> Raport
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

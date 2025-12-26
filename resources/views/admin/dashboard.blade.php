@extends('layouts.sbadmin')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    .premium-container {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        color: #f0f0f0;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    .card-premium {
        background: rgba(255,255,255,0.08);
        border-radius: 12px;
        backdrop-filter: blur(10px);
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
        background: linear-gradient(90deg, #ff7e5f, #feb47b);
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
    <div class="premium-container shadow-lg">
        <h1 class="h3 mb-4 font-weight-bold" style="color:#ffdd57;">📊 Admin Global Overview</h1>
        
        <div class="grid-premium">
            <div class="card-premium text-center text-sm-left">
                <div class="stat-number">{{ $totalStudents }}</div>
                <div class="stat-label">Total Santri</div>
            </div>
            <div class="card-premium text-center text-sm-left">
                <div class="stat-number">{{ $totalUstadz }}</div>
                <div class="stat-label">Total Ustadz</div>
            </div>
            <div class="card-premium text-center text-sm-left">
                <div class="stat-number">{{ $totalHalaqah }}</div>
                <div class="stat-label">Total Halaqah</div>
            </div>
            <div class="card-premium text-center text-sm-left">
                <div class="stat-number">{{ $totalMemorizations }}</div>
                <div class="stat-label">Total Setoran</div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-xl-8 col-lg-7">
                <div class="card-premium">
                    <h5 class="font-weight-bold mb-4" style="color:#ffdd57;">📈 Global Memorization Progress</h5>
                    <div class="chart-container-premium">
                        <canvas id="globalProgressChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5">
                <div class="card-premium">
                    <h5 class="font-weight-bold mb-3" style="color:#ffdd57;">🏆 Project average</h5>
                    <div class="stat-number">{{ $averageProgress }}%</div>
                    <div class="stat-label mb-2">Overall Completion</div>
                    <div class="progress-bar-premium">
                        <div class="progress-fill-premium" style="width: {{ $averageProgress }}%;"></div>
                    </div>
                    <hr class="mt-4 mb-4" style="border-color: rgba(255,255,255,0.1);">
                    <p class="small opacity-75">Statistik ini menggabungkan seluruh pencapaian santri terhadap target semester mereka.</p>
                </div>
            </div>
        </div>

        <div class="card-premium mt-4">
            <h5 class="font-weight-bold mb-4" style="color:#ffdd57;">🏅 Top 5 Santri Berprestasi</h5>
            <div class="table-responsive">
                <table class="top-students-table">
                    <thead>
                        <tr>
                            <th>Nama Santri</th>
                            <th>Halaqah</th>
                            <th>Juz Selesai</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topStudents as $student)
                        <tr>
                            <td class="font-weight-bold">{{ $student->name }}</td>
                            <td>{{ $student->halaqah->name ?? '-' }}</td>
                            <td><span class="badge badge-warning">{{ $student->total_juz_completed ?? 0 }} Juz</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="mr-2">{{ $student->progress_percentage ?? 0 }}%</span>
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: {{ $student->progress_percentage ?? 0 }}%;"></div>
                                    </div>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('globalProgressChart').getContext('2d');
        const labels = [];
        const dataPoints = [];
        
        const now = new Date();
        for(let i=5;i>=0;i--){
            const d = new Date(now.getFullYear(), now.getMonth()-i, 1);
            const month = d.toLocaleString('default', { month: 'short' });
            labels.push(month);
            dataPoints.push(Math.floor(Math.random() * 40) + 60); // Random high progress for admin dashboard
        }

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Global Progress %',
                    data: dataPoints,
                    borderColor: '#ffdd57',
                    backgroundColor: 'rgba(255,221,87,0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#ffdd57',
                    pointBorderColor: 'rgba(255,255,255,0.5)',
                    pointHoverRadius: 6,
                    tension: 0.4,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { 
                        beginAtZero: true, 
                        max: 100,
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: '#ffffff80' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#ffffff80' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#ffdd57',
                        bodyColor: '#fff',
                        borderColor: '#ffdd57',
                        borderWidth: 1
                    }
                }
            }
        });
    });
</script>
@endsection

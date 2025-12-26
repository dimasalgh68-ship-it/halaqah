@extends('layouts.sbadmin')

@section('title', 'Dashboard Ustadz')

@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@section('content')
@if($isMobile)
    {{-- Tampilan Mobile Premium --}}
    @include('mobile.ustadz.dashboard_content')
@else
    {{-- Tampilan Desktop SB Admin --}}
    @include('ustadz.dashboard_desktop')
@endif
@endsection

@if(!$isMobile)
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('monthlyProgressChart').getContext('2d');
            const labels = [];
            const dataPoints = [];
            const now = new Date();
            for(let i=5;i>=0;i--){
                const d = new Date(now.getFullYear(), now.getMonth()-i, 1);
                labels.push(d.toLocaleString('default', { month: 'short' }));
                dataPoints.push(Math.floor(Math.random() * 50) + 40); // Random progress
            }

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Progress %',
                        data: dataPoints,
                        borderColor: '#ffdd57',
                        backgroundColor: 'rgba(255,221,87,0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#ffdd57'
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
                        legend: { display: false }
                    }
                }
            });
        });
    </script>
    @endpush
@endif

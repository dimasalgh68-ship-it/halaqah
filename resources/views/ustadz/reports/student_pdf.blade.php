<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Raport Halaqah - {{ $student->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #0f766e;
            text-transform: uppercase;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #666;
        }
        .info-section {
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 5px 0;
            font-size: 14px;
        }
        .info-table td.label {
            width: 150px;
            font-weight: bold;
            color: #555;
        }
        .section-title {
            background-color: #f0fdfa;
            color: #0f766e;
            padding: 8px 15px;
            font-size: 16px;
            font-weight: bold;
            border-left: 4px solid #0f766e;
            margin-bottom: 15px;
            margin-top: 25px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #e5e7eb;
            padding: 10px;
            text-align: left;
            font-size: 12px;
        }
        table.data-table th {
            background-color: #f9fafb;
            font-weight: bold;
            color: #374151;
            text-transform: uppercase;
        }
        .summary-grid {
            width: 100%;
            margin-bottom: 30px;
        }
        .summary-box {
            border: 1px solid #e5e7eb;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
        }
        .summary-value {
            font-size: 20px;
            font-weight: bold;
            color: #0f766e;
            margin-bottom: 5px;
        }
        .summary-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
        }
        .attendance-wrap {
            display: inline-block;
            width: 100%;
        }
        .attendance-item {
            float: left;
            width: 23%;
            margin-right: 2%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
        }
        .footer {
            margin-top: 50px;
            font-size: 12px;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
        }
        .signature-box {
            text-align: center;
            width: 33%;
        }
        .signature-space {
            height: 80px;
        }
        .badge {
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .bg-success { background-color: #d1fae5; color: #065f46; }
        .bg-primary { background-color: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Raport Bulanan Halaqah</h1>
        <p>Laporan Capaian Hafalan & Kehadiran Santri</p>
        <p>Periode: {{ $period }}</p>
    </div>

    <div class="info-section">
        <table class="info-table">
            <tr>
                <td class="label">Nama Santri</td>
                <td>: {{ $student->name }}</td>
                <td class="label">NIS</td>
                <td>: {{ $student->nis }}</td>
            </tr>
            <tr>
                <td class="label">Kelas / Asrama</td>
                <td>: {{ $student->classroom }} / {{ $student->asrama ?? '-' }}</td>
                <td class="label">Kelompok Halaqah</td>
                <td>: {{ $halaqah->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Ustadz Pengampu</td>
                <td>: {{ $ustadz->name ?? '-' }}</td>
                <td class="label">Tanggal Cetak</td>
                <td>: {{ $date_generated }}</td>
            </tr>
        </table>
    </div>

    <div class="section-title">Ringkasan Kehadiran</div>
    <div class="attendance-wrap">
        <div class="attendance-item">
            <div class="summary-value">{{ $attendance['Hadir'] }}</div>
            <div class="summary-label">Hadir</div>
        </div>
        <div class="attendance-item">
            <div class="summary-value">{{ $attendance['Izin'] }}</div>
            <div class="summary-label">Izin</div>
        </div>
        <div class="attendance-item">
            <div class="summary-value">{{ $attendance['Sakit'] }}</div>
            <div class="summary-label">Sakit</div>
        </div>
        <div class="attendance-item" style="margin-right: 0;">
            <div class="summary-value" style="color: #e74a3b;">{{ $attendance['Alpa'] }}</div>
            <div class="summary-label">Alpa</div>
        </div>
    </div>
    <div style="clear: both;"></div>

    <div class="section-title">Catatan Setoran Hafalan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 80px;">Tanggal</th>
                <th style="width: 70px;">Jenis</th>
                <th>Surah</th>
                <th style="width: 80px;">Ayat</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($memorizations as $memo)
                <tr>
                    <td>{{ $memo->tanggal->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge {{ $memo->jenis == 'Ziyadah' ? 'bg-success' : 'bg-primary' }}">
                            {{ $memo->jenis }}
                        </span>
                    </td>
                    <td>{{ $memo->surah }}</td>
                    <td>{{ $memo->ayat_awal }} - {{ $memo->ayat_akhir }}</td>
                    <td>{{ $memo->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #999;">Tidak ada catatan setoran pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($targets->count() > 0)
    <div class="section-title">Target Capaian Bulan Ini</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Target Juz</th>
                <th>Batas Waktu</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($targets as $target)
            <tr>
                <td>{{ $target->target_juz }} Juz</td>
                <td>{{ $target->deadline->format('d/m/Y') }}</td>
                <td>
                    @if($student->total_juz_completed >= $target->target_juz)
                        <span style="color: #065f46; font-weight: bold;">Tercapai ✓</span>
                    @else
                        <span style="color: #999;">Sedang Berproses</span>
                    @endif
                </td>
                <td>{{ $target->description ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p style="font-style: italic;">* Laporan ini dibuat secara otomatis melalui Sistem Informasi Halaqah.</p>
        
        <table class="signature-table">
            <tr>
                <td class="signature-box">
                    <p>Mengetahui,</p>
                    <p>Orang Tua / Wali Santri</p>
                    <div class="signature-space"></div>
                    <p>( ____________________ )</p>
                </td>
                <td class="signature-box"></td>
                <td class="signature-box">
                    <p>Pekalongan, {{ $date_generated }}</p>
                    <p>Ustadz Pengampu,</p>
                    <div class="signature-space"></div>
                    <p><strong>( {{ $ustadz->name ?? '.......................' }} )</strong></p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>

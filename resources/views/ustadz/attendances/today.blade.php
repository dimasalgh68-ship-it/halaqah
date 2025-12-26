@extends('layouts.sbadmin')

@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@section('content')

@if($isMobile)
    @include('mobile.ustadz.attendance_content')
@else
    <div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Absensi Santri Hari Ini</h1>
        <div class="text-muted small">
            <i class="fas fa-calendar-alt mr-1"></i> {{ $today }}
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Daftar Kehadiran Halaqah</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($students as $student)
                            @php $att = $attendanceMap->get($student->id); @endphp
                            <div class="list-group-item d-flex flex-column flex-sm-row align-items-sm-center justify-content-between py-3">
                                <div class="mb-2 mb-sm-0">
                                    <div class="font-weight-bold text-gray-800">{{ $student->name }}</div>
                                    <div class="small text-muted">{{ $student->nis }} • {{ $student->classroom ?? '' }}</div>
                                </div>

                                <div class="btn-group btn-group-sm" role="group">
                                    @foreach(['Hadir','Izin','Sakit','Alpha'] as $s)
                                        @php 
                                            $btnClass = $att && $att->status === $s ? 'btn-primary active' : 'btn-outline-secondary';
                                            if ($att && $att->status === $s) {
                                                if ($s === 'Alpha') $btnClass = 'btn-danger active';
                                                if ($s === 'Izin') $btnClass = 'btn-info active';
                                                if ($s === 'Sakit') $btnClass = 'btn-warning active';
                                                if ($s === 'Hadir') $btnClass = 'btn-success active';
                                            }
                                        @endphp
                                        <button type="button" 
                                                data-student-id="{{ $student->id }}" 
                                                data-status="{{ $s }}" 
                                                class="mark-attendance btn {{ $btnClass }}"
                                                aria-pressed="{{ $att && $att->status === $s ? 'true' : 'false' }}">
                                            {{ $s }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer bg-gray-100 py-3">
                    <p class="mb-0 small text-muted italic">
                        <i class="fas fa-info-circle mr-1"></i> Tip: Ketuk status untuk menyimpan absensi secara otomatis. Tombol berwarna menunjukkan status yang tersimpan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function(){
        const buttons = document.querySelectorAll('.mark-attendance');

        async function mark(studentId, status, btn) {
            btn.disabled = true;
            const original = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            
            try {
                const res = await fetch("{{ route('ustadz.attendances.mark_today') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ student_id: studentId, status: status })
                });

                if (!res.ok) {
                    const err = await res.json().catch(()=>({message:'Terjadi kesalahan'}));
                    alert(err.message || 'Gagal menandai absensi.');
                    return;
                }

                // update UI: remove active classes from sibling buttons, add to clicked one
                const parent = btn.parentElement;
                parent.querySelectorAll('button').forEach(b => {
                    b.classList.remove('btn-success', 'btn-info', 'btn-warning', 'btn-danger', 'btn-primary', 'active');
                    b.classList.add('btn-outline-secondary');
                    b.setAttribute('aria-pressed','false');
                });

                let newClass = 'btn-primary';
                if (status === 'Hadir') newClass = 'btn-success';
                else if (status === 'Izin') newClass = 'btn-info';
                else if (status === 'Sakit') newClass = 'btn-warning';
                else if (status === 'Alpha') newClass = 'btn-danger';

                btn.classList.remove('btn-outline-secondary');
                btn.classList.add(newClass, 'active');
                btn.setAttribute('aria-pressed','true');
            } catch (e) {
                alert('Terjadi kesalahan saat terhubung ke server.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', function(e){
                const studentId = this.dataset.studentId;
                const status = this.dataset.status;
                mark(studentId, status, this);
            });
        });
    })();
</script>
@endif
@endsection
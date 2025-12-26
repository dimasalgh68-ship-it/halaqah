@extends('layouts.sbadmin')

@section('title', 'Masukkan Santri ke ' . $halaqah->name)

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Masukkan Santri ke: {{ $halaqah->name }}</h1>
    <a href="{{ route('admin.halaqahs.show', $halaqah) }}" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i> Batal
    </a>
</div>

<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('admin.halaqahs.assign.process', $halaqah) }}" method="POST">
            @csrf
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-gray-800">Pilih Santri yang Akan Dimasukkan</h6>
                    <div class="small text-muted">Hanya menampilkan santri aktif</div>
                </div>
                <div class="card-body">
                    @if($unassignedStudents->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="40" class="text-center">
                                            <input type="checkbox" id="checkAll" style="width: 18px; height: 18px;">
                                        </th>
                                        <th>NIS</th>
                                        <th>NAMA SANTRI</th>
                                        <th>KELAS</th>
                                        <th>HALAQAH SAAT INI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($unassignedStudents as $student)
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="student-checkbox" style="width: 18px; height: 18px;">
                                            </td>
                                            <td class="small text-muted">{{ $student->nis }}</td>
                                            <td class="font-weight-bold text-gray-900">{{ $student->name }}</td>
                                            <td>{{ $student->classroom }}</td>
                                            <td class="small italic">
                                                @if($student->halaqah)
                                                    <span class="text-warning"><i class="fas fa-exchange-alt mr-1"></i> {{ $student->halaqah->name }}</span>
                                                @else
                                                    <span class="text-muted">Belum ada</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <img src="https://illustrations.popsy.co/gray/success.svg" style="width: 150px;" class="mb-3">
                            <p class="text-muted">Semua santri aktif sudah memiliki halaqah.</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white border-0 py-4 text-right">
                    <button type="submit" class="btn btn-primary px-5 py-2 font-weight-bold" style="border-radius: 10px; background: #0f766e; border: none;" {{ $unassignedStudents->count() == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-user-plus mr-2"></i> Masukkan ke Halaqah
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('checkAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection

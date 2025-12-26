@extends('layouts.sbadmin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data Santri</h1>
        <a href="{{ route('admin.students.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Profil: {{ $student->name }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nis" class="font-weight-bold">NIS</label>
                        <input type="text" id="nis" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $student->nis) }}" required>
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="name" class="font-weight-bold">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $student->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="classroom" class="font-weight-bold">Kelas/Jenjang</label>
                        <input type="text" id="classroom" name="classroom" class="form-control @error('classroom') is-invalid @enderror" value="{{ old('classroom', $student->classroom) }}" required>
                        @error('classroom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="asrama" class="font-weight-bold">Asrama/Kamar</label>
                        <input type="text" id="asrama" name="asrama" class="form-control @error('asrama') is-invalid @enderror" value="{{ old('asrama', $student->asrama) }}">
                        @error('asrama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="phone" class="font-weight-bold">No. HP Orang Tua</label>
                        <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $student->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="font-weight-bold">Status</label>
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="Aktif" {{ old('status', $student->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Alumni" {{ old('status', $student->status) == 'Alumni' ? 'selected' : '' }}>Alumni</option>
                            <option value="Keluar" {{ old('status', $student->status) == 'Keluar' ? 'selected' : '' }}>Keluar</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="halaqah_id" class="font-weight-bold text-gray-800">Kelompok Halaqah</label>
                        <select id="halaqah_id" name="halaqah_id" class="form-control @error('halaqah_id') is-invalid @enderror">
                            <option value="">-- Tanpa Halaqah --</option>
                            @foreach($halaqahs as $halaqah)
                                <option value="{{ $halaqah->id }}" {{ old('halaqah_id', $student->halaqah_id) == $halaqah->id ? 'selected' : '' }}>
                                    {{ $halaqah->name }} (Ustadz {{ $halaqah->user->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('halaqah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.students.index') }}" class="btn btn-light mr-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

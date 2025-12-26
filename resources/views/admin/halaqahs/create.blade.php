@extends('layouts.sbadmin')

@section('title', 'Tambah Halaqah Baru')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Halaqah</h1>
        <a href="{{ route('admin.halaqahs.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Halaqah Baru</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.halaqahs.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="name" class="font-weight-bold text-gray-800">Nama Halaqah</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Halaqah Abu Bakar" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Berikan nama kelompok halaqah yang unik.</small>
                        </div>

                        <div class="mb-4">
                            <label for="user_id" class="font-weight-bold text-gray-800">Ustadz Pengampu</label>
                            <select id="user_id" name="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Ustadz --</option>
                                @foreach($ustadzs as $ustadz)
                                    <option value="{{ $ustadz->id }}" {{ old('user_id') == $ustadz->id ? 'selected' : '' }}>
                                        {{ $ustadz->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Pilih ustadz yang akan bertanggung jawab atas halaqah ini.</small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.halaqahs.index') }}" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%); border: none;">
                                <i class="fas fa-save mr-1"></i> Simpan Halaqah
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.sbadmin')

@section('title', 'Selamat Datang')

@section('content')
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <div class="card shadow-sm border-0 py-5" style="border-radius: 20px;">
                <div class="card-body">
                    <img src="https://illustrations.popsy.co/gray/work-from-home.svg" style="width: 250px;" class="mb-4">
                    <h2 class="font-weight-bold text-gray-800 mb-3">Selamat Datang, Ustadz {{ auth()->user()->name }}!</h2>
                    <p class="text-muted mb-4 px-lg-5">
                        Anda telah berhasil masuk ke Sistem Halaqah. Namun, saat ini akun Anda <strong>belum dihubungkan ke kelompok halaqah manapun</strong>.
                    </p>
                    <div class="alert alert-info d-inline-block px-4 border-0" style="border-radius: 12px; background: #e0f2f1; color: #00695c;">
                        <i class="fas fa-info-circle mr-2"></i> Silakan hubungi <strong>Administrator</strong> untuk menetapkan kelompok halaqah Anda.
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link text-muted"><i class="fas fa-sign-out-alt mr-1"></i> Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

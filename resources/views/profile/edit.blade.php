@php
    $agent = request()->header('User-Agent');
    $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', $agent);
@endphp

@extends('layouts.sbadmin')

@section('title', 'Profile')

@section('content')

@if($isMobile)
    @include('mobile.profile_content')
@else
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Profil</h1>
    </div>

    <div class="row">
        <!-- Profile Summary Card -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center shadow-lg" style="width: 120px; height: 120px; font-size: 3rem; font-weight: 700; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                    <h4 class="font-weight-bold text-gray-900 mb-1">{{ Auth::user()->name }}</h4>
                    <p class="text-muted mb-4">{{ Auth::user()->email }}</p>
                    
                    <div class="badge badge-primary px-3 py-2 mb-4" style="border-radius: 50px;">
                        @if(Auth::user()->hasRole('admin'))
                            <i class="fas fa-user-shield mr-1"></i> Administrator
                        @elseif(Auth::user()->hasRole('ustadz'))
                            <i class="fas fa-user-tie mr-1"></i> Ustadz Pengampu
                        @else
                            <i class="fas fa-user mr-1"></i> Pengguna
                        @endif
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="text-left px-3">
                        <div class="small font-weight-bold text-muted text-uppercase mb-1">Terdaftar Sejak</div>
                        <div class="h6 mb-3 text-gray-800">{{ Auth::user()->created_at->format('d M Y') }}</div>
                        
                        @if(Auth::user()->hasRole('ustadz') && Auth::user()->halaqah)
                            <div class="small font-weight-bold text-muted text-uppercase mb-1">Halaqah</div>
                            <div class="h6 mb-0 text-gray-800">{{ Auth::user()->halaqah->name }}</div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card shadow border-left-info py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Informasi Keamanan</div>
                            <div class="small text-gray-800">Pastikan Anda menggunakan kata sandi yang kuat dan unik untuk menjaga keamanan akun.</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shield-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forms Column -->
        <div class="col-xl-8 col-lg-7">
            <!-- Update Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Akun</h6>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary">Ganti Kata Sandi</h6>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card shadow mb-4 border-left-danger overflow-hidden">
                <div class="card-body p-0">
                    <div class="p-4">
                        <h6 class="font-weight-bold text-danger mb-3">Zona Bahaya</h6>
                        <p class="small text-muted mb-4">Setelah akun dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Sebelum menghapus akun, harap unduh data atau informasi apa pun yang ingin Anda simpan.</p>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

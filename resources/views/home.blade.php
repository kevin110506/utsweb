@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="container">

    {{-- Hero Section --}}
    <div class="card card-custom bg-primary text-white overflow-hidden mb-5 border-0">
        <div class="row g-0 align-items-center">
            <div class="col-md-8 p-5 z-1">
                <h1 class="display-5 fw-bold mb-3">Selamat Datang di Sistem Akademik</h1>
                <p class="lead mb-4 opacity-75">Platform pengelolaan data Dosen dan Mahasiswa Jurusan Teknologi Informasi yang modern, cepat, dan responsif.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-light btn-lg fw-semibold rounded-pill px-4 shadow-sm text-primary">Kelola Mahasiswa</a>
                    <a href="{{ route('dosen.index') }}" class="btn btn-outline-light btn-lg fw-semibold rounded-pill px-4">Kelola Dosen</a>
                </div>
            </div>
            <div class="col-md-4 text-center p-4 position-relative d-none d-md-block">
                <i class="bi bi-laptop position-absolute top-50 start-50 translate-middle opacity-25" style="font-size: 15rem;"></i>
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-custom h-100 p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-4" style="width: 60px; height: 60px;">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-bold text-uppercase mb-1">Data Mahasiswa</h6>
                        <h3 class="fw-bold mb-0">Tersedia</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center me-4" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-workspace fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-bold text-uppercase mb-1">Data Dosen</h6>
                        <h3 class="fw-bold mb-0">Tersedia</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center me-4" style="width: 60px; height: 60px;">
                        <i class="bi bi-journal-bookmark fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-bold text-uppercase mb-1">Program Studi</h6>
                        <h3 class="fw-bold mb-0">4 Prodi</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
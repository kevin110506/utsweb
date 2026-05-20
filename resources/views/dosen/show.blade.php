@extends('layouts.main')

@section('title', 'Detail Profil Dosen')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <a href="{{ route('dosen.index') }}" class="btn btn-link text-decoration-none text-muted p-0 mb-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>

            <div class="card card-custom overflow-hidden">
                <div class="bg-primary pt-5 pb-4 text-center position-relative">
                    <div class="position-absolute top-0 end-0 p-3">
                        <span class="badge bg-white text-primary rounded-pill px-3 py-2 shadow-sm">{{ $dosen->prodi }}</span>
                    </div>
                    <div class="bg-white text-primary rounded-circle d-inline-flex justify-content-center align-items-center shadow-lg mb-3" style="width: 90px; height: 90px;">
                        <i class="bi bi-person-workspace display-4"></i>
                    </div>
                    <h3 class="fw-bold text-white mb-0">{{ $dosen->nama }}</h3>
                    <p class="text-white-50 fw-medium m-0 mt-1">NIK. {{ $dosen->nik }}</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <h6 class="fw-bold text-secondary text-uppercase tracking-wide mb-4 pb-2 border-bottom">Data Kepegawaian & Kontak</h6>
                    
                    <ul class="list-group list-group-flush border-0">
                        <li class="list-group-item px-0 py-3 border-0 d-flex justify-content-between align-items-start">
                            <div class="text-muted fw-medium"><i class="bi bi-envelope me-2"></i> Email Institusi</div>
                            <div class="fw-semibold text-dark text-end">{{ $dosen->email }}</div>
                        </li>
                        <li class="list-group-item px-0 py-3 border-light d-flex justify-content-between align-items-start">
                            <div class="text-muted fw-medium"><i class="bi bi-telephone me-2"></i> No. Telepon</div>
                            <div class="fw-semibold text-dark text-end">{{ $dosen->notelp }}</div>
                        </li>
                        <li class="list-group-item px-0 py-3 border-light">
                            <div class="text-muted fw-medium mb-2"><i class="bi bi-geo-alt me-2"></i> Alamat Domisili</div>
                            <div class="fw-semibold text-dark bg-light p-3 rounded-3">{{ $dosen->alamat }}</div>
                        </li>
                    </ul>

                    <div class="text-end mt-5">
                        <a href="{{ route('dosen.edit', $dosen->id) }}" class="btn btn-outline-warning rounded-pill px-4 fw-bold">
                            <i class="bi bi-pencil me-1"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
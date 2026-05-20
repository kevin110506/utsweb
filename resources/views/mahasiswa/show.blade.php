@extends('layouts.main')

@section('title', 'Detail Profil Mahasiswa')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-link text-decoration-none text-muted p-0 mb-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>

            <div class="card card-custom overflow-hidden">
                <div class="bg-success pt-5 pb-4 text-center position-relative" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%);">
                    <div class="position-absolute top-0 end-0 p-3">
                        <span class="badge bg-white text-success rounded-pill px-3 py-2 shadow-sm">{{ $mahasiswa->prodi }}</span>
                    </div>
                    <div class="bg-white text-success rounded-circle d-inline-flex justify-content-center align-items-center shadow-lg mb-3" style="width: 90px; height: 90px;">
                        <i class="bi bi-person-badge display-4"></i>
                    </div>
                    <h3 class="fw-bold text-white mb-0">{{ $mahasiswa->nama_lengkap }}</h3>
                    <p class="text-white-50 fw-medium m-0 mt-1">NIM. {{ $mahasiswa->nim }}</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <h6 class="fw-bold text-secondary text-uppercase tracking-wide mb-4 pb-2 border-bottom">Informasi Akademik & Biodata</h6>
                    
                    <ul class="list-group list-group-flush border-0">
                        <li class="list-group-item px-0 py-3 border-0 d-flex justify-content-between align-items-start">
                            <div class="text-muted fw-medium"><i class="bi bi-calendar-event me-2"></i> Tempat, Tgl Lahir</div>
                            <div class="fw-semibold text-dark text-end">
                                {{ $mahasiswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($mahasiswa->tgl_lahir)->format('d F Y') }}
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3 border-light d-flex justify-content-between align-items-start">
                            <div class="text-muted fw-medium"><i class="bi bi-envelope me-2"></i> Email Mahasiswa</div>
                            <div class="fw-semibold text-dark text-end">{{ $mahasiswa->email }}</div>
                        </li>
                        <li class="list-group-item px-0 py-3 border-light">
                            <div class="text-muted fw-medium mb-2"><i class="bi bi-geo-alt me-2"></i> Alamat Domisili</div>
                            <div class="fw-semibold text-dark bg-light p-3 rounded-3">{{ $mahasiswa->alamat }}</div>
                        </li>
                    </ul>

                    <div class="text-end mt-5">
                        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-outline-warning rounded-pill px-4 fw-bold text-dark">
                            <i class="bi bi-pencil me-1"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
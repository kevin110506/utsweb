@extends('layouts.main')

@section('title', 'Home')

@section('content')

<div class="py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <p class="text-muted mb-1 small fw-semibold">Sistem Akademik</p>
            <h2 class="mb-1">Dashboard Jurusan TI</h2>
            <p class="text-muted mb-0">
                Kelola data mahasiswa, dosen, dan program studi dalam satu tempat.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
                Tambah Mahasiswa
            </a>
            <a href="{{ route('dosen.create') }}" class="btn btn-outline-primary">
                Tambah Dosen
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small fw-semibold">Data Utama</p>
                    <h3>Mahasiswa</h3>
                    <p class="text-muted mb-3">Input, edit, dan hapus data mahasiswa.</p>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-primary">
                        Buka Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small fw-semibold">Pengajar</p>
                    <h3>Dosen</h3>
                    <p class="text-muted mb-3">Kelola identitas dosen dan program studi.</p>
                    <a href="{{ route('dosen.index') }}" class="btn btn-sm btn-primary">
                        Buka Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small fw-semibold">Master</p>
                    <h3>Program Studi</h3>
                    <p class="text-muted mb-3">Data master prodi untuk kebutuhan akademik.</p>
                    <button class="btn btn-sm btn-outline-secondary" disabled>
                        Segera Hadir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="mb-2">Ringkasan Sistem</h3>
            <p class="text-muted mb-0">
                Aplikasi ini dipakai untuk mengelola data akademik Jurusan Teknologi Informasi,
                mulai dari NIM, NIK, nama, email, program studi, nomor telepon, hingga alamat.
            </p>
        </div>
    </div>
</div>

@endsection

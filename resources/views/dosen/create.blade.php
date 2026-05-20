@extends('layouts.main')

@section('title', 'Tambah Dosen')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="{{ route('dosen.index') }}" class="btn btn-link text-decoration-none text-muted p-0 mb-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>

            <div class="card card-custom">
                <div class="card-header bg-transparent border-bottom-0 p-4 pb-0">
                    <h4 class="fw-bold m-0"><i class="bi bi-person-plus text-primary me-2"></i>Registrasi Dosen Baru</h4>
                </div>
                
                <div class="card-body p-4 p-md-5 pt-3">
                    <form action="{{ route('dosen.store') }}" method="POST">
                        @csrf
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-3 mb-4">
                                <ul class="m-0 small">
                                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Nomor Induk Karyawan (NIK)</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-credit-card"></i></span>
                                    <input type="text" name="nik" class="form-control" value="{{ old('nik') }}" placeholder="Masukkan NIK">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Nama Lengkap & Gelar</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Dr. Budi Santoso, S.Kom">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Email Institusi</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="dosen@kampus.ac.id">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Nomor Handphone</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="notelp" class="form-control" value="{{ old('notelp') }}" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-medium text-secondary">Program Studi (Homebase)</label>
                                <select name="prodi" class="form-select">
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="TRPL" {{ old('prodi') == 'TRPL' ? 'selected' : '' }}>Teknologi Rekayasa Perangkat Lunak (TRPL)</option>
                                    <option value="MI" {{ old('prodi') == 'MI' ? 'selected' : '' }}>Manajemen Informatika (MI)</option>
                                    <option value="TK" {{ old('prodi') == 'TK' ? 'selected' : '' }}>Teknik Komputer (TK)</option>
                                    <option value="TEKKOM" {{ old('prodi') == 'TEKKOM' ? 'selected' : '' }}>Teknik Telekomunikasi (TEKKOM)</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-medium text-secondary">Alamat Domisili</label>
                                <textarea name="alamat" rows="3" class="form-control" placeholder="Detail alamat saat ini">{{ old('alamat') }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">
                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light rounded-pill px-4 fw-medium">Reset</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-medium shadow-sm">
                                <i class="bi bi-cloud-arrow-up me-2"></i>Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.main')

@section('title', 'Edit Dosen')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="{{ route('dosen.index') }}" class="btn btn-link text-decoration-none text-muted p-0 mb-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>

            <div class="card card-custom">
                <div class="card-header bg-transparent border-bottom-0 p-4 pb-0">
                    <h4 class="fw-bold m-0"><i class="bi bi-pencil-square text-warning me-2"></i>Perbarui Data Dosen</h4>
                </div>
                
                <div class="card-body p-4 p-md-5 pt-3">
                    <form action="{{ route('dosen.update', $dosen->id) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                    <input type="text" name="nik" class="form-control" value="{{ old('nik', $dosen->nik) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Nama Lengkap & Gelar</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $dosen->nama) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Email Institusi</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $dosen->email) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Nomor Handphone</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="notelp" class="form-control" value="{{ old('notelp', $dosen->notelp) }}">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-medium text-secondary">Program Studi (Homebase)</label>
                                <select name="prodi" class="form-select">
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="TRPL" {{ old('prodi', $dosen->prodi) == 'TRPL' ? 'selected' : '' }}>Teknologi Rekayasa Perangkat Lunak (TRPL)</option>
                                    <option value="MI" {{ old('prodi', $dosen->prodi) == 'MI' ? 'selected' : '' }}>Manajemen Informatika (MI)</option>
                                    <option value="TK" {{ old('prodi', $dosen->prodi) == 'TK' ? 'selected' : '' }}>Teknik Komputer (TK)</option>
                                    <option value="TEKKOM" {{ old('prodi', $dosen->prodi) == 'TEKKOM' ? 'selected' : '' }}>Teknik Telekomunikasi (TEKKOM)</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-medium text-secondary">Alamat Domisili</label>
                                <textarea name="alamat" rows="3" class="form-control">{{ old('alamat', $dosen->alamat) }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold shadow-sm">
                                <i class="bi bi-check2-circle me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
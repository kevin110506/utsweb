@extends('layouts.main')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-link text-decoration-none text-muted p-0 mb-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>

            <div class="card card-custom">
                <div class="card-header bg-transparent border-bottom-0 p-4 pb-0">
                    <h4 class="fw-bold m-0"><i class="bi bi-person-plus text-primary me-2"></i>Registrasi Mahasiswa Baru</h4>
                </div>
                
                <div class="card-body p-4 p-md-5 pt-3">
                    <form action="{{ route('mahasiswa.store') }}" method="POST">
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
                                <label class="form-label fw-medium text-secondary">Nomor Induk Mahasiswa (NIM)</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-card-text"></i></span>
                                    <input type="text" name="nim" class="form-control" value="{{ old('nim') }}" placeholder="Contoh: 2101092000">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Nama Lengkap Sesuai Ijazah</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" placeholder="Masukkan Nama Lengkap">
                                </div>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-medium text-secondary">Tempat Lahir</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" placeholder="Kota/Kab">
                                </div>
                            </div>

                            <div class="col-md-7">
                                <label class="form-label fw-medium text-secondary">Tanggal Lahir</label>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <select name="tanggal" class="form-select">
                                            <option value="">Tgl</option>
                                            @for ($i=1; $i<=31; $i++) <option value="{{$i}}" {{ old('tanggal') == $i ? 'selected' : '' }}>{{$i}}</option> @endfor
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <select name="bulan" class="form-select">
                                            <option value="">Bulan</option>
                                            @php $names = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; @endphp
                                            @foreach($names as $key => $name) <option value="{{$key+1}}" {{ old('bulan') == $key+1 ? 'selected' : '' }}>{{$name}}</option> @endforeach
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <select name="tahun" class="form-select">
                                            <option value="">Tahun</option>
                                            @for ($i=date('Y'); $i>=1990; $i--) <option value="{{$i}}" {{ old('tahun') == $i ? 'selected' : '' }}>{{$i}}</option> @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Email Mahasiswa</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="mahasiswa@kampus.ac.id">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-secondary">Program Studi</label>
                                <select name="prodi" class="form-select">
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="TRPL" {{ old('prodi') == 'TRPL' ? 'selected' : '' }}>TRPL</option>
                                    <option value="MI" {{ old('prodi') == 'MI' ? 'selected' : '' }}>MI</option>
                                    <option value="TK" {{ old('prodi') == 'TK' ? 'selected' : '' }}>TK</option>
                                    <option value="TEKKOM" {{ old('prodi') == 'TEKKOM' ? 'selected' : '' }}>TEKKOM</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-medium text-secondary">Alamat Domisili Lengkap</label>
                                <textarea name="alamat" rows="3" class="form-control" placeholder="Jalan, Kelurahan, Kecamatan">{{ old('alamat') }}</textarea>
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
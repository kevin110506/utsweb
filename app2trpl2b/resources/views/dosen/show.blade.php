@extends('layouts.main')

@section('title', 'Detail Dosen')

@section('content')

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Detail Data Dosen</h4>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">NIK</th>
                    <td>{{ $dosen->nik }}</td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>{{ $dosen->nama }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $dosen->email }}</td>
                </tr>
                <tr>
                    <th>No Telepon</th>
                    <td>{{ $dosen->notelp }}</td>
                </tr>
                <tr>
                    <th>Program Studi</th>
                    <td>{{ $dosen->prodi }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $dosen->alamat }}</td>
                </tr>
            </table>

            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</div>

@endsection

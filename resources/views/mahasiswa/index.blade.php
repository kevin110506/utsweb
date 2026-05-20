@extends('layouts.main')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0"><i class="bi bi-people-fill text-primary me-2"></i>Data Mahasiswa</h3>
            <p class="text-muted m-0 mt-1">Manajemen data akademik mahasiswa Jurusan TI.</p>
        </div>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-medium">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
        </a>
    </div>

    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-custom table-hover align-middle m-0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>NIM</th>
                        <th>Identitas Mahasiswa</th>
                        <th>TTL</th>
                        <th>Program Studi</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $item)
                        <tr>
                            <td class="text-center text-muted fw-medium">{{ $loop->iteration + ($mahasiswa->currentPage() - 1) * $mahasiswa->perPage() }}</td>
                            <td><span class="badge badge-soft-success rounded-pill">{{ $item->nim }}</span></td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->nama_lengkap }}</div>
                                <div class="small text-muted"><i class="bi bi-envelope me-1"></i>{{ $item->email }}</div>
                            </td>
                            <td>
                                <div class="small fw-medium">{{ $item->tempat_lahir }}</div>
                                <div class="small text-muted">{{ \Carbon\Carbon::parse($item->tgl_lahir)->format('d F Y') }}</div>
                            </td>
                            <td><span class="fw-medium text-secondary">{{ $item->prodi }}</span></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('mahasiswa.show', $item->id) }}" class="btn btn-sm btn-light text-primary rounded-circle" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('mahasiswa.edit', $item->id) }}" class="btn btn-sm btn-light text-warning rounded-circle" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('mahasiswa.destroy', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa ini secara permanen?');">
                                        @method('DELETE')
                                        @csrf
                                        <button class="btn btn-sm btn-light text-danger rounded-circle" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-3 d-block mb-3 opacity-25"></i>
                                Belum ada data mahasiswa terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 d-flex justify-content-center">
        {{ $mahasiswa->links() }}
    </div>
</div>
@endsection
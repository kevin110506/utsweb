@extends('layouts.main')

@section('title', 'Data Dosen')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0"><i class="bi bi-person-workspace text-primary me-2"></i>Tenaga Pendidik</h3>
            <p class="text-muted m-0 mt-1">Manajemen data dosen Jurusan TI.</p>
        </div>
        <a href="{{ route('dosen.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-medium">
            <i class="bi bi-plus-lg me-1"></i> Tambah Dosen
        </a>
    </div>

    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-custom table-hover align-middle m-0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Kontak</th>
                        <th>Program Studi</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dosen as $item)
                        <tr>
                            <td class="text-center text-muted fw-medium">{{ $loop->iteration + ($dosen->currentPage() - 1) * $dosen->perPage() }}</td>
                            <td><span class="badge badge-soft-primary rounded-pill">{{ $item->nik }}</span></td>
                            <td class="fw-semibold text-dark">{{ $item->nama }}</td>
                            <td>
                                <div class="small"><i class="bi bi-envelope text-muted me-1"></i> {{ $item->email }}</div>
                                <div class="small"><i class="bi bi-telephone text-muted me-1"></i> {{ $item->notelp }}</div>
                            </td>
                            <td><span class="fw-medium text-secondary">{{ $item->prodi }}</span></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('dosen.show', $item->id) }}" class="btn btn-sm btn-light text-primary rounded-circle" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('dosen.edit', $item->id) }}" class="btn btn-sm btn-light text-warning rounded-circle" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('dosen.destroy', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus data dosen ini secara permanen?');">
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
                                Belum ada data dosen terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 d-flex justify-content-center">
        {{ $dosen->links() }}
    </div>
</div>
@endsection
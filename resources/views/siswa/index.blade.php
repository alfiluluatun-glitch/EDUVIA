@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="page-title mb-0">Data Siswa</h3>
        <small class="text-muted">Total {{ $siswa->total() }} siswa</small>
    </div>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Siswa</a>
</div>

<div class="card p-4">
    <form method="GET" action="{{ route('siswa.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control border-start-0" placeholder="Cari nama, nomor induk, atau email...">
            </div>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('siswa.index') }}" class="btn btn-light">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Nomor Induk</th>
                    <th>JK</th>
                    <th>Telepon</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $s)
                <tr>
                    <td>{{ $siswa->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="avatar me-3">{{ strtoupper(substr($s->nama_lengkap, 0, 1)) }}</span>
                            <div>
                                <div class="fw-semibold">{{ $s->nama_lengkap }}</div>
                                <small class="text-muted">{{ $s->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $s->nomor_induk }}</td>
                    <td>
                       <span class="badge rounded-pill {{ $s->jenis_kelamin == 'Laki-laki' ? 'text-primary' : 'text-danger' }}"
                        style="{{ $s->jenis_kelamin == 'Laki-laki' ? 'background-color: #DBEAFE;' : 'background-color: #FCE7F3;' }}">
                        {{ $s->jenis_kelamin }}
                    </span>
                    </td>
                    <td>{{ $s->nomor_telepon }}</td>
                    <td class="text-center">
                        <a href="{{ route('siswa.show', $s->id) }}" class="btn btn-icon btn-info text-white"  style="background-color: #8B5CF6;" title="Detail"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-icon btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data {{ $s->nama_lengkap }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-icon btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>Data tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $siswa->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

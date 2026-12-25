@extends('layouts.app')
@section('title', 'Detail Siswa')

@section('content')
<h3 class="page-title mb-4">Detail Siswa</h3>

<div class="card overflow-hidden">
    <div class="p-4 text-white d-flex align-items-center" style="background:linear-gradient(120deg,#4f46e5,#06b6d4)">
        <span class="avatar me-3" style="width:70px;height:70px;font-size:28px;background:rgba(162, 130, 226, 0.4)">
            {{ strtoupper(substr($siswa->nama_lengkap, 0, 1)) }}
        </span>
        <div>
            <h4 class="fw-bold mb-0">{{ $siswa->nama_lengkap }}</h4><div class="col-md-6"><small class="text-muted d-block">Email</small><span class="fw-semibold">{{ $siswa->email }}</span></div>
            <small class="opacity-75">No. Induk: {{ $siswa->nomor_induk }}</small>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-4">
            <div class="col-md-6"><small class="text-muted d-block">Jenis Kelamin</small><span class="fw-semibold">{{ $siswa->jenis_kelamin }}</span></div>
            <div class="col-md-6"><small class="text-muted d-block">Tempat, Tanggal Lahir</small>
                <span class="fw-semibold">{{ $siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') }}</span></div>
            <div class="col-md-6"><small class="text-muted d-block">Nomor Telepon</small><span class="fw-semibold">{{ $siswa->nomor_telepon }}</span></div>
            <div class="col-12"><small class="text-muted d-block">Alamat</small><span class="fw-semibold">{{ $siswa->alamat }}</span></div>
        </div>

        <div class="mt-4">
            <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
            <a href="{{ route('siswa.index') }}" class="btn btn-primary">Kembali</a>
        </div>
    </div>
</div>
@endsection
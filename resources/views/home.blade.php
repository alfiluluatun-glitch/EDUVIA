@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
@php
    $total     = \App\Models\Siswa::count();
    $laki      = \App\Models\Siswa::where('jenis_kelamin', 'Laki-laki')->count();
    $perempuan = \App\Models\Siswa::where('jenis_kelamin', 'Perempuan')->count();
    $terbaru   = \App\Models\Siswa::latest()->take(5)->get();
@endphp

{{-- Banner --}}
<div class="card text-white p-4 p-md-5 mb-4" style="background:linear-gradient(120deg,#4f46e5,#06b6d4)">
    <h2 class="fw-bold mb-1">Selamat Datang di EDUVIA 👋</h2>
    <p class="mb-3 opacity-75">Kelola data siswa dengan mudah, cepat, dan rapi.</p>
    <div>
        <a href="{{ route('siswa.create') }}" class="btn btn-light text-primary me-2"><i class="bi bi-plus-lg"></i> Tambah Siswa</a>
        <a href="{{ route('siswa.index') }}" class="btn btn-outline-light">Lihat Data</a>
    </div>
</div>

{{-- Statistik --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-4 flex-row align-items-center">
            <div class="stat-icon me-3" style="background:#4f46e5"><i class="bi bi-people-fill"></i></div>
            <div><div class="text-muted small">Total Siswa</div><h3 class="fw-bold mb-0">{{ $total }}</h3></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-4 flex-row align-items-center">
            <div class="stat-icon me-3" style="background:#06b6d4"><i class="bi bi-gender-male"></i></div>
            <div><div class="text-muted small">Laki-laki</div><h3 class="fw-bold mb-0">{{ $laki }}</h3></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-4 flex-row align-items-center">
            <div class="stat-icon me-3" style="background:#ec4899"><i class="bi bi-gender-female"></i></div>
            <div><div class="text-muted small">Perempuan</div><h3 class="fw-bold mb-0">{{ $perempuan }}</h3></div>
        </div>
    </div>
</div>

{{-- Siswa terbaru --}}
<div class="card p-4">
    <h5 class="fw-bold mb-3">Siswa Terbaru</h5>
    @forelse($terbaru as $s)
        <div class="d-flex align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
            <span class="avatar me-3">{{ strtoupper(substr($s->nama_lengkap, 0, 1)) }}</span>
            <div class="flex-grow-1">
                <div class="fw-semibold">{{ $s->nama_lengkap }}</div>
                <small class="text-muted">{{ $s->nomor_induk }}</small>
            </div>
            <a href="{{ route('siswa.show', $s->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
        </div>
    @empty
        <p class="text-muted text-center my-3">Belum ada data siswa.</p>
    @endforelse
</div>
@endsection
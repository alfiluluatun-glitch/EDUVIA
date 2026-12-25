@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
<h3 class="page-title mb-4">Tambah Siswa</h3>
<div class="card p-4">
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        @include('siswa._form')
        <div class="mt-4">
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-primary">Kembali</a>
        </div>
    </form>
</div>
@endsection
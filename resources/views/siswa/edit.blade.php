@extends('layouts.app')
@section('title', 'Edit Siswa')

@section('content')
<h3 class="page-title mb-4">Edit Siswa</h3>
<div class="card p-4">
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf @method('PUT')
        @include('siswa._form')
        <div class="mt-4">
            <button class="btn btn-warning"><i class="bi bi-arrow-repeat me-1"></i> Perbarui</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-primary">Kembali</a>
        </div>
    </form>
</div>
@endsection
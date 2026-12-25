{{-- Mengambil data siswa. Jika tidak ada, nilainya null --}}
@php $s = $siswa ?? null; @endphp

{{-- Membuat baris form dengan jarak antar kolom --}}
<div class="row g-3">

    {{-- Bagian input Nomor Induk --}}
    <div class="col-md-6">
        <label class="form-label">Nomor Induk</label>
        {{-- Mengisi nomor induk dari input sebelumnya atau data siswa --}}
        <input type="text" name="nomor_induk" value="{{ old('nomor_induk',$s->nomor_induk ?? '') }}" class="form-control @error('nomor_induk') is-invalid @enderror">
        {{-- Menampilkan pesan error nomor induk --}}
        @error('nomor_induk')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Bagian input Nama Lengkap --}}
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap</label>
        {{-- Mengisi nama dari input sebelumnya atau data siswa --}}
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap',$s->nama_lengkap ?? '') }}" class="form-control @error('nama_lengkap') is-invalid @enderror">
        {{-- Menampilkan pesan error nama lengkap --}}
        @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Bagian pilihan Jenis Kelamin --}}
    <div class="col-md-4">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            {{-- Membuat pilihan Laki-laki dan Perempuan --}}
            @foreach(['Laki-laki','Perempuan'] as $jk)
                {{-- Memilih otomatis sesuai data siswa atau input sebelumnya --}}
                <option value="{{ $jk }}" @selected(old('jenis_kelamin',$s->jenis_kelamin ?? '')==$jk)>{{ $jk }}</option>
            @endforeach
        </select>
        {{-- Menampilkan pesan error jenis kelamin --}}
        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Bagian input Tempat Lahir --}}
    <div class="col-md-4">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir',$s->tempat_lahir ?? '') }}" class="form-control @error('tempat_lahir') is-invalid @enderror">
        {{-- Menampilkan pesan error tempat lahir --}}
        @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Bagian input Tanggal Lahir --}}
    <div class="col-md-4">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir',$s->tanggal_lahir ?? '') }}" class="form-control @error('tanggal_lahir') is-invalid @enderror">
        {{-- Menampilkan pesan error tanggal lahir --}}
        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Bagian input Alamat --}}
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat',$s->alamat ?? '') }}</textarea>
        {{-- Menampilkan pesan error alamat --}}
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Bagian input Nomor Telepon --}}
    <div class="col-md-6">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon',$s->nomor_telepon ?? '') }}" class="form-control @error('nomor_telepon') is-invalid @enderror">
        {{-- Menampilkan pesan error nomor telepon --}}
        @error('nomor_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Bagian input Email --}}
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email',$s->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
        {{-- Menampilkan pesan error email --}}
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

</div>
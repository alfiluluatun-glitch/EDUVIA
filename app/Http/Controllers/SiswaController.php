<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Tampil data + pencarian
    public function index(Request $request)
    {
        $siswa = Siswa::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nomor_induk', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('siswa.index', compact('siswa'));
    }

    // Form tambah
    public function create()
    {
        return view('siswa.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_induk'   => 'required|unique:siswas,nomor_induk',
            'nama_lengkap'  => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'nomor_telepon' => 'required|max:20',
            'email'         => 'required|email|unique:siswas,email',
        ]);

        Siswa::create($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // Detail
    public function show(Siswa $siswa)
    {
        return view('siswa.lihat', compact('siswa'));
    }

    // Form edit
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    // Simpan perubahan
    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nomor_induk'   => 'required|unique:siswas,nomor_induk,' . $siswa->id,
            'nama_lengkap'  => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'nomor_telepon' => 'required|max:20',
            'email'         => 'required|email|unique:siswas,email,' . $siswa->id,
        ]);

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Hapus
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
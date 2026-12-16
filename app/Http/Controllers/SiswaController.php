<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan semua data siswa + fitur pencarian
    public function index(Request $request)
    {
        $search = $request->input('search');

        $siswas = Siswa::when($search, function ($query, $search) {
            return $query->where('nis', 'like', "%{$search}%")
                         ->orWhere('nama', 'like', "%{$search}%")
                         ->orWhere('kelas', 'like', "%{$search}%")
                         ->orWhere('jurusan', 'like', "%{$search}%");
        })->latest()->get();

        return view('siswa', compact('siswas', 'search'));
    }

    // Menampilkan form tambah siswa
    public function create()
    {
        return view('siswa_create');
    }

    // Menyimpan data siswa baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nis'     => 'required|unique:siswas,nis',
            'nama'    => 'required',
            'kelas'   => 'required',
            'jurusan' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    // Menampilkan form edit siswa
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa_edit', compact('siswa'));
    }

    // Menyimpan perubahan data siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis'     => 'required|unique:siswas,nis,' . $siswa->id,
            'nama'    => 'required',
            'kelas'   => 'required',
            'jurusan' => 'required',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    // Menghapus data siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    // Mencetak laporan data siswa
    public function cetak()
    {
        $siswas = Siswa::orderBy('kelas', 'asc')->orderBy('nama', 'asc')->get();
        return view('siswa_cetak', compact('siswas'));
    }
}
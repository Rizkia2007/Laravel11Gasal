<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    // Menampilkan seluruh data mahasiswa
    public function index()
    {
        $mahasiswa = Mahasiswa::all();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Menyimpan data mahasiswa
    

public function store(Request $request)
{
    // Validasi data mahasiswa
    $request->validate([
        'nim' => 'required|unique:mahasiswas|max:10',
        'nama' => 'required|min:3',
        'jurusan' => 'required',
        'foto' => 'nullable|image|max:2048',
    ], [
        'nim.required' => 'NIM wajib diisi.',
        'nim.unique' => 'NIM ini sudah terdaftar.',
        'nama.required' => 'Nama wajib diisi.',
        'nama.min' => 'Nama minimal 3 karakter.',
        'jurusan.required' => 'Jurusan wajib diisi.',
        'foto.image' => 'File harus berupa gambar.',
        'foto.max' => 'Ukuran foto maksimal 2MB.',
    ]);

    // Mengambil data selain foto
    $data = $request->except('foto');

    // Upload foto jika tersedia
    if ($request->hasFile('foto')) {
        $path = $request->file('foto')->store(
            'mahasiswa_fotos',
            'public'
        );

        $data['foto'] = $path;
    }

    // Menyimpan data mahasiswa
    Mahasiswa::create($data);

    return redirect('/mahasiswa')->with(
        'success',
        'Data mahasiswa berhasil ditambahkan!'
    );
}


    // Menampilkan form edit
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Memperbarui data mahasiswa
    

public function update(Request $request, Mahasiswa $mahasiswa)
{
    $request->validate([
        'nim' => 'required|max:10|unique:mahasiswas,nim,' . $mahasiswa->id,
        'nama' => 'required|min:3',
        'jurusan' => 'required',
        'foto' => 'nullable|image|max:2048',
    ], [
        'nim.unique' => 'NIM ini sudah terdaftar.',
        'nama.min' => 'Nama minimal 3 karakter.',
        'foto.image' => 'File harus berupa gambar.',
        'foto.max' => 'Ukuran foto maksimal 2MB.',
    ]);

    $data = $request->except('foto');

    if ($request->hasFile('foto')) {

        // Hapus foto lama jika tersedia
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        // Upload foto baru
        $path = $request->file('foto')->store(
            'mahasiswa_fotos',
            'public'
        );

        $data['foto'] = $path;
    }

    $mahasiswa->update($data);

    return redirect('/mahasiswa')->with(
        'success',
        'Data mahasiswa berhasil diperbarui!'
    );
}



    
public function destroy(Mahasiswa $mahasiswa)
{
    // Memastikan data mahasiswa tersedia
    if (!$mahasiswa) {
        abort(404, 'Data Mahasiswa tidak ditemukan.');
    }

    $mahasiswa->delete();

    return redirect('/mahasiswa')->with(
        'success',
        'Data mahasiswa berhasil dihapus!'
    );
}



    // Menampilkan detail mahasiswa
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

 
public function download(Mahasiswa $mahasiswa)
{
    if (
        $mahasiswa->foto &&
        Storage::disk('public')->exists($mahasiswa->foto)
    ) {
        return Storage::disk('public')->download(
            $mahasiswa->foto,
            'foto-profil-' . $mahasiswa->nim . '.jpg'
        );
    }

    return redirect('/mahasiswa')->with(
        'error',
        'File tidak ditemukan atau belum diunggah.'
    );
}

    
}

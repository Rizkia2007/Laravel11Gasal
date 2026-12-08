
@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')

<div class="card">
    <div class="card-body">

        @if ($mahasiswa->foto)
            <img src="{{ asset('storage/' . $mahasiswa->foto) }}"
                 alt="Foto {{ $mahasiswa->nama }}"
                 style="max-width:200px;">
        @else
            <p>Tidak ada foto profil.</p>
        @endif

        <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
        <p><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
        <p><strong>Jurusan:</strong> {{ $mahasiswa->jurusan }}</p>

        <hr>

        <a href="{{ route('mahasiswa.index') }}">
            Kembali ke Daftar
        </a>

        @if ($mahasiswa->foto)
            <a href="{{ route('mahasiswa.download', $mahasiswa->id) }}">
                Download Foto
            </a>
        @endif

        @if (auth()->user()->role == 'kaprodi')

            <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}">
                Edit Data
            </a>

            <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}"
                  method="POST" style="display:inline;">

                @csrf
                @method('DELETE')

                <button type="submit"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                    Hapus
                </button>
            </form>

        @endif

    </div>
</div>

@endsection

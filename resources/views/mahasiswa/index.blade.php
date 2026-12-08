
@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

    <h2>Tabel Data Mahasiswa</h2>

    @if (auth()->user()->role == 'kaprodi')
        <a href="{{ route('mahasiswa.create') }}">
            Tambah Mahasiswa
        </a>
    @endif

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($mahasiswa as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->jurusan }}</td>

                <td>
                    <a href="{{ route('mahasiswa.show', $mhs->id) }}">
                        Detail
                    </a>

                    @if (auth()->user()->role == 'kaprodi')
                        |
                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}">
                            Edit
                        </a>

                        |

                        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                              method="POST" style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

@endsection

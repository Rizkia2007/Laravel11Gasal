
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f1ff;
            margin: 0;
            padding: 40px 15px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #7654a8;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
            margin-bottom: 5px;
        }

        input:focus {
            outline: none;
            border-color: #9875cc;
        }

        input.is-invalid {
            border: 1px solid #dc3545;
            background: #fffafa;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-bottom: 15px;
            display: block;
        }

        .form-group {
            margin-bottom: 18px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #9875cc;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #7654a8;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #7654a8;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Data Mahasiswa</h2>

    <<form action="/mahasiswa" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>NIM</label>

            <input
                type="text"
                name="nim"
                value="{{ old('nim') }}"
                placeholder="Masukkan NIM"
                class="{{ $errors->has('nim') ? 'is-invalid' : '' }}"
            >

            @error('nim')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>

            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Masukkan nama mahasiswa"
                class="{{ $errors->has('nama') ? 'is-invalid' : '' }}"
            >

            @error('nama')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Jurusan</label>

            <input
                type="text"
                name="jurusan"
                value="{{ old('jurusan') }}"
                placeholder="Masukkan jurusan"
                class="{{ $errors->has('jurusan') ? 'is-invalid' : '' }}"
            >

            @error('jurusan')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>


<div class="form-group">
    <label for="foto">Foto Profil (Maksimal 2MB)</label>

    <input
        type="file"
        name="foto"
        id="foto"
        accept="image/*"
        class="{{ $errors->has('foto') ? 'is-invalid' : '' }}"
    >

    @error('foto')
        <span class="error">{{ $message }}</span>
    @enderror
</div>


        <button type="submit">Simpan Data</button>
    </form>

    <a href="/mahasiswa" class="back">← Kembali ke Data Mahasiswa</a>

</div>

</body>
</html>

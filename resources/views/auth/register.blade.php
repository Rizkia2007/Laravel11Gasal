
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Informasi Mahasiswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #eef3fa;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .container {
            width: 950px;
            max-width: 100%;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(24,49,91,.12);
        }

        .left {
            background: linear-gradient(145deg, #102c55, #1c5795);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            width: 55px;
            height: 55px;
            background: rgba(255,255,255,.15);
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 25px;
            margin-bottom: 35px;
        }

        .left h1 { font-size: 30px; line-height: 1.4; margin-bottom: 18px; }

        .left p { color: #d5e5f7; font-size: 14px; line-height: 1.8; }

        .right { padding: 45px 50px; }

        h2 { color: #183454; font-size: 26px; margin-bottom: 10px; }

        .subtitle { color: #8491a3; font-size: 13px; margin-bottom: 27px; }

        label {
            display: block;
            color: #34445a;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce3ec;
            border-radius: 9px;
            outline: none;
            margin-bottom: 17px;
            font-family: inherit;
        }

        input:focus { border-color: #2868ae; }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #1e5794;
            color: white;
            font-weight: 700;
            cursor: pointer;
            margin-top: 5px;
        }

        button:hover { background: #153e6d; }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: -12px;
            margin-bottom: 13px;
        }

        .footer {
            text-align: center;
            margin-top: 23px;
            font-size: 13px;
            color: #8491a3;
        }

        a { color: #1e5794; text-decoration: none; font-weight: 600; }

        @media(max-width:700px) {
            .container { grid-template-columns: 1fr; }
            .left { padding: 35px; }
            .right { padding: 35px 30px; }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="left">
        <div class="logo">🎓</div>

        <h1>Bergabung Bersama Kami</h1>

        <p>
            Buat akun Sistem Informasi Mahasiswa untuk
            mendapatkan akses ke informasi dan layanan
            akademik dalam satu platform.
        </p>
    </div>

    <div class="right">
        <h2>Buat Akun Baru</h2>

        <p class="subtitle">Lengkapi informasi untuk mendaftar.</p>

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap" required>

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com" required>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Minimal 6 karakter" required>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password" required>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <div class="footer">
            Sudah memiliki akun?
            <a href="{{ url('/login') }}">Login di sini</a>
        </div>
    </div>

</div>

</body>
</html>

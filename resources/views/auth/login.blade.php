
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Mahasiswa</title>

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
            min-height: 570px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(24, 49, 91, .12);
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
            border-radius: 14px;
            background: rgba(255,255,255,.15);
            display: grid;
            place-items: center;
            font-size: 25px;
            margin-bottom: 35px;
        }

        .left h1 {
            font-size: 30px;
            line-height: 1.35;
            margin-bottom: 18px;
        }

        .left p {
            color: #d5e5f7;
            font-size: 14px;
            line-height: 1.8;
        }

        .right { padding: 65px 50px; }

        .right h2 {
            color: #183454;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #8491a3;
            font-size: 13px;
            margin-bottom: 35px;
        }

        label {
            display: block;
            font-size: 13px;
            color: #34445a;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dce3ec;
            border-radius: 9px;
            margin-bottom: 22px;
            outline: none;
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
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover { background: #153e6d; }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        .message {
            background: #e8f7ee;
            color: #21834b;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #8491a3;
        }

        a { color: #1e5794; text-decoration: none; font-weight: 600; }

        @media(max-width: 700px) {
            .container { grid-template-columns: 1fr; }
            .left { padding: 35px; }
            .right { padding: 40px 30px; }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="left">
        <div class="logo">🎓</div>

        <h1>Sistem Informasi Mahasiswa</h1>

        <p>
            Selamat datang di portal akademik mahasiswa.
            Silakan masuk untuk mengakses informasi dan
            layanan data mahasiswa secara mudah dan praktis.
        </p>
    </div>

    <div class="right">
        <h2>Selamat Datang!</h2>

        <p class="subtitle">Silakan login ke akun Anda.</p>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="message">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com" required>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Masukkan password" required>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Masuk ke Akun</button>
        </form>

        <div class="footer">
            Belum memiliki akun?
            <a href="{{ url('/register') }}">Daftar sekarang</a>
        </div>
    </div>

</div>

</body>
</html>

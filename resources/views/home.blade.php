
@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')

<style>
    body {
        background-color: #f8f5fc;
        font-family: Arial, sans-serif;
    }

    header {
        background: #ffffff !important;
        color: #8b5cf6 !important;
        border-bottom: 1px solid #eee5fa;
    }

    header h1 {
        margin: 0;
    }

    main {
        padding: 30px !important;
        padding-bottom: 100px !important;
    }

    .dashboard {
        max-width: 1000px;
        margin: auto;
    }

    .welcome-card {
        background: linear-gradient(135deg, #c084fc, #8b5cf6);
        color: white;
        padding: 40px;
        border-radius: 20px;
        margin-bottom: 25px;
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.15);
    }

    .welcome-card h2 {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .welcome-card p {
        font-size: 15px;
        line-height: 1.6;
    }

    .profile-card {
        background: white;
        padding: 25px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .profile-card h3 {
        color: #8b5cf6;
        margin-top: 0;
    }

    .profile-info {
        color: #555;
        line-height: 2;
    }

    .info-container {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .info-card {
        background: white;
        flex: 1;
        min-width: 180px;
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .info-card h3 {
        color: #8b5cf6;
        margin-top: 0;
    }

    .info-card p {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
    }

    .welcome-card .subtitle {
        color: #f5eaff;
    }

    @media (max-width: 600px) {
        main {
            padding: 15px !important;
        }

        .welcome-card {
            padding: 25px;
        }
    }
</style>

<div class="dashboard">

    <div class="welcome-card">
        <h2>Selamat Datang! 👋</h2>

        <p>
            Halo, <strong>{{ $nama_lengkap }}</strong>!
            Selamat datang di halaman dashboard mahasiswa.
        </p>

        <p class="subtitle">
            Tetap semangat belajar dan terus kembangkan kemampuanmu.
        </p>
    </div>

    <div class="profile-card">
        <h3>Profil Mahasiswa</h3>

        <div class="profile-info">
            <p><strong>Nama:</strong> {{ $nama_lengkap }}</p>
            <p><strong>Program Studi:</strong> Informatika</p>
            <p><strong>Universitas:</strong> Universitas Bhineka Nusantara</p>
        </div>
    </div>

    <div class="info-container">

        <div class="info-card">
            <h3>📚 Pendidikan</h3>
            <p>
                Terus belajar dan tingkatkan pengetahuan
                di bidang teknologi informasi.
            </p>
        </div>

        <div class="info-card">
            <h3>💻 Pengembangan</h3>
            <p>
                Belajar membuat website menggunakan
                framework Laravel.
            </p>
        </div>

        <div class="info-card">
            <h3>✨ Motivasi</h3>
            <p>
                Jangan berhenti mencoba karena setiap
                proses adalah bagian dari pembelajaran.
            </p>
        </div>

    </div>

</div>

@endsection

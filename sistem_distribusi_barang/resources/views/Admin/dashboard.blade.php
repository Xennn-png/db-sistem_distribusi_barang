@extends('layouts.app')

@section('title', 'Dashboard Admin - Sistem Distribusi Barang')

@section('content')
<style>
    .intro-text {
        text-align: center;
        margin-bottom: 30px;
    }

    .intro-text h2 {
        font-weight: bold;
    }

    .intro-text p {
        font-size: 16px;
    }

    .feature-box {
        text-align: center;
        padding: 20px;
        border-radius: 10px;
        background-color: #f5f5f5;
        transition: 0.3s;
        height: 100%;
    }

    .feature-box:hover {
        background-color: #e1f7ff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .feature-box img {
        max-width: 100%;
        height: 250px;
        object-fit: cover;
        margin-bottom: 15px;
        border-radius: 5px;
    }

    .feature-label {
        font-weight: bold;
        margin-top: 10px;
        font-size: 16px;
        color: #000;
    }

    .user-greeting {
        margin-bottom: 10px;
        font-size: 18px;
    }
</style>

<div class="container mt-4">

    <!-- Greeting -->
    <div class="user-greeting">
        Selamat Datang, <strong>{{ $pegawai->nama_pegawai ?? Auth::user()->name }}</strong>!
    </div>

    <!-- Intro -->
    <div class="intro-text">
        <h2>“Distribusi Barang Lebih Mudah dan Transparan”</h2>
        <p>Kelola dan pantau barang habis pakai di Diskominfo secara cepat, tepat, dan efisien.</p>
    </div>

    <!-- Features khusus Admin -->
    <div class="row justify-content-center mb-5">
        <!-- Kelola Barang -->
        <div class="col-12 col-md-6 mb-3 text-center">
            <a href="{{ route('barang.index') }}" style="text-decoration:none; color:inherit;">
                <div class="feature-box">
                    <img src="{{ asset('Mengelola-stok-barang.jpg') }}" alt="Kelola Barang">
                    <div class="feature-label">Kelola Stok Barang</div>
                </div>
            </a>
        </div>

        <!-- Persetujuan Pengajuan -->
        <div class="col-12 col-md-6 mb-3 text-center">
            <a href="{{ route('persetujuan.index') }}" style="text-decoration:none; color:inherit;">
                <div class="feature-box">
                    <img src="{{ asset('Persetujuan.jpg') }}" alt="Persetujuan Barang">
                    <div class="feature-label">Persetujuan Pengajuan</div>
                </div>
            </a>
        </div>
    </div>

</div>
@endsection

@extends('layouts.app')

@section('title', 'Pengajuan Berhasil')

@section('content')
<style>
    .success-container {
        background-color: #ffffff;
        padding: 50px;
        border-radius: 8px;
        text-align: center;
        max-width: 800px;
        margin: auto;
    }

    .success-title {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .success-subtitle {
        font-size: 16px;
        margin-bottom: 30px;
    }

    .back-btn {
        background-color: #C3FF00;
        color: black;
        font-weight: bold;
        padding: 10px 25px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
    }

    .back-btn:hover {
        background-color: #b6f700;
    }
</style>

<div class="success-container">
    <div class="success-title">Barang sedang diajukan!!!</div>
    <div class="success-subtitle">Mohon ditunggu, jika lama segera menghubungi Admin.</div>
    <a href="{{ route('dashboard') }}" class="back-btn">Kembali ke beranda</a>
</div>
@endsection

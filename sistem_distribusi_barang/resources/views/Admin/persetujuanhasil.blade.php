@extends('layouts.app')

@section('title', 'Hasil Persetujuan')

@section('content')
<style>
    body {
        background-color: #f7fbff;
    }

    .result-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 70vh;
        animation: fadeIn 0.8s ease;
    }

    .result-card {
        background: white;
        padding: 40px 60px;
        border-radius: 20px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: transform 0.3s ease;
    }

    .result-card:hover {
        transform: translateY(-5px);
    }

    .result-icon {
        font-size: 70px;
        margin-bottom: 20px;
        animation: popIn 0.6s ease forwards;
    }

    .result-text {
        font-size: 1.6rem;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .btn-back {
        background-color: #2EC5EB;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background-color: #25b1d3;
        transform: translateY(-2px);
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes popIn {
        0% { transform: scale(0); opacity: 0; }
        80% { transform: scale(1.1); opacity: 1; }
        100% { transform: scale(1); }
    }
</style>

<div class="result-container">
    <div class="result-card">
        @if ($status === 'disetujui')
            <div class="result-icon text-success">✅</div>
            <div class="result-text text-success">Barang telah disetujui</div>
        @elseif ($status === 'ditolak')
            <div class="result-icon text-danger">❌</div>
            <div class="result-text text-danger">Barang telah ditolak</div>
        @endif

        <a href="{{ route('persetujuan.index') }}" class="btn btn-back">Kembali ke Daftar</a>
    </div>
</div>
@endsection

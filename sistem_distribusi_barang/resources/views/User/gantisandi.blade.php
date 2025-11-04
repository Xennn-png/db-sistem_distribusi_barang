@extends('layouts.app')

@section('title', 'Ganti Sandi')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header text-white text-center rounded-top-4" style="background-color: #2EC5EB;">
            <h3 class="mb-0 fw-bold">Ganti Sandi {{ Auth::user()->role == 'admin' ? 'Admin' : 'Pegawai' }}</h3>
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <div class="card-body p-4">

                {{-- Notifikasi sukses/gagal --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Input sandi baru --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sandi Baru</label>
                    <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" required placeholder="Masukkan sandi baru">
                    @error('new_password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Konfirmasi sandi baru --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Konfirmasi Sandi Baru</label>
                    <input type="password" name="new_password_confirmation" class="form-control" required placeholder="Ulangi sandi baru">
                </div>

            </div>

            <div class="card-footer text-end bg-light rounded-bottom-4">
                <button type="submit" class="btn btn-success px-4">
                    Simpan Sandi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

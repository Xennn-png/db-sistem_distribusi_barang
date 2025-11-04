@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header text-white text-center rounded-top-4" style="background-color: #2EC5EB;">
            <h3 class="mb-0 fw-bold">Profil {{ Auth::user()->role == 'admin' ? 'Admin' : 'Pegawai' }}</h3>
        </div>

        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <img src="{{ asset('user-profile.jpg') }}" 
                         alt="Avatar" 
                         class="rounded-circle shadow-sm border border-3 border-light"
                         style="width: 140px; height: 140px; object-fit: cover;">
                </div>

                <div class="col-md-8">
                    <div class="profile-info">
                        <div class="row-item">
                            <div class="label">NIP Pegawai</div>
                            <div class="colon">:</div>
                            <div class="value">{{ $pegawai->nip_pegawai ?? '-' }}</div>
                        </div>

                        <div class="row-item">
                            <div class="label">Nama</div>
                            <div class="colon">:</div>
                            <div class="value">{{ $pegawai->nama_pegawai ?? Auth::user()->name }}</div>
                        </div>

                        <div class="row-item">
                            <div class="label">Jabatan</div>
                            <div class="colon">:</div>
                            <div class="value">{{ $pegawai->jabatan ?? '-' }}</div>
                        </div>

                        <div class="row-item">
                            <div class="label">Tanggal Lahir</div>
                            <div class="colon">:</div>
                            <div class="value">
                                @if(!empty($pegawai->tanggal_lahir))
                                    {{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('d-m-Y') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="row-item">
                            <div class="label">Jenis Kelamin</div>
                            <div class="colon">:</div>
                            <div class="value">{{ $pegawai->jenis_kelamin ?? '-' }}</div>
                        </div>

                        <div class="row-item">
                            <div class="label">Email</div>
                            <div class="colon">:</div>
                            <div class="value">{{ $pegawai->email ?? Auth::user()->email }}</div>
                        </div>

                        <div class="row-item">
                            <div class="label">No. Telepon</div>
                            <div class="colon">:</div>
                            <div class="value">{{ $pegawai->no_telepon ?? '-' }}</div>
                        </div>

                        <div class="row-item">
                            <div class="label">Alamat</div>
                            <div class="colon">:</div>
                            <div class="value">{{ $pegawai->alamat ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer text-end bg-light rounded-bottom-4">
            <a href="{{ route('password.change') }}" class="btn btn-success px-4">
                <i class="fas fa-key me-2"></i> Ganti Sandi
            </a>
        </div>
    </div>
</div>

<style>
    .profile-info {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .row-item {
        display: flex;
        align-items: flex-start;
    }

    .label {
        width: 160px;  /* lebar kolom label */
        font-weight: 600;
    }

    .colon {
        width: 20px;   /* jarak tetap titik dua agar sejajar horizontal */
        text-align: center;
    }

    .value {
        flex: 1;       /* isi mengikuti panjang teks */
        word-wrap: break-word;
    }
</style>
@endsection

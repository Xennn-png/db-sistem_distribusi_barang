@extends('layouts.app')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header text-white rounded-top-4" style="background-color: #2EC5EB;">
            <h4 class="mb-0 fw-bold text-center">Detail Pengajuan Barang</h4>
        </div>

        <div class="card-body p-4">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%;">Tanggal Pengajuan</th>
                    <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Penyetuju</th>
                    <td>{{ $pengajuan->approver->nama_pegawai ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($pengajuan->status_persetujuan === 'pending')
                            <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                        @elseif ($pengajuan->status_persetujuan === 'disetujui')
                            <span class="badge bg-success px-3 py-2">Disetujui</span>
                        @else
                            <span class="badge bg-danger px-3 py-2">Ditolak</span>
                        @endif
                    </td>
                </tr>

                @if($pengajuan->status_persetujuan === 'ditolak')
                    <tr>
                        <th>Alasan Penolakan</th>
                        <td>{{ $pengajuan->alasan_penolakan ?? '-' }}</td>
                    </tr>
                @endif
            </table>

            <h5 class="mt-4 fw-bold">Daftar Barang yang Diajukan</h5>
            <table class="table table-bordered mt-3 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan->detail as $index => $d)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $d->barang->nama_barang ?? 'Barang tidak ditemukan' }}</td>
                            <td>{{ $d->jumlah_barang }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-muted py-3">Tidak ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-center mt-4">
                <a href="{{ route('pengajuan.status') }}" class="btn btn-secondary px-4">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.table {
    border: 2px solid black;
    background-color: black;
}
.table th, .table td {
    border: 1.5px solid black !important;
    background-color: none !important;
    vertical-align: middle;
    padding: 10px;
}
.table-hover tbody tr:hover {
    background-color: #000000ff !important;
    transition: all 0.2s ease-in-out;
}
</style>
@endsection

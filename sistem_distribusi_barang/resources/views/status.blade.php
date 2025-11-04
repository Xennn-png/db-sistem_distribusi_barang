@extends('layouts.app')

@section('title', 'Status Pengajuan Barang')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header text-white rounded-top-4" style="background-color: #2EC5EB;">
            <h4 class="mb-0 fw-bold text-center">Status Pengajuan Barang</h4>
        </div>
        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table text-center align-middle shadow-sm rounded-3 overflow-hidden table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Penyetuju</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuan as $index => $p)
                            @php
                                $rowClass = match($p->status_persetujuan) {
                                    'pending' => '',
                                    'disetujui' => '',
                                    'ditolak' => '',
                                    default => ''
                                };
                            @endphp

                            <tr class="{{ $rowClass }} table-hover">
                                <td>{{ $index + 1 }}</td>

                                {{-- 🔹 Nama Barang (multi) --}}
                                <td>
                                    @foreach ($p->detail as $d)
                                        <div>{{ $d->barang->nama_barang ?? 'Barang tidak ditemukan' }}</div>
                                    @endforeach
                                </td>

                                {{-- 🔹 Jumlah Barang (multi) --}}
                                <td>
                                    @foreach ($p->detail as $d)
                                        <div>{{ $d->jumlah_barang }}</div>
                                    @endforeach
                                </td>

                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->format('d-m-Y') }}</td>

                                <td>
                                    @if ($p->status_persetujuan === 'pending')
                                        <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                    @elseif ($p->status_persetujuan === 'disetujui')
                                        <span class="badge bg-success px-3 py-2">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2">Ditolak</span>
                                    @endif
                                </td>

                                <td>{{ $p->approver->nama_pegawai ?? '-' }}</td>

                                <td>
                                    <a href="{{ route('pengajuan.detail', $p->id_pengajuan) }}" 
                                       class="btn btn-info btn-sm text-white shadow-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Belum ada pengajuan barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.table {
    border-collapse: collapse !important;
    border: 2px solid black; /* 🔹 garis luar tabel hitam */
    background-color: black; /* 🔹 latar isi tabel putih */
}

.table th,
.table td {
    border: 1.5px solid black !important; /* 🔹 garis antar kolom/baris hitam */
    vertical-align: middle;
    padding: 10px;
    background-color: none; /* 🔹 pastikan isi cell tetap putih */
}

.table-hover tbody tr:hover {
    background-color: #f0f0f0 !important; /* 🔹 efek hover abu terang */
    transition: all 0.2s ease-in-out;
    transform: scale(1.005);
}
</style>
@endsection

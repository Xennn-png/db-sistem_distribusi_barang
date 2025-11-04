@extends('layouts.app')

@section('title', 'Detail Pengajuan Barang')

@section('content')
<style>
    /* Bagian header biru di atas card */
    .section-header {
        background-color: #2EC5EB;
        color: #fff;
        font-size: 1.7rem;
        font-weight: 700;
        text-align: center;
        padding: 15px 0;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        max-width: 1000px;
        margin: 50px auto 0 auto;
    }

    /* Card utama */
    .card-custom {
        border: none;
        border-radius: 20px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        overflow: hidden;
        max-width: 1000px;
        margin: 0 auto 60px auto;
    }

    .table th, .table td {
        vertical-align: middle;
    }

    /* Tombol hijau & merah */
    .btn-approve {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 8px 25px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-reject {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 8px 25px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-approve:hover, .btn-reject:hover {
        opacity: 0.9;
        transform: scale(1.03);
    }
</style>

<!-- Header biru di atas -->
<div class="section-header">
    Detail Pengajuan Barang
</div>

<!-- Card isi detail -->
<div class="card card-custom">
    <div class="card-body p-4">
        <table class="table table-borderless">
            <tr>
                <th style="width: 200px;">Nama Pegawai</th>
                <td>: {{ $pengajuan->pegawai->nama_pegawai ?? '-' }}</td>
            </tr>

            <tr>
                <th>Daftar Barang</th>
                <td>
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10%">No</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Persetujuan</th> <!-- Kolom baru -->
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengajuan->detail as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $detail->jumlah_barang }} Unit</td>
                                    <td>
                                        <input type="checkbox" name="persetujuan_barang[]" value="{{ $detail->id_detail_pengajuan }}" class="form-check-input">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>


            <tr>
                <th>Tanggal Pengajuan</th>
                <td>: {{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d-m-Y') }}</td>
            </tr>

            <tr>
                <th>Penanggung Jawab</th>
                <td>: {{ $pengajuan->approver->nama_pegawai ?? '-' }}</td>
            </tr>

        </table>

        <div class="text-center mt-4">
            <form action="{{ route('persetujuan.approve', $pengajuan->id_pengajuan) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn-approve">Terima</button>
            </form>

            <!-- Tombol Tolak (buka modal) -->
            <button type="button" class="btn-reject" data-bs-toggle="modal" data-bs-target="#rejectModal">
                Tolak
            </button>
        </div>
    </div>
</div>

<!-- Modal Penolakan -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('persetujuan.reject', $pengajuan->id_pengajuan) }}" method="POST">
        @csrf
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="rejectModalLabel">Alasan Penolakan</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <textarea name="alasan_penolakan" class="form-control" rows="3" placeholder="Tuliskan alasan penolakan..." required></textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

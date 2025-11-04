@extends('layouts.app')

@section('title', 'Daftar Persetujuan Barang')

@section('content')
<div class="container mt-5">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header text-white text-center rounded-top-4" style="background-color: #2EC5EB;">
            <h3 class="fw-bold mb-0">Daftar Pengajuan Barang</h3>
        </div>

        <div class="card-body">
            @if ($pengajuan->isEmpty())
                <div class="alert alert-info text-center">
                    Tidak ada pengajuan yang menunggu persetujuan.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Nama Pegawai</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pengajuan</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuan as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->pegawai->nama_pegawai ?? '-' }}</td>

                                    {{-- tampilkan semua nama barang per pengajuan --}}
                                    <td>
                                        @if($item->detail->isNotEmpty())
                                            @foreach($item->detail as $detail)
                                                <div>{{ $detail->barang->nama_barang ?? '-' }}</div>
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- tampilkan semua jumlah barang per pengajuan --}}
                                    <td>
                                        @if($item->detail->isNotEmpty())
                                            @foreach($item->detail as $detail)
                                                <div>{{ $detail->jumlah_barang }}</div>
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>{{ $item->tanggal_pengajuan->format('d-m-Y') }}</td>

                                    {{-- Tombol aksi disusun center --}}
                                    <td class="text-center">
                                        <a href="{{ route('persetujuan.show', $item->id_pengajuan) }}" 
                                           class="btn btn-info btn-sm rounded-pill px-3 me-1">
                                            Detail
                                        </a>
                                        <form action="{{ route('persetujuan.approve', $item->id_pengajuan) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

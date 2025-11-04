@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
<div class="container mt-4">
    <h2>Daftar Barang</h2>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">&laquo; Kembali</a>
    <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">+ Tambah Barang</a>
     <!-- Form Search & Filter -->
    <form method="GET" action="{{ route('barang.index') }}" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Cari nama barang..." value="{{ request('search') }}">
        
        <select name="jumlah" class="form-select me-2" style="max-width:150px;">
            <option value="">Jumlah</option>
            <option value="5" {{ request('jumlah') == 5 ? 'selected' : '' }}>5</option>
            <option value="10" {{ request('jumlah') == 10 ? 'selected' : '' }}>10</option>
            <option value="100" {{ request('jumlah') == 100 ? 'selected' : '' }}>100</option>
        </select>

        <button type="submit" class="btn btn-success">Filter</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Nama Barang</th>
                <th class="text-center">Merek</th> 
                <th class="text-center">Jumlah</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barang as $b)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td> <!-- nomor urut otomatis -->
                <td>{{ $b->nama_barang }}</td>
                <td>{{ $b->merek_barang}}</td> 
                <td class="text-center">{{ $b->jumlah_barang }}</td>
                
                <td class="text-center">
                    <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('barang.edit', $b->id_barang) }}" class="btn btn-warning btn-sm">Edit</a>
                    
                    <form action="{{ route('barang.destroy', $b->id_barang) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

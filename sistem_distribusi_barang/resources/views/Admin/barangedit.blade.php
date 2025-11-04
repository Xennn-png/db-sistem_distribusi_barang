@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="container mt-4">
    <h2>Edit Barang: {{ $barang->nama_barang }}</h2>

    <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">  
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" id="nama_barang" class="form-control" 
                   value="{{ $barang->nama_barang }}" required>
        </div>
        <div class="mb-3">
            <label for="merek_barang" class="form-label">Merek Barang</label>
            <input type="text" name="merek_barang" id="merek_barang" class="form-control" 
                   value="{{ $barang->merek_barang }}" required>
        </div>
        <div class="mb-3">
            <label for="jumlah_barang" class="form-label">Jumlah Barang</label>
            <input type="number" name="jumlah_barang" id="jumlah_barang" class="form-control" 
                   value="{{ $barang->jumlah_barang }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

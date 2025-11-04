@extends('layouts.app')

@section('title', 'Form Pengajuan Barang')

@section('content')
<style>
    body {
        background-color: #ffffff;
    }

    .form-container {
        background-color: #ffffff;
        border: 1px solid #e0e0e0;
        padding: 40px 60px;
        border-radius: 10px;
        max-width: 950px;
        margin: 60px auto;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    h5 {
        text-align: center;
        font-weight: 600;
        margin-bottom: 30px;
        color: #222;
    }

    .form-label {
        font-weight: 500;
        text-align: left;
        padding-left: 10px;
        color: #333;
    }

    .form-control,
    .select2-selection--single {
        border-radius: 6px !important;
        border: 1px solid #ccc !important;
        height: 38px !important;
        display: flex;
        align-items: center;
    }

    /* ✅ Perataan teks di tengah vertikal (select2) */
    .select2-selection__rendered {
        line-height: 38px !important;
        padding-left: 10px !important;
    }

    .select2-selection__arrow {
        height: 36px !important;
        top: 1px !important;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    .table th,
    .table td {
        border: 1px solid #dee2e6;
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .add-row-btn {
        background-color: #2EC5EB;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 7px 15px;
        cursor: pointer;
        font-weight: 500;
        transition: 0.3s;
    }

    .add-row-btn:hover {
        background-color: #22b6d9;
    }

    .remove-row-btn {
        background-color: #ff5252;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        cursor: pointer;
        font-weight: 500;
        transition: 0.3s;
    }

    .remove-row-btn:hover {
        background-color: #e64040;
    }

    .submit-btn {
        background-color: #C3FF00;
        color: black;
        font-weight: bold;
        padding: 10px 35px;
        border: none;
        border-radius: 6px;
        transition: 0.3s;
    }

    .submit-btn:hover {
        background-color: #b6f700;
    }

    .text-center {
        margin-top: 25px;
    }
</style>

<div class="form-container">
    <h5>Form Pengajuan Barang</h5>

    <form action="{{ route('pengajuan.store') }}" method="POST">
        @csrf

        {{-- ======================== BAGIAN BARANG ======================== --}}
        <div class="mb-4">
            <label class="form-label">Barang yang diajukan :</label>
            <table class="table" id="barangTable">
                <thead>
                    <tr>
                        <th style="width: 55%">Nama Barang</th>
                        <th style="width: 30%">Jumlah</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="id_barang[]" class="form-control select-barang" required>
                                <option value="">Pilih Barang</option>
                                @foreach($barang as $item)
                                    <option value="{{ $item->id_barang }}">{{ $item->nama_barang }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="jumlah_barang[]" class="form-control" min="1" required>
                        </td>
                        <td>
                            <button type="button" class="remove-row-btn">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <button type="button" class="add-row-btn" id="addRow">+ Tambah Barang</button>
        </div>

        {{-- ======================== BAGIAN LAINNYA ======================== --}}
        <div class="row mb-3">
            <label class="col-sm-4 form-label">Tanggal pengajuan :</label>
            <div class="col-sm-8">
                <input type="date" name="tanggal_pengajuan" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-4 form-label">Penyetuju :</label>
            <div class="col-sm-8">
                <select id="penyetuju" name="penyetuju" class="form-control" required>
                    <option value="">Pilih Penyetuju</option>
                    @foreach($pegawai as $p)
                        @if ($p->role == 'admin') 
                            <option value="{{ $p->nip_pegawai }}">{{ $p->nama_pegawai }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="submit-btn">Ajukan</button>
        </div>
    </form>
</div>
@endsection

{{-- ======================== SCRIPT SELECT2 & DYNAMIC ROW ======================== --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    // --- Inisialisasi Select2 ---
    function initSelect2() {
        $('.select-barang').select2({
            placeholder: 'Cari barang...',
            allowClear: true,
            width: '100%'
        });

        $('#penyetuju').select2({
            placeholder: 'Cari penyetuju...',
            allowClear: true,
            width: '100%'
        });
    }

    initSelect2();

    // --- Tambah baris baru ---
    $('#addRow').click(function() {
        const newRow = `
            <tr>
                <td>
                    <select name="id_barang[]" class="form-control select-barang" required>
                        <option value="">Pilih Barang</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->id_barang }}">{{ $item->nama_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="jumlah_barang[]" class="form-control" min="1" required>
                </td>
                <td>
                    <button type="button" class="remove-row-btn">Hapus</button>
                </td>
            </tr>`;
        $('#barangTable tbody').append(newRow);
        initSelect2(); // aktifkan select2 untuk elemen baru
    });

    // --- Hapus baris ---
    $(document).on('click', '.remove-row-btn', function() {
        $(this).closest('tr').remove();
    });
});
</script>

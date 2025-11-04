<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Tampilkan semua data
    public function index(Request $request)
    {
        $query = Barang::query();

        // Search by nama_barang
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        // Filter jumlah barang (opsional)
        if ($request->has('jumlah') && $request->jumlah != '') {
            $query->where('jumlah_barang', $request->jumlah);
        }

        $barang = $query->get();

        return view('Admin/barangindex', compact('barang'));
    }

    // ✅ Form tambah barang
    public function create()
    {
        return view('Admin/barangcreate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'merek_barang' => 'required',
            'jumlah_barang' => 'required|integer',
            
        ]);

        Barang::create($request->all());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    // Form edit barang
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('Admin/barangedit', compact('barang'));
    }

    // Update barang (tambah / kurang)
    public function update(Request $request, $id)
    {
       $request->validate([
            'nama_barang' => 'required',    
            'merek_barang' => 'required',
            'jumlah_barang' => 'required|integer',
            'status' => 'required|in:Tersedia,Tidak Tersedia',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    // Hapus barang
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}

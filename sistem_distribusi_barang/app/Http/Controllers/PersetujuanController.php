<?php

namespace App\Http\Controllers;

use App\Models\PengajuanBarang;
use App\Models\Barang;
use Illuminate\Http\Request;

class PersetujuanController extends Controller
{
    // 🧾 Tampilkan semua pengajuan yang masih pending
    public function index()
    {
        $pengajuan = PengajuanBarang::with(['pegawai', 'barang'])
            ->where('status_persetujuan', 'pending')
            ->get();

        return view('Admin.persetujuanindex', compact('pengajuan'));
    }

    // 🔍 Tampilkan detail satu pengajuan untuk disetujui/ditolak
    public function show($id)
    {
        $pengajuan = PengajuanBarang::with(['pegawai', 'detail.barang'])->findOrFail($id);
        return view('Admin.persetujuan', compact('pengajuan'));
    }

    // ✅ Setujui pengajuan
    public function approve($id)
    {
        $pengajuan = PengajuanBarang::findOrFail($id);
        $pengajuan->status_persetujuan = 'disetujui';
        $pengajuan->save();

        return redirect()->route('persetujuan.hasil', ['status' => 'disetujui']);
    }

    // ❌ Tolak pengajuan
    public function reject(Request $request, $id)
    {
        $pengajuan = Barang::findOrFail($id);
        $pengajuan->status = 'Tidak Tersedia';
        $pengajuan->save();

        $pengajuan = PengajuanBarang::findOrFail($id);
        $pengajuan->status_persetujuan = 'ditolak';
        $pengajuan->alasan_penolakan = $request->alasan_penolakan;
        $pengajuan->save();

        return redirect()->route('persetujuan.hasil', ['status' => 'ditolak']);
    }

     // 📄 Halaman hasil persetujuan (disetujui / ditolak)
    public function hasil($status)
    {
        return view('Admin.persetujuanhasil', compact('status'));
    }
}

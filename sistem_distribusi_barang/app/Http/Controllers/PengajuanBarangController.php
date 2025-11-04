<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Pegawai;
use App\Models\PengajuanBarang;
use App\Models\DetailPengajuanBarang;
use Illuminate\Support\Facades\DB;

class PengajuanBarangController extends Controller
{
    /**
     * Halaman daftar status pengajuan (untuk user)
     */
    public function status()
    {
        $pengajuan = PengajuanBarang::with(['detail.barang', 'approver'])
            ->where('nip_pegawai', auth('pegawai')->user()->nip_pegawai)
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('status', compact('pengajuan'));
    }

    /**
     * Halaman detail pengajuan (untuk user)
     */
    public function detail($id)
    {
        $pengajuan = PengajuanBarang::with(['detail.barang', 'pegawai', 'approver'])
            ->findOrFail($id);

        return view('User.pengajuandetail', compact('pengajuan'));
    }

    /**
     * Form pengajuan barang (untuk user)
     */
    public function create()
    {
        return view('User.pengajuan', [
            'barang' => Barang::all(),
            'pegawai' => Pegawai::all(),
        ]);
    }

    /**
     * Simpan pengajuan barang baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|array|min:1',
            'id_barang.*' => 'required|exists:barang,id_barang',
            'jumlah_barang' => 'required|array|min:1',
            'jumlah_barang.*' => 'required|integer|min:1',
            'penyetuju' => 'required|exists:pegawai,nip_pegawai',
            'tanggal_pengajuan' => 'required|date',
        ]);

        DB::beginTransaction();

        try {
            $pengajuan = PengajuanBarang::create([
                'nip_pegawai'        => auth('pegawai')->user()->nip_pegawai,
                'penyetuju'          => $request->penyetuju,
                'tanggal_pengajuan'  => $request->tanggal_pengajuan,
                'alasan'             => $request->alasan ?? '',
                'status_persetujuan' => 'pending',
                'alasan_penolakan'   => null,
            ]);

            foreach ($request->id_barang as $index => $id_barang) {
                DetailPengajuanBarang::create([
                    'id_pengajuan'  => $pengajuan->id_pengajuan,
                    'id_barang'     => $id_barang,
                    'jumlah_barang' => $request->jumlah_barang[$index],
                ]);
            }

            DB::commit();

            return redirect()->route('pengajuan.sukses')->with('success', 'Pengajuan berhasil diajukan dan menunggu persetujuan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Halaman sukses pengajuan
     */
    public function sukses()
    {
        return view('User.pengajuansukses');
    }

    /**
     * Halaman daftar persetujuan (untuk admin)
     */
    public function persetujuanList()
    {
        $pengajuan = PengajuanBarang::with(['pegawai', 'detail.barang'])
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('Admin.persetujuanindex', compact('pengajuan'));
    }

    /**
     * Halaman detail persetujuan (untuk admin)
     */
    public function persetujuanDetail($id)
    {
        $pengajuan = PengajuanBarang::with(['pegawai', 'detail.barang'])->findOrFail($id);
        return view('Admin.persetujuan', compact('pengajuan'));
    }

    /**
     * Proses setujui pengajuan
     */
    public function approve($id)
    {
        $pengajuan = PengajuanBarang::findOrFail($id);
        $pengajuan->update([
            'status_persetujuan' => 'disetujui',
            'alasan_penolakan' => null,
        ]);

        return redirect()->route('persetujuan.list')->with('success', 'Pengajuan barang telah disetujui.');
    }

    /**
     * Proses tolak pengajuan
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string',
        ]);

        $pengajuan = PengajuanBarang::findOrFail($id);
        $pengajuan->update([
            'status_persetujuan' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()->route('persetujuan.list')->with('success', 'Pengajuan barang telah ditolak.');
    }
}

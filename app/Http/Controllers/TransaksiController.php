<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Rekening;
use App\Models\TargetImpian;

class TransaksiController extends Controller
{
    // Tampilan Halaman Semua Riwayat Transaksi
    public function index()
    {
        $transaksi = Transaksi::with('kategori')->orderBy('tanggal_transaksi', 'desc')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    // Aksi Simpan Transaksi dari Modal Pop-up
    public function simpan(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required',
            'nominal' => 'required|numeric|min:1',
        ]);

        $isPemasukan = in_array($request->id_kategori, [1, 2]);
        $rekening = Rekening::where('id_user', 1)->first();

        if (!$rekening) {
            return redirect('/')->with('error', 'Data rekening utama tidak ditemukan!');
        }

        if ($isPemasukan) {
            $rekening->saldo += $request->nominal;
        } else {
            $rekening->saldo -= $request->nominal;
        }
        $rekening->save();

        if ($request->id_target) {
            $target = TargetImpian::find($request->id_target);
            if ($target) {
                $target->nominal_terkumpul += $request->nominal;
                if ($target->nominal_terkumpul >= $target->nominal_target) {
                    $target->status = 'tercapai';
                }
                $target->save();
            }
        }

        Transaksi::create([
            'id_rekening' => $rekening->id_rekening,
            'id_kategori' => $request->id_kategori,
            'id_target' => $request->id_target ?: null,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'tanggal_transaksi' => now()
        ]);

        return redirect()->back()->with('success', 'Transaksi baru berhasil dicatat!');
    }
}
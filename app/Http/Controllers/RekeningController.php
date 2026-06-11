<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rekening;
use App\Models\TargetImpian;
use App\Models\Transaksi;

class RekeningController extends Controller
{
    public function dashboard()
    {
        // 1. Ambil data rekening user utama (ID 1)
        $rekening = Rekening::where('id_user', 1)->first() ?? (object)['id_rekening' => 0, 'saldo' => 0];

        // 2. Hitung total alokasi yang sudah terkumpul di target impian
        $totalAlokasi = TargetImpian::where('id_user', 1)->sum('nominal_terkumpul');

        // 3. Hitung jumlah target aktif
        $targetAktif = TargetImpian::where('id_user', 1)->where('status', 'belum_tercapai')->count();

        // 4. Ambil 5 riwayat transaksi terakhir beserta kategorinya
        $transaksi = Transaksi::with('kategori')
            ->where('id_rekening', $rekening->id_rekening)
            ->orderBy('tanggal_transaksi', 'desc')
            ->take(5)
            ->get();

        // 5. Ambil semua list target impian untuk progress bar & modal dropdown
        $listTarget = TargetImpian::where('id_user', 1)->get();

        return view('dashboard', compact('rekening', 'totalAlokasi', 'targetAktif', 'transaksi', 'listTarget'));
    }
}
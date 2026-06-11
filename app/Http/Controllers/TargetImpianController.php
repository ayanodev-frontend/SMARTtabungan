<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TargetImpian;

class TargetImpianController extends Controller
{
    // READ: Tampil Halaman Target Impian
    public function index()
    {
        $listTarget = TargetImpian::where('id_user', 1)->get();
        return view('target_impian.index', compact('listTarget'));
    }

    // CREATE: Aksi Tambah Target Baru
    public function simpan(Request $request)
    {
        $request->validate([
            'nama_target' => 'required|string|max:255',
            'nominal_target' => 'required|numeric|min:1',
            'deadline' => 'required|date',
        ]);

        TargetImpian::create([
            'id_user' => 1,
            'nama_target' => $request->nama_target,
            'nominal_target' => $request->nominal_target,
            'nominal_terkumpul' => 0,
            'deadline' => $request->deadline,
            'status' => 'belum_tercapai'
        ]);

        return redirect()->back()->with('success', 'Target impian baru berhasil ditambahkan!');
    }

    // UPDATE: Aksi Edit Data Target
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_target' => 'required|string|max:255',
            'nominal_target' => 'required|numeric|min:1',
            'nominal_terkumpul' => 'required|numeric|min:0',
            'deadline' => 'required|date',
        ]);

        $target = TargetImpian::findOrFail($id);
        
        // Otomatis ubah status jika celengan sudah memenuhi target
        $status = $request->nominal_terkumpul >= $request->nominal_target ? 'tercapai' : 'belum_tercapai';

        $target->update([
            'nama_target' => $request->nama_target,
            'nominal_target' => $request->nominal_target,
            'nominal_terkumpul' => $request->nominal_terkumpul,
            'deadline' => $request->deadline,
            'status' => $status
        ]);

        return redirect()->back()->with('success', 'Target impian berhasil diperbarui!');
    }

    // DELETE: Aksi Hapus Target
    public function hapus($id)
    {
        $target = TargetImpian::findOrFail($id);
        $target->delete();

        return redirect()->back()->with('success', 'Target impian berhasil dihapus!');
    }
}
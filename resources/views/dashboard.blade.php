@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h4 class="text-slate-400 mb-1">Selamat datang kembali,</h4>
            <h2 class="text-4xl font-black text-white">Monitoring <span class="text-amber-400">Finansial.</span></h2>
        </div>
        <button class="btn bg-emerald-500 hover:bg-emerald-600 text-slate-900 fw-bold px-4 py-2 rounded-xl shadow-lg shadow-emerald-500/20" data-bs-toggle="modal" data-bs-target="#modalTransaksi">
            <i class="bi bi-plus-lg me-2"></i> Transaksi Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show bg-emerald-500/10 border-emerald-500/20 text-emerald-400 rounded-2xl mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show bg-rose-500/10 border-rose-500/20 text-rose-400 rounded-2xl mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="p-4 rounded-3xl bg-gradient-to-br from-emerald-500 to-teal-700 shadow-xl relative overflow-hidden">
                <div class="absolute -right-4 -bottom-4 opacity-10"><i class="bi bi-cash-stack display-1"></i></div>
                <p class="text-emerald-100 fw-bold small text-uppercase mb-2">Total Saldo Rekening</p>
                <h2 class="text-white fw-black m-0 display-6">Rp {{ number_format($rekening->saldo ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="p-4 rounded-3xl bg-gradient-to-br from-indigo-600 to-blue-800 shadow-xl relative overflow-hidden">
                <div class="absolute -right-4 -bottom-4 opacity-10"><i class="bi bi-wallet2 display-1"></i></div>
                <p class="text-indigo-100 fw-bold small text-uppercase mb-2">Alokasi Target Impian</p>
                <h2 class="text-white fw-black m-0 display-6">Rp {{ number_format($totalAlokasi ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="p-4 rounded-3xl bg-gradient-to-br from-amber-500 to-orange-600 shadow-xl relative overflow-hidden text-slate-900">
                <div class="absolute -right-4 -bottom-4 opacity-10"><i class="bi bi-trophy display-1"></i></div>
                <p class="fw-bold small text-uppercase mb-2">Target Aktif</p>
                <h2 class="fw-black m-0 display-6">{{ $targetAktif ?? 0 }} Item</h2>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="m-0 fw-bold text-white"><i class="bi bi-clock-history me-2 text-amber-400"></i> Riwayat Transaksi</h5>
                    <a href="{{ url('/transaksi') }}" class="text-amber-400 small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="table-responsive text-white">
                    <table class="table table-borderless align-middle m-0">
                        <thead>
                            <tr class="text-slate-500 small text-uppercase tracking-wider">
                                <th>Keterangan</th>
                                <th>Kategori</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-300">
                            @forelse($transaksi as $t)
                            <tr class="border-bottom border-white/5">
                                <td class="py-3">
                                    {{ $t->keterangan }} <br> 
                                    <span class="text-slate-500 small">{{ date('d M Y', strtotime($t->tanggal_transaksi)) }}</span>
                                </td>
                                <td>
                                    @if(in_array($t->id_kategori, [1, 2]))
                                        <span class="badge bg-emerald/10 text-emerald-400 border border-emerald-400/20 px-3 py-2 rounded-lg">{{ $t->kategori->nama_kategori ?? 'Masuk' }}</span>
                                    @else
                                        <span class="badge bg-danger/10 text-danger border border-danger/20 px-3 py-2 rounded-lg">{{ $t->kategori->nama_kategori ?? 'Keluar' }}</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold {{ in_array($t->id_kategori, [1, 2]) ? 'text-emerald-400' : 'text-danger' }}">
                                    {{ in_array($t->id_kategori, [1, 2]) ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-slate-500">Belum ada riwayat transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4">
                <h5 class="mb-4 fw-bold text-white"><i class="bi bi-pie-chart-fill me-2 text-amber-400"></i> Monitor Target Impian</h5>
                <div class="space-y-4">
                    @forelse($listTarget as $lt)
                        @php 
                            $persen = $lt->nominal_target > 0 ? min(round(($lt->nominal_terkumpul / $lt->nominal_target) * 100), 100) : 0;
                        @endphp
                        <div>
                            <div class="d-flex justify-content-between small text-slate-300 mb-1">
                                <span>{{ $lt->nama_target }}</span>
                                <span class="fw-bold text-amber-400">{{ $persen }}%</span>
                            </div>
                            <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-amber-400 to-orange-500 h-full" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-500 text-sm text-center py-3">Tidak ada target impian aktif.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTransaksi" tabindex="-1" aria-labelledby="modalTransaksiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-slate-900 border border-white/15 rounded-3xl p-2 text-white shadow-2xl">
            <div class="modal-header border-bottom border-white/5 px-4 py-3">
                <h5 class="modal-title fw-bold text-amber-400 flex items-center" id="modalTransaksiLabel">
                    <i class="bi bi-cash-coin me-2 fs-5"></i> Catat Transaksi Baru
                </h5>
                <button type="button" class="btn-close btn-close-white small" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('transaksi.simpan') }}" method="POST">
                @csrf
                <div class="modal-body px-4 py-4 space-y-4">
                    
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Keterangan Transaksi</label>
                        <input type="text" name="keterangan" class="w-full bg-slate-800 border border-white/10 focus:border-amber-500 rounded-xl px-3 py-2.5 text-sm text-white outline-none" placeholder="Contoh: Tabungan mingguan laptop" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pilih Jenis Kategori</label>
                        <select name="id_kategori" class="w-full bg-slate-800 border border-white/10 focus:border-amber-500 rounded-xl px-3 py-2.5 text-sm text-white outline-none" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="1">Transfer Masuk (Uang Saku / Gaji)</option>
                            <option value="2">Pendapatan Lain-Lain</option>
                            <option value="3">Pengeluaran (Kebutuhan Harian)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Hubungkan ke Target Impian (Opsional)</label>
                        <select name="id_target" class="w-full bg-slate-800 border border-white/10 focus:border-amber-500 rounded-xl px-3 py-2.5 text-sm text-white outline-none">
                            <option value="">-- Tidak Dikaitkan ke Target (Hanya Catatan Harian) --</option>
                            @if(isset($listTarget) && $listTarget->count() > 0)
                                @foreach($listTarget as $lt)
                                    <option value="{{ $lt->id_target ?? $lt->id }}">{{ $lt->nama_target }}</option>
                                @endforeach
                            @endif
                        </select>
                        <small class="text-slate-500 text-xs mt-1 block">Pilih target jika ingin nominal transaksinya otomatis menambahkan alokasi impian.</small>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nominal (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-sm text-slate-500 fw-bold">Rp</span>
                            <input type="number" name="nominal" class="w-full bg-slate-800 border border-white/10 focus:border-amber-500 rounded-xl pl-9 pr-3 py-2.5 text-sm text-white outline-none fw-bold" placeholder="0" min="1" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top border-white/5 px-4 py-3">
                    <button type="button" class="btn btn-sm text-slate-400 hover:text-white fw-bold px-3 py-2" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-slate-900 fw-bold px-4 py-2 rounded-xl shadow-lg shadow-emerald-500/10">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
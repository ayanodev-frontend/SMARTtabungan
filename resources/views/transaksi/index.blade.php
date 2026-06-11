@extends('layouts')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 fw-bold"><i class="bi bi-arrow-left-right text-success me-2"></i> Jurnal Besar Riwayat Transaksi</h1>
</div>

<div class="card border-0 shadow-sm p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tanggal Transaksi</th>
                    <th>Keterangan / Berita</th>
                    <th>Kategori Log</th>
                    <th class="text-end">Nominal (Rupiah)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                    <tr>
                        <td><i class="bi bi-calendar3 me-2 text-secondary"></i>{{ date('d M Y - H:i', strtotime($t->tanggal_transaksi)) }}</td>
                        <td class="fw-semibold">{{ $t->keterangan ?: '-' }}</td>
                        <td>
                            <span class="badge bg-{{ optional($t->kategori)->jenis == 'pemasukan' ? 'success' : 'danger' }} px-2 py-2">
                                {{ optional($t->kategori)->nama_kategori ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="text-end text-{{ optional($t->kategori)->jenis == 'pemasukan' ? 'success' : 'danger' }} fw-bold fs-5">
                            {{ optional($t->kategori)->jenis == 'pemasukan' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada rekaman log transaksi masuk/keluar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
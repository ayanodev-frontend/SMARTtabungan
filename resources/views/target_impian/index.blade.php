@extends('layouts')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 fw-bold"><i class="bi bi-trophy text-warning me-2"></i> Ruang Kendali Target Impian</h1>
    <button class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTarget">
        <i class="bi bi-plus-circle me-2"></i>Tambah Target Baru
    </button>
</div>

<div class="row">
    @forelse($listTarget as $target)
        @php
            $persen = $target->nominal_target > 0 ? round(($target->nominal_terkumpul / $target->nominal_target) * 100) : 0;
            
            // Logika Cek Batas Waktu (Deadline) Otomatis
            $isOverdue = \Carbon\Carbon::parse($target->deadline)->isPast() && $target->status != 'tercapai';

            if ($target->status == 'tercapai') {
                $warnaBar = 'bg-success';
                $statusTeks = 'Tercapai';
                $badgeWarna = 'bg-success';
            } elseif ($isOverdue) {
                $warnaBar = 'bg-danger'; // Otomatis Merah jika Overdue
                $statusTeks = 'Overdue (Lewat Batas)';
                $badgeWarna = 'bg-danger';
            } else {
                $warnaBar = $persen > 50 ? 'bg-primary' : 'bg-warning';
                $statusTeks = 'Belum Tercapai';
                $badgeWarna = 'bg-secondary';
            }
        @endphp
        
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 p-4 position-relative {{ $isOverdue ? 'border-start border-danger border-4' : '' }}">
                
                <div class="position-absolute" style="top: 15px; right: 15px;">
                    <button class="btn btn-link text-warning p-0 me-2 border-0" data-bs-toggle="modal" data-bs-target="#modalEditTarget{{ $target->id_target }}">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </button>
                    <form action="{{ url('/target-impian/hapus/'.$target->id_target) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus target ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-link text-danger p-0 m-0 border-0"><i class="bi bi-trash3-fill fs-5"></i></button>
                    </form>
                </div>

                <div class="d-flex justify-content-between align-items-start mb-3 me-5">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark">{{ $target->nama_target }}</h4>
                        <span class="badge {{ $badgeWarna }} text-uppercase">
                            {{ $statusTeks }}
                        </span>
                        @if($target->deadline)
                            <small class="text-muted d-block mt-1"><i class="bi bi-calendar-event me-1"></i>Target: {{ date('d M Y', strtotime($target->deadline)) }}</small>
                        @endif
                    </div>
                    <div class="text-end">
                        <span class="fs-3 fw-bold text-primary">{{ $persen }}%</span>
                    </div>
                </div>

                <div class="progress mb-3" style="height: 15px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated {{ $warnaBar }}" role="progressbar" style="width: {{ $persen }}%"></div>
                </div>

                <div class="row text-center bg-light rounded py-2 g-0">
                    <div class="col-6 border-end">
                        <small class="text-muted d-block">Terkumpul</small>
                        <span class="fw-bold text-success">Rp {{ number_format($target->nominal_terkumpul, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Batas Target</small>
                        <span class="fw-bold text-secondary">Rp {{ number_format($target->nominal_target, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditTarget{{ $target->id_target }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Ubah Misi Target Impian</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ url('/target-impian/update/'.$target->id_target) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Target</label>
                                <input type="text" class="form-control" name="nama_target" value="{{ $target->nama_target }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nominal Target (Rp)</label>
                                <input type="number" class="form-control" name="nominal_target" value="{{ $target->nominal_target }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nominal Terkumpul (Rp)</label>
                                <input type="number" class="form-control" name="nominal_terkumpul" value="{{ $target->nominal_terkumpul }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Batas Waktu (Deadline)</label>
                                <input type="date" class="form-control" name="deadline" value="{{ $target->deadline }}" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning fw-bold text-dark">Perbarui Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm p-5 text-center text-muted">
                <i class="bi bi-egg-fried fs-1 mb-2"></i>
                <p class="mb-0">Belum ada misi target celengan impian.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="modal fade" id="modalTambahTarget" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Misi Target Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('/target-impian/simpan') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Target Impian</label>
                        <input type="text" class="form-control" name="nama_target" placeholder="Contoh: Beli Sepeda Motor" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nominal Target (Rp)</label>
                        <input type="number" class="form-control" name="nominal_target" placeholder="Contoh: 15000000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Batas Waktu (Deadline)</label>
                        <input type="date" class="form-control" name="deadline" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan Target</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
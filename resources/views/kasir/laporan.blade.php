@extends('layouts.app')

@section('title', 'Laporan Penjualan - KIIMart POS')

@section('content')
<div class="container px-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Laporan Penjualan Harian</h4>
            <small class="text-muted">Rekapitulasi seluruh transaksi kasir pada sesi aktif</small>
        </div>
        <div class="d-flex gap-2">
            @if(count($riwayat) > 0)
            <form action="{{ route('laporan.reset') }}" method="POST" onsubmit="return confirm('Kosongkan semua riwayat transaksi?')">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash3 me-1"></i> Reset Laporan
                </button>
            </form>
            @endif
            <a href="{{ route('kasir.index') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Buka Terminal Kasir
            </a>
        </div>
    </div>
    <!-- Kartu Statistik KPI -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary p-3 rounded-3 fs-4">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Pendapatan</small>
                        <h5 class="fw-bold mb-0 font-mono">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success p-3 rounded-3 fs-4">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Jumlah Transaksi</small>
                        <h5 class="fw-bold mb-0 font-mono">{{ count($riwayat) }} Transaksi</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-3 fs-4">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Barang Terjual</small>
                        <h5 class="fw-bold mb-0 font-mono">{{ $totalItemTerjual }} Item</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Riwayat Transaksi</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>No. Faktur</th>
                        <th>Waktu</th>
                        <th>Pelanggan</th>
                        <th>Member</th>
                        <th>Rincian Barang</th>
                        <th class="text-end pe-4">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $index => $trx)
                    <tr>
                        <td class="ps-4">{{ $index + 1 }}</td>
                        <td class="font-mono fw-semibold text-primary">{{ $trx['no_struk'] ?? '-' }}</td>
                        <td class="small text-muted">{{ $trx['waktu'] }}</td>
                        <td class="fw-semibold">{{ $trx['pembeli'] }}</td>
                        <td>
                            @if($trx['member'] === 'GOLD')
                                <span class="badge bg-warning text-dark">GOLD</span>
                            @elseif($trx['member'] === 'SILVER')
                                <span class="badge bg-secondary">SILVER</span>
                            @else
                                <span class="badge bg-light text-dark border">REGULER</span>
                            @endif
                        </td>
                        <td class="small">
                            @foreach($trx['items'] as $item)
                                <div>{{ $item['nama'] }} <span class="text-muted">({{ $item['qty'] }}x)</span></div>
                            @endforeach
                        </td>
                        <td class="text-end pe-4 fw-bold font-mono">Rp {{ number_format($trx['total_akhir'], 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data transaksi tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
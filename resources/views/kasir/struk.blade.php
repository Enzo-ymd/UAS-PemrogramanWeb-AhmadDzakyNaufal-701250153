@extends('layouts.app')

@section('title', 'Struk Pembayaran - ' . $transaksi['no_struk'])

@section('content')
<div class="container py-2" style="max-width: 440px;">
    <div class="receipt-paper p-4">
        <!-- Header Toko -->
        <div class="text-center mb-3">
            <h5 class="fw-bold mb-0">KIIMART MINIMARKET</h5>
            <small class="text-muted d-block">Jl. Lintas Jambi - Muaro Bulian KM. 16</small>
        </div>

        <div class="dashed-line"></div>

       <!-- Metadata Struk -->
        <div class="small font-mono">
            <div class="d-flex justify-content-between">
                <span>No. Faktur</span>
                <span class="fw-semibold">{{ $transaksi['no_struk'] }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Waktu</span>
                <span>{{ $transaksi['waktu'] }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Kasir</span>
                <span>{{ $transaksi['kasir'] ?? 'Kasir 01' }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Pelanggan</span>
                <span>{{ $transaksi['pembeli'] }} ({{ $transaksi['member'] }})</span>
            </div>
        </div>

        <!-- Daftar Barang -->
        <div class="small">
            @foreach($transaksi['items'] as $item)
            <div class="mb-2">
                <div class="fw-semibold">{{ $item['nama'] }}</div>
                <div class="d-flex justify-content-between text-muted font-mono">
                    <span>{{ $item['qty'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                    <span class="text-dark fw-semibold">Rp {{ number_format($item['total'], 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="dashed-line"></div>

        <!-- Ringkasan Pembayaran -->
        <div class="small font-mono">
            <div class="d-flex justify-content-between mb-1">
                <span>Subtotal ({{ $transaksi['total_qty'] }} item)</span>
                <span>Rp {{ number_format($transaksi['subtotal'], 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1 text-danger">
                <span>Diskon Member ({{ $transaksi['persen_diskon'] }}%)</span>
                <span>- Rp {{ number_format($transaksi['diskon'], 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2 text-success">
                <span>Potongan Promo</span>
                <span>- Rp {{ number_format($transaksi['potongan_promo'], 0, ',', '.') }}</span>
            </div>

            <div class="dashed-line"></div>

            <div class="d-flex justify-content-between fw-bold fs-6 mb-1">
                <span>TOTAL BAYAR</span>
                <span>Rp {{ number_format($transaksi['total_akhir'], 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span>TUNAI</span>
                <span>Rp {{ number_format($transaksi['uang_bayar'], 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between fw-bold text-success">
                <span>KEMBALIAN</span>
                <span>Rp {{ number_format($transaksi['kembalian'], 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <!-- Catatan Promo & Footer -->
        <div class="text-center small text-muted">
            <div class="badge bg-light text-dark border mb-2 text-wrap">{{ $transaksi['promo'] }}</div>
            <p class="mb-0">Terima kasih telah berbelanja di KIIMart!</p>
            <small>Barang yang sudah dibeli tidak dapat ditukar.</small>
        </div>
    </div>

    <!-- Tombol Aksi (Tidak ikut tercetak) -->
    <div class="d-flex gap-2 mt-3 no-print">
        <button onclick="window.print()" class="btn btn-dark flex-fill">
            <i class="bi bi-printer me-1"></i> Cetak Struk
        </button>
        <a href="{{ route('kasir.index') }}" class="btn btn-primary flex-fill">
            <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
        </a>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-list-ul"></i>
        </a>
    </div>
</div>
@endsection
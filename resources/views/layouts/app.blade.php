<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KIIMart - Sistem Kasir Minimarket')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
        .navbar-pos {
            background-color: #0f172a;
            border-bottom: 1px solid #1e293b;
        }
        .product-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.15s ease;
            cursor: pointer;
            background: #ffffff;
        }
        .product-card:hover {
            border-color: #0d6efd;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        }
        .product-card.selected {
            border: 2px solid #0d6efd;
            background-color: #f8fbff;
        }
        .product-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background-color: #f1f5f9;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .product-card.selected .product-icon {
            background-color: #dbeafe;
            color: #0d6efd;
        }
        .receipt-paper {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.07);
        }
        .dashed-line {
            border-top: 1.5px dashed #cbd5e1;
            margin: 12px 0;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff; }
            .receipt-paper { box-shadow: none; border: none; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-pos sticky-top no-print">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('kasir.index') }}">
            <span class="badge bg-primary p-2 rounded-2"><i class="bi bi-shop"></i></span>
            <span>KIIMart <span class="text-primary">POS</span></span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('kasir.index') }}"
               class="btn btn-sm {{ request()->routeIs('kasir.index') ? 'btn-primary' : 'btn-outline-light border-0' }}">
                <i class="bi bi-calculator me-1"></i> Terminal Kasir
            </a>
            <a href="{{ route('laporan.index') }}"
               class="btn btn-sm {{ request()->routeIs('laporan.index') ? 'btn-primary' : 'btn-outline-light border-0' }}">
                <i class="bi bi-receipt-cutoff me-1"></i> Laporan Penjualan
                @php $jmlTrx = count(session('riwayat_transaksi', [])); @endphp
                @if($jmlTrx > 0)
                    <span class="badge bg-warning text-dark ms-1">{{ $jmlTrx }}</span>
                @endif
            </a>
        </div>
    </div>
</nav>

<main class="py-4">
    @yield('content')
</main>
<main class="py-4">
    @yield('content')
</main>
<footer class="text-center text-muted small py-3 mt-4 border-top bg-white no-print">
    <div class="container">
        <strong>SmartMart POS</strong> &mdash; Sistem Kasir Minimarket | UAS Pemrograman Web 2
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
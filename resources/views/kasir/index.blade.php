@extends('layouts.app')

@section('title', 'Terminal Kasir - KIIMart POS')

@section('content')
<div class="container-fluid px-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i><strong>Gagal menambah barang:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('transaksi.proses') }}" method="POST" id="posForm">
        @csrf
        <div class="row g-4">
            <!-- KOLOM KIRI: KATALOG BARANG -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold mb-0">Katalog Produk Minimarket</h5>
                                <small class="text-muted">Atur jumlah barang untuk menambahkan ke keranjang</small>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <div class="input-group input-group-sm" style="width: 220px;">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                    <input type="text" id="searchProduct" class="form-control border-start-0" placeholder="Cari barang / kode...">
                                </div>
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                                </button>
                            </div>
                        </div>

                        <!-- Filter Kategori -->
                        <div class="d-flex flex-wrap gap-2 mb-3" id="categoryFilters">
                            <button type="button" class="btn btn-sm btn-dark filter-btn active" data-category="all">Semua</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary filter-btn" data-category="Sembako">Sembako</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary filter-btn" data-category="Makanan">Makanan</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary filter-btn" data-category="Minuman">Minuman</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary filter-btn" data-category="Kebutuhan">Kebutuhan</button>
                        </div>

                        <!-- Grid Produk -->
                        <div class="row g-3" id="productGrid">
                            @forelse($barang as $index => $item)
                            <div class="col-md-6 col-xl-4 product-item"
                                 data-name="{{ strtolower($item['nama'] . ' ' . $item['kode']) }}"
                                 data-category="{{ $item['kategori'] }}">
                                <div class="product-card p-3 h-100 d-flex flex-column justify-content-between" id="card-{{ $index }}">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            @if(!empty($item['foto']))
                                                <img src="{{ asset($item['foto']) }}"
                                                     alt="{{ $item['nama'] }}"
                                                     class="rounded-3 border"
                                                     style="width: 52px; height: 52px; object-fit: cover;">
                                            @else
                                                <div class="product-icon">
                                                    <i class="bi {{ $item['ikon'] ?? 'bi-box-seam-fill' }}"></i>
                                                </div>
                                            @endif

                                            <div class="d-flex align-items-center gap-1">
                                                <span class="badge bg-light text-secondary border font-mono">{{ $item['kode'] }}</span>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger py-0 px-1"
                                                        title="Hapus Produk"
                                                        onclick="hapusBarang('{{ route('barang.destroy', $item['kode']) }}', '{{ addslashes($item['nama']) }}')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <h6 class="fw-semibold mb-1">{{ $item['nama'] }}</h6>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $item['kategori'] }} • {{ $item['satuan'] }}</span>
                                    </div>

                                    <div class="pt-2 border-top d-flex justify-content-between align-items-center mt-2">
                                        <span class="fw-bold text-primary font-mono">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>

                                        <input type="hidden" name="items[{{ $index }}][kode]" value="{{ $item['kode'] }}">
                                        <input type="hidden" name="items[{{ $index }}][nama]" value="{{ $item['nama'] }}">
                                        <input type="hidden" name="items[{{ $index }}][harga]" value="{{ $item['harga'] }}">

                                        <div class="input-group input-group-sm" style="width: 105px;">
                                            <button type="button" class="btn btn-outline-secondary btn-minus" data-index="{{ $index }}">-</button>
                                            <input type="number"
                                                   name="items[{{ $index }}][qty]"
                                                   id="qty-{{ $index }}"
                                                   class="form-control text-center fw-bold qty-input font-mono"
                                                   data-index="{{ $index }}"
                                                   data-nama="{{ $item['nama'] }}"
                                                   data-harga="{{ $item['harga'] }}"
                                                   min="0"
                                                   value="0">
                                            <button type="button" class="btn btn-outline-primary btn-plus" data-index="{{ $index }}">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center py-5 text-muted">
                                <i class="bi bi-box2 fs-1 d-block mb-2"></i>
                                Belum ada produk di katalog. Klik <strong>Tambah Barang</strong> untuk menambahkan.
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: KERANJANG & PEMBAYARAN -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 sticky-top" style="top: 76px;">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>Detail Pesanan</h6>
                        <button type="button" id="resetCart" class="btn btn-link btn-sm text-danger text-decoration-none p-0">Reset</button>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Nama Pelanggan</label>
                                <input type="text" name="nama_pembeli" class="form-control form-control-sm" value="Pelanggan Umum" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Status Member</label>
                                <select name="kategori_member" id="memberSelect" class="form-select form-select-sm">
                                    <option value="reguler">Reguler (0%)</option>
                                    <option value="silver">Silver (Diskon 10%)</option>
                                    <option value="gold">Gold (Diskon 15%)</option>
                                </select>
                            </div>
                        </div>

                        <div class="border rounded-2 p-2 mb-3 bg-light" style="min-height: 120px; max-height: 210px; overflow-y: auto;" id="cartList">
                            <div class="text-center text-muted small py-4">
                                <i class="bi bi-bag-x fs-4 d-block mb-1"></i>
                                Belum ada barang dipilih
                            </div>
                        </div>

                        <div class="small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold font-mono" id="previewSubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 text-danger">
                                <span>Diskon Member</span>
                                <span class="font-mono" id="previewDiskon">- Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Potongan Promo</span>
                                <span class="font-mono" id="previewPromo">- Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-top pt-2 mb-3">
                                <span class="fw-bold fs-6">Total Tagihan</span>
                                <span class="fw-bold fs-5 text-primary font-mono" id="previewTotal">Rp 0</span>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-semibold text-muted mb-1">Uang Tunai Diterima (Rp)</label>
                            <input type="number" name="uang_bayar" id="uangBayarInput" class="form-control form-control-lg font-mono fw-bold" placeholder="0" required>
                        </div>

                        <div class="d-flex gap-1 mb-3">
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-cash" data-mode="exact">Uang Pas</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-cash" data-amount="50000">50rb</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-cash" data-amount="100000">100rb</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill quick-cash" data-amount="200000">200rb</button>
                        </div>

                        <div class="d-flex justify-content-between align-items-center bg-success-subtle text-success-emphasis px-3 py-2 rounded-2 mb-3">
                            <span class="small fw-semibold">Estimasi Kembalian</span>
                            <span class="fw-bold font-mono" id="previewKembalian">Rp 0</span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i> Proses & Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- FORM TERSEMBUNYI UNTUK HAPUS PRODUK (Di luar posForm) -->
<form id="formHapusBarang" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<!-- MODAL FORM TAMBAH BARANG & UPLOAD FOTO -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-labelledby="modalTambahBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h6 class="modal-title fw-bold" id="modalTambahBarangLabel">
                    <i class="bi bi-box-seam me-2"></i>Tambah Produk Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Kopi Kapal Api 165g" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select" required>
                                <option value="Sembako">Sembako</option>
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Kebutuhan">Kebutuhan</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="satuan" class="form-control" placeholder="Pcs / Bungkus / Botol" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control font-mono" min="100" placeholder="Contoh: 15000" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Foto Produk <span class="text-muted fw-normal">(Opsional, maks. 2MB)</span></label>
                        <input type="file" name="foto" id="inputFotoProduk" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                    </div>

                    <div id="previewFotoContainer" class="mt-3 d-none text-center bg-light p-3 rounded-3 border">
                        <small class="text-muted d-block mb-2">Pratinjau Foto Produk:</small>
                        <img id="previewFotoImg" src="#" alt="Preview" class="rounded-3 border shadow-sm" style="max-height: 130px; object-fit: cover;">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3">
                        <i class="bi bi-save me-1"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const formatRupiah = (angka) => 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
    let currentTotalAkhir = 0;

    function hapusBarang(url, nama) {
        if (confirm('Yakin ingin menghapus produk "' + nama + '" dari katalog?')) {
            const form = document.getElementById('formHapusBarang');
            form.action = url;
            form.submit();
        }
    }

    function updatePOS() {
        let subtotal = 0;
        let cartHTML = '';

        document.querySelectorAll('.qty-input').forEach(input => {
            const idx = input.dataset.index;
            const qty = parseInt(input.value) || 0;
            const harga = parseInt(input.dataset.harga);
            const nama = input.dataset.nama;
            const card = document.getElementById('card-' + idx);

            if (qty > 0) {
                card.classList.add('selected');
                const itemTotal = qty * harga;
                subtotal += itemTotal;
                cartHTML += `
                    <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-light-subtle small">
                        <div>
                            <div class="fw-semibold">${nama}</div>
                            <small class="text-muted font-mono">${qty} x ${formatRupiah(harga)}</small>
                        </div>
                        <span class="fw-bold font-mono">${formatRupiah(itemTotal)}</span>
                    </div>
                `;
            } else {
                card.classList.remove('selected');
            }
        });

        const cartList = document.getElementById('cartList');
        cartList.innerHTML = cartHTML || `<div class="text-center text-muted small py-4"><i class="bi bi-bag-x fs-4 d-block mb-1"></i>Belum ada barang dipilih</div>`;

        const member = document.getElementById('memberSelect').value;
        let persenDiskon = member === 'gold' ? 15 : (member === 'silver' ? 10 : 0);
        let nominalDiskon = (subtotal * persenDiskon) / 100;
        let potonganPromo = subtotal >= 100000 ? 5000 : 0;
        currentTotalAkhir = Math.max(0, subtotal - nominalDiskon - potonganPromo);

        document.getElementById('previewSubtotal').textContent = formatRupiah(subtotal);
        document.getElementById('previewDiskon').textContent = '- ' + formatRupiah(nominalDiskon);
        document.getElementById('previewPromo').textContent = '- ' + formatRupiah(potonganPromo);
        document.getElementById('previewTotal').textContent = formatRupiah(currentTotalAkhir);

        const uangBayar = parseInt(document.getElementById('uangBayarInput').value) || 0;
        const kembalian = uangBayar >= currentTotalAkhir ? (uangBayar - currentTotalAkhir) : 0;
        document.getElementById('previewKembalian').textContent = formatRupiah(kembalian);
    }

    document.querySelectorAll('.btn-plus').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById('qty-' + btn.dataset.index);
            input.value = (parseInt(input.value) || 0) + 1;
            updatePOS();
        });
    });

    document.querySelectorAll('.btn-minus').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById('qty-' + btn.dataset.index);
            const val = parseInt(input.value) || 0;
            if (val > 0) input.value = val - 1;
            updatePOS();
        });
    });

    document.querySelectorAll('.qty-input').forEach(input => input.addEventListener('input', updatePOS));
    document.getElementById('memberSelect').addEventListener('change', updatePOS);
    document.getElementById('uangBayarInput').addEventListener('input', updatePOS);

    document.querySelectorAll('.quick-cash').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById('uangBayarInput');
            input.value = btn.dataset.mode === 'exact' ? currentTotalAkhir : btn.dataset.amount;
            updatePOS();
        });
    });

    document.getElementById('resetCart').addEventListener('click', () => {
        document.querySelectorAll('.qty-input').forEach(i => i.value = 0);
        document.getElementById('uangBayarInput').value = '';
        updatePOS();
    });

    document.getElementById('searchProduct').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            item.style.display = item.dataset.name.includes(keyword) ? '' : 'none';
        });
    });

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('btn-dark', 'active');
                b.classList.add('btn-outline-secondary');
            });
            btn.classList.remove('btn-outline-secondary');
            btn.classList.add('btn-dark', 'active');

            const cat = btn.dataset.category;
            document.querySelectorAll('.product-item').forEach(item => {
                item.style.display = (cat === 'all' || item.dataset.category === cat) ? '' : 'none';
            });
        });
    });

    document.getElementById('inputFotoProduk').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const container = document.getElementById('previewFotoContainer');
        const img = document.getElementById('previewFotoImg');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                img.src = event.target.result;
                container.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            container.classList.add('d-none');
        }
    });
</script>
@endpush
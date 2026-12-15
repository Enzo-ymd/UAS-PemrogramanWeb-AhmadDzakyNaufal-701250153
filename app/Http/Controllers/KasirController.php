<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KasirController extends Controller
{
    private function getDefaultBarang()
    {
        return [
            ['kode' => 'BRG01', 'nama' => 'Beras Premium 5kg', 'kategori' => 'Sembako', 'satuan' => 'Sak', 'harga' => 68000, 'ikon' => 'bi-bag-fill', 'foto' => null],
            ['kode' => 'BRG02', 'nama' => 'Minyak Goreng 2L', 'kategori' => 'Sembako', 'satuan' => 'Pouch', 'harga' => 34000, 'ikon' => 'bi-droplet-fill', 'foto' => null],
            ['kode' => 'BRG03', 'nama' => 'Gula Pasir 1kg', 'kategori' => 'Sembako', 'satuan' => 'Bungkus', 'harga' => 17500, 'ikon' => 'bi-box-seam-fill', 'foto' => null],
            ['kode' => 'BRG04', 'nama' => 'Telur Ayam 1 Karpet', 'kategori' => 'Sembako', 'satuan' => 'Karpet', 'harga' => 52000, 'ikon' => 'bi-egg-fill', 'foto' => null],
            ['kode' => 'BRG05', 'nama' => 'Mie Instan Goreng', 'kategori' => 'Makanan', 'satuan' => 'Pcs', 'harga' => 3500, 'ikon' => 'bi-bowl-hot-fill', 'foto' => null],
            ['kode' => 'BRG06', 'nama' => 'Roti Tawar Kupas', 'kategori' => 'Makanan', 'satuan' => 'Bungkus', 'harga' => 14000, 'ikon' => 'bi-bread-slice-fill', 'foto' => null],
            ['kode' => 'BRG07', 'nama' => 'Teh Kotak 300ml', 'kategori' => 'Minuman', 'satuan' => 'Kotak', 'harga' => 5000, 'ikon' => 'bi-cup-straw', 'foto' => null],
            ['kode' => 'BRG08', 'nama' => 'Air Mineral 600ml', 'kategori' => 'Minuman', 'satuan' => 'Botol', 'harga' => 4000, 'ikon' => 'bi-cup-fill', 'foto' => null],
        ];
    }

    public function index()
    {
        if (!session()->has('daftar_barang')) {
            session()->put('daftar_barang', $this->getDefaultBarang());
        }

        $barang = session()->get('daftar_barang', []);

        return view('kasir.index', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'kategori' => 'required|string',
            'satuan'   => 'required|string|max:30',
            'harga'    => 'required|numeric|min:100',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max'   => 'Ukuran foto maksimal 2MB.',
        ]);

        $barang = session()->get('daftar_barang', $this->getDefaultBarang());

        // Ambil nomor kode terakhir agar kode baru tidak bentrok setelah ada barang dihapus
        $lastItem = end($barang);
        $lastNumber = $lastItem ? (int) substr($lastItem['kode'], 3) : 0;
        $kodeBaru = 'BRG' . str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);

        $pathFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/produk'), $namaFile);
            $pathFoto = 'uploads/produk/' . $namaFile;
        }

        $barang[] = [
            'kode'     => $kodeBaru,
            'nama'     => $request->nama,
            'kategori' => $request->kategori,
            'satuan'   => $request->satuan,
            'harga'    => (int) $request->harga,
            'ikon'     => 'bi-box-seam-fill',
            'foto'     => $pathFoto,
        ];

        session()->put('daftar_barang', $barang);

        return redirect()->route('kasir.index')
            ->with('success', 'Produk "' . $request->nama . '" (' . $kodeBaru . ') berhasil ditambahkan!');
    }

    public function destroy($kode)
    {
        $barang = session()->get('daftar_barang', []);
        $barangBaru = [];
        $namaTerhapus = '';

        // PERULANGAN & PERCABANGAN: Saring barang yang tidak dihapus
        foreach ($barang as $item) {
            if ($item['kode'] === $kode) {
                $namaTerhapus = $item['nama'];

                // Hapus file foto fisik di folder public jika ada
                if (!empty($item['foto']) && file_exists(public_path($item['foto']))) {
                    unlink(public_path($item['foto']));
                }
            } else {
                $barangBaru[] = $item;
            }
        }

        session()->put('daftar_barang', $barangBaru);

        return redirect()->route('kasir.index')
            ->with('success', 'Produk "' . $namaTerhapus . '" berhasil dihapus dari katalog.');
    }
}
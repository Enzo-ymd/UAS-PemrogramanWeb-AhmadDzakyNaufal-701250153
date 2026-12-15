<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function proses(Request $request)
    {
        $namaPembeli =$request->input('nama_pembeli', 'Pelanggan Umum');
        $kategoriMember =$request->input('kategori_member', 'reguler');
        $uangBayar = (int)$request->input('uang_bayar', 0);
        $itemsInput =$request->input('items', []);

        $daftarBelanja = [];$subtotal = 0;
        $totalQty = 0;

        foreach ($itemsInput as$item) {
            $qty = (int) ($item['qty'] ?? 0);
            $harga = (int) ($item['harga'] ?? 0);

            if ($qty > 0) {$totalItem = $qty * $harga;
                $subtotal +=$totalItem;
                $totalQty +=$qty;

                $daftarBelanja[] = [
                    'kode' => $item['kode'] ?? '-',
                    'nama' => $item['nama'],
                    'harga' => $harga,
                    'qty' => $qty,
                    'total' => $totalItem,
                ];
            }
        }

        // LOGIKA 1 (if-then): Validasi keranjang tidak boleh kosong
        if (count($daftarBelanja) === 0) {
            return redirect()->route('kasir.index')
                ->with('error', 'Keranjang masih kosong! Pilih minimal 1 barang terlebih dahulu.');
        }

        // LOGIKA 2 (switch-case): Penentuan diskon member
        $persenDiskon = 0;
        switch ($kategoriMember) {
            case 'gold':
                $persenDiskon = 15;
                break;
            case 'silver':
                $persenDiskon = 10;
                break;
            default:
                $persenDiskon = 0;
                break;
        }
        $nominalDiskon = ($subtotal * $persenDiskon) / 100;

        // LOGIKA 3 (if-elseif-else): Promo minimarket berdasarkan minimal belanja
        $potonganPromo = 0;
        $keteranganPromo = 'Tidak ada promo tambahan';
        if ($subtotal >= 100000) {$potonganPromo = 5000;
            $keteranganPromo = 'Potongan Rp 5.000 + Gratis Kantong Belanja';
        } elseif ($subtotal >= 50000) {$potonganPromo = 0;
            $keteranganPromo = 'Gratis Kantong Belanja Ramah Lingkungan';
        }

        $totalAkhir =$subtotal - $nominalDiskon -$potonganPromo;

        // LOGIKA 4 (if-then): Validasi kecukupan uang tunai
        if ($uangBayar <$totalAkhir) {
            return redirect()->route('kasir.index')
                ->with('error', 'Uang tunai kurang! Total tagihan sebesar Rp ' . number_format($totalAkhir, 0, ',', '.'));
        }

        $kembalian = $uangBayar -$totalAkhir;

        $transaksi = [
            'no_struk' => 'INV-' . date('Ymd') . '-' . rand(100, 999),
            'waktu' => date('d M Y, H:i'),
            'kasir' => 'Kasir 01 (Admin)',
            'metode_bayar' => 'TUNAI',
            'pembeli' => $namaPembeli,
            'member' => strtoupper($kategoriMember),
            'persen_diskon' => $persenDiskon,
            'items' => $daftarBelanja,
            'total_qty' => $totalQty,
            'subtotal' => $subtotal,
            'diskon' => $nominalDiskon,
            'promo' => $keteranganPromo,
            'potongan_promo' => $potonganPromo,
            'total_akhir' => $totalAkhir,
            'uang_bayar' => $uangBayar,
            'kembalian' => $kembalian,
        ];

        $riwayat = session()->get('riwayat_transaksi', []);
        $riwayat[] =$transaksi;
        session()->put('riwayat_transaksi', $riwayat);

        return view('kasir.struk', compact('transaksi'));
    }
}
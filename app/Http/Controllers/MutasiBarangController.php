<?php

namespace App\Http\Controllers;

use App\Models\MutasiBarang;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MutasiBarangController extends Controller
{
    private function bisnisSaya()
    {
        return Auth::user()->bisnis()->firstOrFail();
    }

    public function barangMasuk()
    {
        $bisnis = $this->bisnisSaya();

        $riwayatMasuk = $bisnis->mutasiBarangs()
            ->with('produk')
            ->where('jenis', 'masuk')
            ->latest('tanggal')
            ->latest('id')
            ->paginate(12);

        $totalUnitMasuk = $bisnis->mutasiBarangs()
            ->where('jenis', 'masuk')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah');

        return view('mutasi.masuk', compact('bisnis', 'riwayatMasuk', 'totalUnitMasuk'));
    }

    public function barangKeluar()
    {
        $bisnis = $this->bisnisSaya();

        $riwayatKeluar = $bisnis->mutasiBarangs()
            ->with(['produk', 'pembeli', 'transaksi'])
            ->where('jenis', 'keluar')
            ->latest('tanggal')
            ->latest('id')
            ->paginate(12);

        $totalUnitKeluar = $bisnis->mutasiBarangs()
            ->where('jenis', 'keluar')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah');

        $omsetBulanIni = $bisnis->mutasiBarangs()
            ->where('jenis', 'keluar')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('total_nominal');

        return view('mutasi.keluar', compact('bisnis', 'riwayatKeluar', 'totalUnitKeluar', 'omsetBulanIni'));
    }

    public function laporan(Request $request)
    {
        $bisnis = $this->bisnisSaya();
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = $request->input('bulan', 'semua');
        $jenis = $request->input('jenis', 'semua');

        $query = $bisnis->mutasiBarangs()
            ->with(['produk', 'pembeli'])
            ->whereYear('tanggal', $tahun);

        if ($bulan !== 'semua' && is_numeric($bulan)) {
            $query->whereMonth('tanggal', (int) $bulan);
        }

        if (in_array($jenis, ['masuk', 'keluar'])) {
            $query->where('jenis', $jenis);
        }

        $mutasis = (clone $query)->latest('tanggal')->latest('id')->paginate(20)->withQueryString();

        $summaryQuery = $bisnis->mutasiBarangs()->whereYear('tanggal', $tahun);
        if ($bulan !== 'semua' && is_numeric($bulan)) {
            $summaryQuery->whereMonth('tanggal', (int) $bulan);
        }

        $totalMasukQty = (clone $summaryQuery)->where('jenis', 'masuk')->sum('jumlah');
        $totalMasukNilai = (clone $summaryQuery)->where('jenis', 'masuk')->sum('total_nominal');
        $totalKeluarQty = (clone $summaryQuery)->where('jenis', 'keluar')->sum('jumlah');
        $totalKeluarNilai = (clone $summaryQuery)->where('jenis', 'keluar')->sum('total_nominal');

        $daftarTahun = $bisnis->mutasiBarangs()
            ->selectRaw('YEAR(tanggal) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();

        if (!in_array(now()->year, $daftarTahun)) {
            array_unshift($daftarTahun, now()->year);
        }

        return view('mutasi.laporan', compact(
            'bisnis',
            'tahun',
            'bulan',
            'jenis',
            'daftarTahun',
            'mutasis',
            'totalMasukQty',
            'totalMasukNilai',
            'totalKeluarQty',
            'totalKeluarNilai'
        ));
    }

    public function grafikPenjualan(Request $request)
    {
        $bisnis = $this->bisnisSaya();
        $tahunDipilih = (int) $request->input('tahun', now()->year);

        $daftarTahun = $bisnis->mutasiBarangs()
            ->selectRaw('YEAR(tanggal) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();

        if (!in_array(now()->year, $daftarTahun)) {
            array_unshift($daftarTahun, now()->year);
        }

        // Data Omset & Qty terjual (Barang Keluar) per bulan Jan-Des
        $omsetPerBulan = $bisnis->mutasiBarangs()
            ->selectRaw('MONTH(tanggal) as bulan, SUM(total_nominal) as total')
            ->where('jenis', 'keluar')
            ->whereYear('tanggal', $tahunDipilih)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $qtyPerBulan = $bisnis->mutasiBarangs()
            ->selectRaw('MONTH(tanggal) as bulan, SUM(jumlah) as total')
            ->where('jenis', 'keluar')
            ->whereYear('tanggal', $tahunDipilih)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartOmset = [];
        $chartQty = [];

        for ($b = 1; $b <= 12; $b++) {
            $chartOmset[] = (float) ($omsetPerBulan[$b] ?? 0);
            $chartQty[] = (int) ($qtyPerBulan[$b] ?? 0);
        }

        $totalOmsetTahun = array_sum($chartOmset);
        $totalQtyTahun = array_sum($chartQty);

        $omsetBulanIni = $bisnis->mutasiBarangs()
            ->where('jenis', 'keluar')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('total_nominal');

        $qtyBulanIni = $bisnis->mutasiBarangs()
            ->where('jenis', 'keluar')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah');

        // Produk Hijab Terlaris tahun dipilih
        $produkTerlaris = $bisnis->mutasiBarangs()
            ->selectRaw('produk_id, SUM(jumlah) as total_terjual, SUM(total_nominal) as total_omset')
            ->with('produk')
            ->where('jenis', 'keluar')
            ->whereYear('tanggal', $tahunDipilih)
            ->groupBy('produk_id')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        return view('penjualan.grafik', compact(
            'bisnis',
            'tahunDipilih',
            'daftarTahun',
            'labels',
            'chartOmset',
            'chartQty',
            'totalOmsetTahun',
            'totalQtyTahun',
            'omsetBulanIni',
            'qtyBulanIni',
            'produkTerlaris'
        ));
    }

    public function destroy($id)
    {
        $bisnis = $this->bisnisSaya();
        $mutasi = $bisnis->mutasiBarangs()->findOrFail($id);

        DB::transaction(function () use ($mutasi) {
            $produk = $mutasi->produk;
            if ($produk) {
                if ($mutasi->jenis === 'masuk') {
                    $produk->stok = max(0, $produk->stok - $mutasi->jumlah);
                    $produk->save();
                } else {
                    $produk->increment('stok', $mutasi->jumlah);
                }
            }
            $mutasi->delete();
        });

        return back()->with('success', 'Data mutasi barang berhasil dihapus dan stok disesuaikan.');
    }
}

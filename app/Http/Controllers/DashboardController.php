<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bisnis = $user->bisnis()->first();

        $jumlahProduk = $bisnis ? $bisnis->produks()->count() : 0;
        $totalStok = $bisnis ? $bisnis->produks()->sum('stok') : 0;
        $jumlahPelangganTerdaftar = User::where('role', 'pembeli')->count();

        $masukBulanIni = $bisnis
            ? $bisnis->mutasiBarangs()
                ->where('jenis', 'masuk')
                ->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)
                ->sum('jumlah')
            : 0;

        $keluarBulanIni = $bisnis
            ? $bisnis->mutasiBarangs()
                ->where('jenis', 'keluar')
                ->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)
                ->sum('jumlah')
            : 0;

        $omsetBulanIni = $bisnis
            ? $bisnis->mutasiBarangs()
                ->where('jenis', 'keluar')
                ->whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)
                ->sum('total_nominal')
            : 0;

        $omsetPerBulan = $bisnis
            ? $bisnis->mutasiBarangs()
                ->selectRaw('MONTH(tanggal) as bulan, SUM(total_nominal) as total')
                ->where('jenis', 'keluar')
                ->whereYear('tanggal', now()->year)
                ->groupBy('bulan')
                ->pluck('total', 'bulan')
                ->toArray()
            : [];

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartOmset = [];
        for ($b = 1; $b <= 12; $b++) {
            $chartOmset[] = (float) ($omsetPerBulan[$b] ?? 0);
        }

        return view('dashboard', compact(
            'user',
            'bisnis',
            'jumlahProduk',
            'totalStok',
            'jumlahPelangganTerdaftar',
            'masukBulanIni',
            'keluarBulanIni',
            'omsetBulanIni',
            'labels',
            'chartOmset'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $bisnis = Auth::user()->bisnis()->firstOrFail();

        $query = User::where('role', 'pembeli')
            ->withCount('pembelian')
            ->withSum('pembelian', 'total_nominal');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nomor_wa', 'like', "%{$search}%");
            });
        }

        $totalPelanggan = User::where('role', 'pembeli')->count();
        $pelangganDenganWa = User::where('role', 'pembeli')
            ->whereNotNull('nomor_wa')
            ->where('nomor_wa', '!=', '')
            ->count();

        $pelanggans = $query->latest()->paginate(12)->withQueryString();

        return view('pelanggan.index', compact(
            'bisnis',
            'pelanggans',
            'totalPelanggan',
            'pelangganDenganWa'
        ));
    }
}

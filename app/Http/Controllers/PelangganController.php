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

    public function updatePoin(Request $request, User $user)
    {
        abort_unless($user->role === 'pembeli', 404);

        $data = $request->validate([
            'poin_loyalitas' => 'required|integer|min:0',
        ]);

        $user->update(['poin_loyalitas' => $data['poin_loyalitas']]);

        return redirect()
            ->back()
            ->with('success', 'Poin loyalty untuk ' . $user->name . ' berhasil diperbarui menjadi ' . $data['poin_loyalitas'] . ' Poin.');
    }
}

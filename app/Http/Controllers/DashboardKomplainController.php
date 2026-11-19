<?php

namespace App\Http\Controllers;

use App\Models\BalasanKomplain;
use App\Models\RiwayatKomplain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DashboardKomplainController extends Controller
{
    // Menampilkan daftar komplain
    public function index()
    {
        $bisnis = auth()->user()->bisnis()->firstOrFail();

        $komplains = $bisnis->komplains()
            ->with('produk')
            ->latest()
            ->paginate(10);

        return view('dashboard.komplain.index', compact(
            'bisnis',
            'komplains'
        ));
    }

    // Menampilkan detail komplain
    public function show($id)
    {
        $bisnis = auth()->user()->bisnis()->firstOrFail();

        $komplain = $bisnis->komplains()
            ->with(['produk', 'balasan.user', 'riwayat.user'])
            ->findOrFail($id);

        return view('dashboard.komplain.show', compact(
            'bisnis',
            'komplain'
        ));
    }

    // Memperbarui status komplain
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'Baru',
                    'Diproses',
                    'Menunggu Informasi',
                    'Selesai'
                ]),
            ],
        ]);

        $bisnis = auth()->user()->bisnis()->firstOrFail();

        $komplain = $bisnis->komplains()->findOrFail($id);

        DB::transaction(function () use ($komplain, $request) {

            $statusLama = $komplain->status;
            $statusBaru = $request->status;

            if ($statusLama !== $statusBaru) {

                $komplain->update([
                    'status' => $statusBaru,
                ]);

                RiwayatKomplain::create([
                    'komplain_id' => $komplain->id,
                    'user_id' => auth()->id(),
                    'status_sebelumnya' => $statusLama,
                    'status_baru' => $statusBaru,
                    'catatan' => 'Status diperbarui oleh pemilik bisnis.',
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('dashboard.komplain.show', $komplain->id)
            ->with('success', 'Status komplain berhasil diperbarui.');
    }

    // Menyimpan balasan pemilik bisnis
    public function storeBalasan(Request $request, $id)
    {
        $data = $request->validate([
            'isi_balasan' => ['required', 'string', 'max:5000'],
        ]);

        $bisnis = auth()->user()->bisnis()->firstOrFail();

        // Memastikan komplain milik bisnis yang sedang login
        $komplain = $bisnis->komplains()->findOrFail($id);

        BalasanKomplain::create([
            'komplain_id' => $komplain->id,
            'user_id' => auth()->id(),
            'isi_balasan' => $data['isi_balasan'],
        ]);

        return redirect()
            ->route('dashboard.komplain.show', $komplain->id)
            ->with('success', 'Balasan berhasil dikirim kepada pelanggan.');
    }
}

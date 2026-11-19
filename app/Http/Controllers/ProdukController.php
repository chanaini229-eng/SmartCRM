<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    private function bisnisSaya()
    {
        return Auth::user()->bisnis()->firstOrFail();
    }

    public function index()
    {
        $bisnis = $this->bisnisSaya();

        $produks = Produk::where('bisnis_id', $bisnis->id)
            ->latest()
            ->get();

        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'aktif' => 'required|boolean',
        ]);

        $bisnis = $this->bisnisSaya();

        $bisnis->produks()->create($data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        abort_unless(
            $produk->bisnis_id === $this->bisnisSaya()->id,
            404
        );

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        abort_unless(
            $produk->bisnis_id === $this->bisnisSaya()->id,
            404
        );

        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'aktif' => 'required|boolean',
        ]);

        $produk->update($data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        abort_unless(
            $produk->bisnis_id === $this->bisnisSaya()->id,
            404
        );

        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}

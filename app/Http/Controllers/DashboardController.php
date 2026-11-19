<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $bisnis = $user->bisnis()->first();

        $jumlahProduk = $bisnis
            ? $bisnis->produks()->count()
            : 0;

        return view('dashboard', compact(
            'user',
            'bisnis',
            'jumlahProduk'
        ));
    }
}

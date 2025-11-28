<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $gameCount = Game::count();
        $transaksiCount = Transaksi::count();
        $totalPendapatan = Transaksi::where('status', 'success')->sum('total');

        return view('admin.dashboard', compact('gameCount', 'transaksiCount', 'totalPendapatan'));
    }

    public function transaksi()
    {
        $transaksis = Transaksi::with('user')->latest()->get();
        return view('admin.transaksi', compact('transaksis'));
    }
}

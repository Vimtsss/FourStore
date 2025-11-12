<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index() {
        $totalGames = Game::count();
        $totalUsers = User::count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::where('status','success')->sum('total');
        return view('admin.dashboard', compact('totalGames','totalUsers','totalTransaksi','totalPendapatan'));
    }
}

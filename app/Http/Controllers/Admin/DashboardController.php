<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
        $totalGames = Game::count();
        $totalUsers = User::count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::where('status','success')->sum('total');

        // Ambil transaksi terbaru untuk ditampilkan di dasbor
        $recentTransaksis = Transaksi::with('user')->latest()->take(6)->get();

        // Ambil daftar user untuk form top-up
        $users = User::orderBy('name')->get();

        // Hitung top-selling games berdasarkan jumlah qty
        $top = DB::table('detail_transaksi')
            ->select('game_id', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('game_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $gameIds = $top->pluck('game_id')->all();
        $games = Game::whereIn('id', $gameIds)->get()->keyBy('id');

        $topGames = $top->map(function($row) use ($games) {
            $g = $games->get($row->game_id);
            return (object) [
                'game_id' => $row->game_id,
                'nama' => $g ? $g->nama : ' — ',
                'total_qty' => $row->total_qty,
                'gambar' => $g ? $g->gambar : null,
            ];
        });

        return view('admin.dashboard', compact('totalGames','totalUsers','totalTransaksi','totalPendapatan', 'recentTransaksis','users','topGames'));
    }

    public function topUpUser(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = User::find($data['user_id']);
        $user->saldo = ($user->saldo ?? 0) + $data['amount'];
        $user->save();

        return redirect()->back()->with('success', 'Saldo berhasil ditambahkan ke pengguna.');
    }
}

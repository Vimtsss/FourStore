<?php
namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index() {
        // compute top-10 selling game ids by summing qty in detail_transaksi
        $top = DB::table('detail_transaksi')
            ->select('game_id', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('game_id')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        // map game_id => ['rank'=>n, 'qty'=>total_qty]
        $topInfo = [];
        $topIds = [];
        foreach ($top as $i => $row) {
            $topIds[] = $row->game_id;
            $topInfo[$row->game_id] = ['rank' => $i + 1, 'qty' => (int) $row->total_qty];
        }

        // load games in the order of topIds; if less than 10, fill with additional games
        $ordered = collect();
        if (!empty($topIds)) {
            $gamesById = Game::whereIn('id', $topIds)->get()->keyBy('id');
            foreach ($topIds as $id) {
                if (isset($gamesById[$id])) {
                    $ordered->push($gamesById[$id]);
                }
            }
        }

        // if we need more to reach 10, append newest games not already included
        if ($ordered->count() < 10) {
            $more = Game::whereNotIn('id', $topIds)->orderByDesc('created_at')->take(10 - $ordered->count())->get();
            $ordered = $ordered->concat($more);
        }

        // final games collection (limit to 10)
        $games = $ordered->slice(0, 10);

        return view('home.index', compact('games','topInfo'));
    }
}

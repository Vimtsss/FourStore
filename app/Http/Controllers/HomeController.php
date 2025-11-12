<?php
namespace App\Http\Controllers;
use App\Models\Game;

class HomeController extends Controller
{
    public function index() {
        $games = Game::take(6)->get();
        return view('home.index', compact('games'));
    }
}

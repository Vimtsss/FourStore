<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request) {
        $search = $request->input('search');
        $games = Game::when($search, fn($q,$s)=>$q->where('nama','like',"%$s%"))
                    ->orderBy('created_at','desc')
                    ->paginate(10);
        return view('admin.games.index', compact('games','search'));
    }

    public function create() { return view('admin.games.create'); }

    public function store(Request $request) {
        $request->validate([
            'nama'=>'required','harga'=>'required|integer','stok'=>'required|integer','deskripsi'=>'nullable','gambar'=>'nullable|image'
        ]);
        $path = $request->hasFile('gambar') ? $request->file('gambar')->store('games','public') : null;
        Game::create([
            'nama'=>$request->nama,'harga'=>$request->harga,'stok'=>$request->stok,'deskripsi'=>$request->deskripsi,'gambar'=>$path
        ]);
        return redirect()->route('admin.games.index')->with('success','Game berhasil ditambahkan!');
    }

    public function edit($id) {
        $game = Game::findOrFail($id);
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, $id) {
        $game = Game::findOrFail($id);
        $data = $request->only('nama','harga','stok','deskripsi');
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('games','public');
        }
        $game->update($data);
        return redirect()->route('admin.games.index')->with('success','Game berhasil diupdate!');
    }

    public function destroy($id) {
        Game::destroy($id);
        return redirect()->route('admin.games.index')->with('success','Game berhasil dihapus!');
    }
}

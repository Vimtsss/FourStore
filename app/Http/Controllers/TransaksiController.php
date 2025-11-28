<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index() {
        $user = Auth::user();
        $transaksi = Transaksi::where('user_id',$user->id)->with('details.game')->orderBy('created_at','desc')->get();
        return view('user.transaksi', compact('transaksi'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $transaksi = Transaksi::with('details.game','user')->findOrFail($id);

        // Pastikan hanya pemilik transaksi atau admin yang bisa melihat
        if ($transaksi->user_id !== $user->id && !$user->is_admin) {
            abort(403);
        }

        return view('transaksi.show', compact('transaksi'));
    }
}

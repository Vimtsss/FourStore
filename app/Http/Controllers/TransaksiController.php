<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index() {
        $user = Auth::user();
        $transaksis = Transaksi::where('user_id',$user->id)->with('details.game')->orderBy('created_at','desc')->get();
        return view('user.transaksi', compact('transaksis'));
    }
}

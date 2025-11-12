<?php
namespace App\Http\Controllers;
use App\Models\Game;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index() {
        $cart = Session::get('cart', []);
        $total = collect($cart)->sum(fn($i)=>$i['subtotal']);
        return view('cart.index', compact('cart','total'));
    }

    public function add($id) {
        $game = Game::findOrFail($id);
        $cart = Session::get('cart', []);
        if(isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $cart[$id]['harga'];
        } else {
            $cart[$id] = [
                'nama'=>$game->nama,
                'harga'=>$game->harga,
                'qty'=>1,
                'subtotal'=>$game->harga,
                'gambar'=>$game->gambar
            ];
        }
        Session::put('cart',$cart);
        return redirect()->route('cart.index')->with('success','Game ditambahkan ke keranjang!');
    }

    public function remove($id) {
        $cart = Session::get('cart', []);
        if(isset($cart[$id])) unset($cart[$id]);
        Session::put('cart',$cart);
        return redirect()->route('cart.index')->with('success','Item dihapus dari keranjang!');
    }

    public function checkout() {
        $cart = Session::get('cart', []);
        $total = collect($cart)->sum(fn($i)=>$i['subtotal']);
        return view('cart.checkout', compact('cart','total'));
    }

    public function processCheckout(Request $request) {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error','Keranjang kosong!');
        }

        $total = collect($cart)->sum(fn($i)=>$i['subtotal']);
        $user = Auth::user();

        if ($user->saldo < $total) {
            // flash notif and redirect to failed view
            return redirect()->route('cart.index')->with('notif',['type'=>'failed','message'=>'Saldo tidak mencukupi.']);
        }

        // reduce saldo
        $user->saldo -= $total;
        $user->save();

        // create transaksi
        $transaksi = Transaksi::create([
            'user_id'=>$user->id,
            'total'=>$total,
            'status'=>'success'
        ]);

        foreach($cart as $id=>$item) {
            DetailTransaksi::create([
                'transaksi_id'=>$transaksi->id,
                'game_id'=>$id,
                'qty'=>$item['qty'],
                'subtotal'=>$item['subtotal']
            ]);
            $game = Game::find($id);
            if($game) {
                $game->stok -= $item['qty'];
                $game->save();
            }
        }

        Session::forget('cart');

        // flash notif
        session()->flash('notif',['type'=>'success','message'=>'Transaksi berhasil!']);
        return view('cart.success', compact('transaksi'));
    }
}

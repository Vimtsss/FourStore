<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index() {
        $transaksis = Transaksi::with('user')->latest()->paginate(15);
        return view('admin.transaksis.index', compact('transaksis'));
    }

    public function updateStatus(Request $request, $id) {
        $request->validate(['status'=>'required|in:pending,success,failed']);
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->status = $request->status;
        $transaksi->save();
        return redirect()->back()->with('success','Status transaksi diperbarui!');
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksis';
    protected $fillable = ['transaksi_id','game_id','qty','subtotal'];

    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }

    public function game() {
        return $this->belongsTo(Game::class);
    }
}

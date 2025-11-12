<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'nama','harga','stok','deskripsi','gambar'
    ];

    public function detailTransaksis() {
        return $this->hasMany(DetailTransaksi::class);
    }
}

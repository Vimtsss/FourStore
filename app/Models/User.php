<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name','email','password','role','saldo'
    ];

    protected $hidden = ['password'];

    public function transaksis() {
        return $this->hasMany(Transaksi::class);
    }
}

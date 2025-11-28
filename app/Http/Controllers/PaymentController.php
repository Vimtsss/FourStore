<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class PaymentController extends Controller
{
    public function show()
    {
        $wa = Setting::get('wa_link', '');
        $qris = Setting::get('qris_image', '');
        return view('topup', compact('wa', 'qris'));
    }
}

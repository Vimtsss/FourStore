<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function edit()
    {
        $wa = Setting::get('wa_link', '');
        $qris = Setting::get('qris_image', '');
        return view('admin.payment.edit', compact('wa','qris'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'wa_link' => 'nullable|string',
            'qris_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('qris_image')) {
            $file = $request->file('qris_image');
            $path = $file->store('qris','public');
            Setting::set('qris_image', $path);
        }

        Setting::set('wa_link', $data['wa_link'] ?? '');

        return redirect()->back()->with('success', 'Informasi pembayaran berhasil diperbarui.');
    }
}

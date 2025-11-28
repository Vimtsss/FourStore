@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Top Up Saldo</h2>

  <div class="bg-black/40 p-6 rounded border border-purple-700">
    <p class="text-gray-300">Pilih salah satu metode untuk melakukan top up. Setelah transfer, kirim bukti pembayaran lewat WhatsApp atau gunakan QRIS di bawah.</p>

    <div class="mt-4">
      @if($wa)
        <a href="{{ $wa }}" target="_blank" class="inline-block bg-green-600 text-white px-4 py-2 rounded">Hubungi via WhatsApp</a>
      @endif
    </div>

    <div class="mt-6">
      @if($qris)
        <div class="text-sm text-gray-300 mb-2">Scan QRIS untuk membayar:</div>
        <div class="flex items-center justify-center">
          <img src="{{ asset('storage/' . $qris) }}" alt="QRIS" class="h-56 object-contain border rounded" />
        </div>
      @else
        <div class="text-gray-400">QRIS belum tersedia saat ini.</div>
      @endif
    </div>

    <div class="mt-6 text-sm text-gray-400">Jika butuh bantuan, hubungi admin melalui WhatsApp.</div>
  </div>
</div>
@endsection

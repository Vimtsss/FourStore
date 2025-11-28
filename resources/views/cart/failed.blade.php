@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
  <div class="bg-black/50 p-6 rounded border border-red-700 shadow-sm text-center">
    <div class="text-4xl">❌</div>
    <h2 class="text-2xl text-red-300 mt-2">Transaksi Gagal</h2>
    <p class="text-gray-300 mt-2">{{ $message ?? 'Terjadi kesalahan saat memproses pembayaran.' }}</p>

    <div class="mt-4 flex justify-center gap-3">
      <a href="{{ route('cart.index') }}" class="px-4 py-2 rounded bg-purple-600">Kembali ke Keranjang</a>
      <a href="{{ route('topup') }}" class="px-4 py-2 rounded bg-green-600 text-black">Top Up Saldo</a>
    </div>
  </div>
</div>
@endsection

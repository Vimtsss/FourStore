@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto text-center text-red-300">
  <h2 class="text-2xl">❌ Transaksi Gagal</h2>
  <p>{{ $message }}</p>
  <a href="{{ route('cart.index') }}" class="text-purple-300">Kembali ke Keranjang</a>
</div>
@endsection

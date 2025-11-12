@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto text-center">
  <h2 class="text-2xl text-purple-300">Konfirmasi Checkout</h2>
  <p class="mt-4">Total pembayaran: <b>Rp {{ number_format($total) }}</b></p>
  <form action="{{ route('cart.process') }}" method="POST" class="mt-4">
    @csrf
    <button class="bg-purple-600 px-4 py-2 rounded">Bayar Sekarang</button>
  </form>
</div>
@endsection

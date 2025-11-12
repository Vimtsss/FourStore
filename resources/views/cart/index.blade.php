@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Keranjang</h2>
  @if(empty($cart) || count($cart)==0)
    <p class="text-gray-400">Keranjang masih kosong.</p>
  @else
    <table class="w-full text-left">
      <thead class="text-purple-300">
        <tr><th>Game</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($cart as $id=>$item)
        <tr class="border-t border-purple-700/20">
          <td>{{ $item['nama'] }}</td>
          <td>Rp {{ number_format($item['harga']) }}</td>
          <td>{{ $item['qty'] }}</td>
          <td>Rp {{ number_format($item['subtotal']) }}</td>
          <td><a href="{{ route('cart.remove',$id) }}" class="text-red-400">Hapus</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div class="text-right mt-4">
      <p class="text-lg">Total: <b>Rp {{ number_format($total) }}</b></p>
      <a href="{{ route('cart.checkout') }}" class="bg-purple-600 px-4 py-2 rounded mt-2 inline-block">Checkout</a>
    </div>
  @endif
</div>
@endsection

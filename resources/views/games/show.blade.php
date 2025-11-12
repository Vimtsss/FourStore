@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto bg-black/40 p-6 rounded-2xl">
  <div class="md:flex gap-8">
    <img src="{{ asset('storage/'.$game->gambar) }}" class="w-full md:w-1/3 rounded-lg object-cover" alt="">
    <div class="flex-1">
      <h1 class="text-2xl text-purple-300">{{ $game->nama }}</h1>
      <p class="text-gray-300 my-4">{{ $game->deskripsi }}</p>
      <p class="text-white font-bold">Rp {{ number_format($game->harga) }}</p>
      <p class="text-gray-400">Stok: {{ $game->stok }}</p>
      <form action="{{ route('cart.add', $game->id) }}" method="GET" class="mt-4">
        <button class="bg-purple-600 px-4 py-2 rounded">+ Tambah ke Keranjang</button>
      </form>
    </div>
  </div>
</div>
@endsection

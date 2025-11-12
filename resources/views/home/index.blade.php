@extends('layouts.app')
@section('content')
<div class="text-center py-16">
  <h1 class="text-5xl font-extrabold text-purple-400 mb-4">Selamat Datang di FourStore</h1>
  <p class="text-gray-300 mb-8">Tempat terbaik untuk membeli game digital favoritmu 🎮</p>
  <a href="{{ route('games.index') }}" class="bg-purple-600 hover:bg-purple-500 px-6 py-3 rounded-full font-semibold transition">Lihat Katalog Game</a>
</div>

<section class="py-12">
  <h2 class="text-3xl text-purple-300 mb-6 text-center">Game Populer</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 px-6">
    @foreach($games as $game)
    <div class="bg-black/40 border border-purple-700 rounded-2xl p-4">
      <img src="{{ asset('storage/'.$game->gambar) }}" alt="{{ $game->nama }}" class="rounded-lg mb-3 w-full h-48 object-cover">
      <h3 class="text-xl font-semibold">{{ $game->nama }}</h3>
      <p class="text-gray-400">Rp{{ number_format($game->harga) }}</p>
      <a href="{{ route('games.show', $game->id) }}" class="block mt-3 text-center bg-purple-600 py-2 rounded-lg">Detail</a>
    </div>
    @endforeach
  </div>
</section>
@endsection

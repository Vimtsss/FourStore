@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Edit Game</h2>
  <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <input name="nama" value="{{ $game->nama }}" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded">
    <input name="harga" value="{{ $game->harga }}" type="number" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded">
    <input name="stok" value="{{ $game->stok }}" type="number" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded">
    <textarea name="deskripsi" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded">{{ $game->deskripsi }}</textarea>
    <input type="file" name="gambar" class="mb-4">
    <button class="bg-purple-600 p-2 rounded">Perbarui</button>
  </form>
</div>
@endsection

@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Tambah Game</h2>
  <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input name="nama" placeholder="Nama" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded">
    <input name="harga" placeholder="Harga" type="number" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded">
    <input name="stok" placeholder="Stok" type="number" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded">
    <textarea name="deskripsi" placeholder="Deskripsi" class="w-full p-2 mb-2 bg-[#1a0b3a] rounded"></textarea>
    <input type="file" name="gambar" class="mb-4">
    <button class="bg-purple-600 p-2 rounded">Simpan</button>
  </form>
</div>
@endsection

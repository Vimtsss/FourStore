@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Kelola Game</h2>
  <div class="flex justify-between items-center mb-4">
    <form method="GET" action="{{ route('admin.games.index') }}" class="flex gap-2">
      <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari game..." class="p-2 bg-[#1a0b3a] rounded">
      <button class="bg-purple-600 p-2 rounded">Cari</button>
    </form>
    <a href="{{ route('admin.games.create') }}" class="bg-purple-600 p-2 rounded">+ Tambah Game</a>
  </div>

  <table class="w-full text-sm">
    <thead class="text-purple-300">
      <tr><th>#</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($games as $g)
      <tr class="border-t border-purple-700/20">
        <td>{{ $loop->iteration + ($games->currentPage()-1)*$games->perPage() }}</td>
        <td>{{ $g->nama }}</td>
        <td>Rp {{ number_format($g->harga) }}</td>
        <td>{{ $g->stok }}</td>
        <td>
          <a href="{{ route('admin.games.edit', $g->id) }}" class="text-blue-400">Edit</a>
          <form action="{{ route('admin.games.destroy', $g->id) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-red-400 ml-2" onclick="return confirm('Hapus?')">Hapus</button></form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="text-center">Game tidak ditemukan.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">{{ $games->withQueryString()->links('pagination::tailwind') }}</div>
</div>
@endsection

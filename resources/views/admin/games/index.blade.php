@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto">
  <h2 class="text-2xl font-semibold text-white mb-4">Kelola Game</h2>
  
  <div class="flex justify-between items-center mb-4">
    <form method="GET" action="{{ route('admin.games.index') }}" class="flex gap-2">
      <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari game..." class="px-3 py-2 bg-purple-900/30 border border-purple-700/50 rounded-lg text-white placeholder-purple-300/50 focus:outline-none focus:border-purple-500 transition text-sm">
      <button type="submit" class="bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded-lg font-medium transition text-sm">Cari</button>
    </form>
    <a href="{{ route('admin.games.create') }}" class="bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded-lg font-medium transition text-sm">+ Tambah Game</a>
  </div>

  <div class="bg-purple-900/20 backdrop-blur-sm border border-purple-700/30 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-purple-900/40 border-b border-purple-700/50">
        <tr>
          <th class="px-3 py-2 text-left text-purple-300 font-semibold">#</th>
          <th class="px-3 py-2 text-left text-purple-300 font-semibold">Nama</th>
          <th class="px-3 py-2 text-left text-purple-300 font-semibold">Harga</th>
          <th class="px-3 py-2 text-left text-purple-300 font-semibold">Stok</th>
          <th class="px-3 py-2 text-left text-purple-300 font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-purple-700/20">
        @forelse($games as $g)
        <tr class="hover:bg-purple-900/20 transition">
          <td class="px-3 py-2 text-gray-300">{{ $loop->iteration + ($games->currentPage()-1)*$games->perPage() }}</td>
          <td class="px-3 py-2 text-white font-medium">{{ $g->nama }}</td>
          <td class="px-3 py-2 text-gray-300">Rp {{ number_format($g->harga, 0, ',', '.') }}</td>
          <td class="px-3 py-2 text-gray-300">{{ $g->stok }}</td>
          <td class="px-3 py-2">
            <a href="{{ route('admin.games.edit', $g->id) }}" class="text-blue-400 hover:text-blue-300 font-medium transition">Edit</a>
            <form action="{{ route('admin.games.destroy', $g->id) }}" method="POST" class="inline">
              @csrf 
              @method('DELETE')
              <button type="submit" class="text-red-400 hover:text-red-300 ml-2 font-medium transition" onclick="return confirm('Yakin ingin menghapus game ini?')">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="px-3 py-6 text-center text-gray-400">Game tidak ditemukan.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $games->withQueryString()->links('pagination::tailwind') }}
  </div>
</div>
@endsection
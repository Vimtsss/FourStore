@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto">
  <h2 class="text-3xl text-purple-300 mb-6 text-center">Dasbor Admin</h2>
  <div class="grid grid-cols-4 gap-6">
    <div class="bg-purple-700/20 p-6 rounded text-center">Total Game<br><b>{{ $totalGames }}</b></div>
    <div class="bg-blue-700/20 p-6 rounded text-center">Total Pengguna<br><b>{{ $totalUsers }}</b></div>
    <div class="bg-indigo-700/20 p-6 rounded text-center">Transaksi<br><b>{{ $totalTransaksi }}</b></div>
    <div class="bg-green-700/20 p-6 rounded text-center">Pendapatan<br><b>Rp {{ number_format($totalPendapatan) }}</b></div>
  </div>
  <div class="mt-6 flex gap-4">
    <a href="{{ route('admin.games.index') }}" class="bg-purple-600 px-4 py-2 rounded">Kelola Gim</a>
    <a href="{{ route('admin.transaksis.index') }}" class="bg-blue-600 px-4 py-2 rounded">Kelola Transaksi</a>
  </div>
  
  <div class="mt-8">
    <h3 class="text-xl text-purple-300 mb-3">Transaksi Terbaru</h3>
    <div class="overflow-x-auto bg-black/40 rounded border border-purple-700 p-3">
      <table class="w-full text-sm table-auto">
        <thead class="text-left text-purple-300">
          <tr>
            <th class="px-3 py-2">#</th>
            <th class="px-3 py-2">User</th>
            <th class="px-3 py-2">Total</th>
            <th class="px-3 py-2">Status</th>
            <th class="px-3 py-2">Tanggal</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentTransaksis as $t)
          <tr class="border-t border-purple-700/20 hover:bg-white/3">
            <td class="px-3 py-2">{{ $t->id }}</td>
            <td class="px-3 py-2">{{ $t->user->name ?? '—' }}</td>
            <td class="px-3 py-2">Rp {{ number_format($t->total) }}</td>
            <td class="px-3 py-2">
              <span class="px-2 py-1 rounded text-xs font-medium @if($t->status=='success') bg-green-700 text-green-100 @elseif($t->status=='pending') bg-yellow-700 text-yellow-100 @else bg-red-700 text-red-100 @endif">{{ ucfirst($t->status) }}</span>
            </td>
            <td class="px-3 py-2">{{ $t->created_at->format('d M Y H:i') }}</td>
          </tr>
          @empty
          <tr><td class="px-3 py-2" colspan="5">Belum ada transaksi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 bg-black/40 p-4 rounded border border-purple-700">
      <h3 class="text-lg text-purple-300 mb-3">Top Selling Games</h3>
      @if($topGames && $topGames->isNotEmpty())
        <div class="space-y-3">
          @foreach($topGames as $g)
            <div class="flex items-center gap-3 bg-black/50 p-3 rounded">
              <div class="w-14 h-14 rounded overflow-hidden bg-purple-800 flex items-center justify-center">
                @if($g->gambar)
                  <img src="{{ asset('storage/' . $g->gambar) }}" alt="{{ $g->nama }}" class="w-full h-full object-cover" />
                @else
                  <div class="text-white font-semibold">{{ strtoupper(substr($g->nama,0,1)) }}</div>
                @endif
              </div>
              <div class="flex-1">
                <div class="font-semibold">{{ $g->nama }}</div>
                <div class="text-sm text-gray-400">Terjual: <b>{{ $g->total_qty }}</b></div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-gray-400">Belum ada data penjualan.</div>
      @endif
    </div>

    <div class="bg-black/40 p-4 rounded border border-purple-700">
      <h3 class="text-lg text-purple-300 mb-3">Top Up User</h3>
      @if(session('success'))
        <div class="mb-3 p-2 bg-green-700 text-white rounded">{{ session('success') }}</div>
      @endif
      <form action="{{ route('admin.users.topup') }}" method="POST" class="space-y-3">
        @csrf
        <div>
          <label class="text-sm text-gray-300">Pilih Pengguna</label>
          <select name="user_id" class="w-full mt-1 p-2 bg-[#0d0820] rounded">
            @foreach($users as $u)
              <option value="{{ $u->id }}">{{ $u->name }} — Rp {{ number_format($u->saldo ?? 0) }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="text-sm text-gray-300">Jumlah (Rp)</label>
          <input type="number" name="amount" min="1" value="10000" class="w-full mt-1 p-2 bg-[#0d0820] rounded" />
        </div>

        <div>
          <button class="w-full bg-green-600 px-4 py-2 rounded">Tambahkan Saldo</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

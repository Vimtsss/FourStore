@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">
  <div class="bg-black/50 p-6 rounded border border-purple-700">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-xl text-purple-300">Detail Transaksi #{{ $transaksi->id }}</h2>
        <div class="text-sm text-gray-400">{{ $transaksi->created_at->format('d M Y - H:i') }} • {{ $transaksi->user->name ?? '—' }}</div>
      </div>
      <div>
        <span class="px-2 py-1 rounded text-sm font-medium @if($transaksi->status=='success') bg-green-700 text-green-100 @elseif($transaksi->status=='pending') bg-yellow-700 text-yellow-100 @else bg-red-700 text-red-100 @endif">{{ ucfirst($transaksi->status) }}</span>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-purple-300 text-left">
          <tr><th class="px-2 py-1">Game</th><th class="px-2 py-1">Qty</th><th class="px-2 py-1">Harga</th><th class="px-2 py-1">Subtotal</th></tr>
        </thead>
        <tbody>
          @foreach($transaksi->details as $d)
            <tr class="border-t border-purple-700/10">
              <td class="px-2 py-1">{{ $d->game->nama ?? 'Game dihapus' }}</td>
              <td class="px-2 py-1">{{ $d->qty }}</td>
              <td class="px-2 py-1">Rp {{ number_format($d->harga ?? 0) }}</td>
              <td class="px-2 py-1">Rp {{ number_format($d->subtotal ?? 0) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4 text-right">
      <div class="text-gray-300">Total:</div>
      <div class="text-xl font-bold">Rp {{ number_format($transaksi->total) }}</div>
    </div>

    <div class="mt-4">
      <a href="{{ route('transaksi.index') }}" class="bg-gray-700 px-4 py-2 rounded text-sm">Kembali ke Riwayat</a>
    </div>
  </div>
</div>
@endsection

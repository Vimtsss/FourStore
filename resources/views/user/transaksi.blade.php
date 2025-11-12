@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-6">Riwayat Transaksi</h2>
  @if($transaksis->isEmpty())
    <p class="text-gray-400">Belum ada transaksi.</p>
  @else
    @foreach($transaksis as $t)
      <div class="bg-black/40 p-4 rounded mb-4 border border-purple-700">
        <div class="flex justify-between">
          <div><strong>#{{ $t->id }}</strong><div class="text-sm text-gray-400">{{ $t->created_at->format('d M Y - H:i') }}</div></div>
          <div>
            <span class="@if($t->status=='success') text-green-300 @elseif($t->status=='pending') text-yellow-300 @else text-red-300 @endif">{{ ucfirst($t->status) }}</span>
          </div>
        </div>
        <table class="w-full mt-2 text-sm">
          <thead class="text-purple-300">
            <tr><th>Game</th><th>Qty</th><th>Subtotal</th></tr>
          </thead>
          <tbody>
            @foreach($t->details as $d)
              <tr><td>{{ $d->game->nama ?? 'Game dihapus' }}</td><td>{{ $d->qty }}</td><td>Rp {{ number_format($d->subtotal) }}</td></tr>
            @endforeach
          </tbody>
        </table>
        <div class="text-right mt-2">Total: <strong>Rp {{ number_format($t->total) }}</strong></div>
      </div>
    @endforeach
  @endif
</div>
@endsection

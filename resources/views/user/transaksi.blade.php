@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-6">Riwayat Transaksi</h2>
  @if($transaksi->isEmpty())
    <p class="text-gray-400">Belum ada transaksi.</p>
  @else
    <div class="space-y-4">
      @foreach($transaksi as $t)
        <div class="bg-black/50 p-4 rounded-md border border-purple-700/50 shadow-sm">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
              <div class="flex items-center gap-3">
                <strong class="text-lg">#{{ $t->id }}</strong>
                <div class="text-sm text-gray-400">{{ $t->created_at->format('d M Y - H:i') }}</div>
              </div>
              <div class="mt-2 text-sm text-gray-300">Total: <span class="font-semibold">Rp {{ number_format($t->total) }}</span></div>
            </div>
            <div class="mt-3 sm:mt-0 flex items-center gap-3">
              <span class="px-2 py-1 rounded text-sm font-medium @if($t->status=='success') bg-green-700 text-green-100 @elseif($t->status=='pending') bg-yellow-700 text-yellow-100 @else bg-red-700 text-red-100 @endif">{{ ucfirst($t->status) }}</span>
              @if(\Illuminate\Support\Facades\Route::has('transaksi.show'))
                <a href="{{ route('transaksi.show', $t->id) }}" class="text-sm bg-purple-600 px-3 py-1 rounded hover:opacity-90">Lihat Detail</a>
              @else
                <button class="text-sm bg-gray-700 px-3 py-1 rounded" disabled>Lihat Detail</button>
              @endif
            </div>
          </div>

          <div class="mt-3 overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="text-purple-300">
                <tr class="text-left"><th class="px-2 py-1">Game</th><th class="px-2 py-1">Qty</th><th class="px-2 py-1">Subtotal</th></tr>
              </thead>
              <tbody>
                @foreach($t->details as $d)
                  <tr class="border-t border-purple-700/10"><td class="px-2 py-1">{{ $d->game->nama ?? 'Game dihapus' }}</td><td class="px-2 py-1">{{ $d->qty }}</td><td class="px-2 py-1">Rp {{ number_format($d->subtotal) }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection

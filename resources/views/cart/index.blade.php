@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto">
  <h2 class="text-3xl text-purple-300 mb-6">Keranjang Anda</h2>

  @if(empty($cart) || count($cart) == 0)
    <div class="bg-black/40 p-8 rounded border border-purple-700 text-center">
      <h3 class="text-xl text-gray-200 mb-2">Keranjang Kosong</h3>
      <p class="text-gray-400 mb-6">Anda belum menambahkan game apa pun ke keranjang. Jelajahi koleksi kami dan temukan game favoritmu.</p>
      <a href="{{ route('games.index') }}" class="bg-purple-600 px-6 py-2 rounded">Lihat Game</a>
    </div>
  @else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Items list -->
      <div class="md:col-span-2 space-y-4">
        @foreach($cart as $id => $item)
        <div class="flex items-center gap-4 bg-black/40 p-4 rounded border border-purple-700/30">
          <div class="w-20 h-20 rounded-lg overflow-hidden bg-gradient-to-br from-purple-800 to-indigo-900 flex items-center justify-center text-xl font-semibold text-white">
            @php
              $img = $item['gambar'] ?? null;
              $src = null;
              if (!$img) {
                $src = asset('assets/images/game-placeholder.svg');
              } elseif (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://'])) {
                $src = $img;
              } else {
                // if stored in storage/app/public, use storage path
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($img)) {
                  $src = asset('storage/' . $img);
                } elseif (file_exists(public_path($img))) {
                  $src = asset($img);
                } else {
                  // try common folder
                  if (file_exists(public_path('storage/' . $img))) {
                    $src = asset('storage/' . $img);
                  } else {
                    $src = asset('assets/images/game-placeholder.svg');
                  }
                }
              }
            @endphp
            @if($src)
              <img src="{{ $src }}" alt="{{ $item['nama'] }}" class="w-full h-full object-cover" />
            @else
              {{ strtoupper(substr($item['nama'],0,1)) }}
            @endif
          </div>

          <div class="flex-1">
            <div class="flex items-start justify-between">
              <div>
                <div class="font-semibold">{{ $item['nama'] }}</div>
                <div class="text-sm text-gray-400 mt-1">Rp {{ number_format($item['harga']) }} • {{ $item['platform'] ?? 'PC' }}</div>
              </div>
              <div class="text-sm text-gray-300">Subtotal<br><span class="font-semibold">Rp {{ number_format($item['subtotal']) }}</span></div>
            </div>

            <div class="mt-3 flex items-center justify-between text-sm">
              <div class="flex items-center gap-3">
                <div class="text-gray-400">Qty:</div>
                <div class="px-3 py-1 bg-[#1a0b3a] rounded">{{ $item['qty'] }}</div>
              </div>
              <div class="flex items-center gap-3">
                <a href="{{ route('cart.remove',$id) }}" class="text-red-400 hover:underline">Hapus</a>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <!-- Summary -->
      <aside class="bg-black/50 p-4 rounded border border-purple-700/30">
        <h4 class="text-lg text-purple-300 mb-3">Ringkasan Pesanan</h4>
        <div class="flex justify-between text-sm text-gray-400 mb-2"><div>Subtotal</div><div>Rp {{ number_format($total) }}</div></div>
        @if(isset($discount) && $discount)
          <div class="flex justify-between text-sm text-green-300 mb-2"><div>Diskon</div><div>- Rp {{ number_format($discount) }}</div></div>
        @endif
        <div class="border-t border-purple-700/20 my-3"></div>
        <div class="flex justify-between items-center mb-4">
          <div class="text-gray-300">Total</div>
          <div class="text-xl font-bold">Rp {{ number_format($total) }}</div>
        </div>

        <a href="{{ route('cart.checkout') }}" class="block text-center bg-purple-600 px-4 py-2 rounded mb-2">Checkout</a>
        <a href="{{ route('games.index') }}" class="block text-center bg-gray-700 px-4 py-2 rounded text-sm">Lanjut Belanja</a>
      </aside>
    </div
  @endif

</div>
@endsection

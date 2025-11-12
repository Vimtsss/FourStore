@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto text-center text-green-300">
  <h2 class="text-2xl">✅ Transaksi Berhasil!</h2>
  <p>ID Transaksi: #{{ $transaksi->id }}</p>
  <a href="{{ route('games.index') }}" class="text-purple-300">Kembali ke Katalog</a>
</div>
@endsection

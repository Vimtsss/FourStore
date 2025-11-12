@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto">
  <h2 class="text-3xl text-purple-300 mb-6 text-center">Dashboard Admin</h2>
  <div class="grid grid-cols-4 gap-6">
    <div class="bg-purple-700/20 p-6 rounded text-center">Total Game<br><b>{{ $totalGames }}</b></div>
    <div class="bg-blue-700/20 p-6 rounded text-center">Total User<br><b>{{ $totalUsers }}</b></div>
    <div class="bg-indigo-700/20 p-6 rounded text-center">Transaksi<br><b>{{ $totalTransaksi }}</b></div>
    <div class="bg-green-700/20 p-6 rounded text-center">Pendapatan<br><b>Rp {{ number_format($totalPendapatan) }}</b></div>
  </div>
  <div class="mt-6 flex gap-4">
    <a href="{{ route('admin.games.index') }}" class="bg-purple-600 px-4 py-2 rounded">Kelola Game</a>
    <a href="{{ route('admin.transaksis.index') }}" class="bg-blue-600 px-4 py-2 rounded">Kelola Transaksi</a>
  </div>
</div>
@endsection

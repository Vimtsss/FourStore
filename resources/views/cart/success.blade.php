@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-black/50 p-6 rounded border border-green-700 shadow-md">
        <div class="flex items-center gap-4">
            <div class="text-4xl">✅</div>
            <div>
                <h2 class="text-2xl text-green-300">Pembayaran Berhasil</h2>
                <div class="text-sm text-gray-400">Terima kasih! Transaksi Anda telah berhasil diproses.</div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div class="bg-black/40 p-4 rounded border border-green-700/20">
                <div class="text-gray-300">ID Transaksi</div>
                <div class="font-semibold">#{{ $transaksi->id ?? '-' }}</div>
            </div>
            <div class="bg-black/40 p-4 rounded border border-green-700/20">
                <div class="text-gray-300">Total</div>
                <div class="font-semibold">Rp {{ number_format($transaksi->total ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="mt-4">
            <h3 class="text-sm text-gray-300 mb-2">Detail Item</h3>
            <div class="overflow-x-auto bg-black/40 p-3 rounded border border-purple-700">
                <table class="w-full text-sm">
                    <thead class="text-purple-300 text-left"><tr><th class="px-2 py-1">Game</th><th class="px-2 py-1">Qty</th><th class="px-2 py-1">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($transaksi->details ?? [] as $d)
                            <tr class="border-t border-purple-700/10"><td class="px-2 py-1">{{ $d->game->nama ?? 'Game dihapus' }}</td><td class="px-2 py-1">{{ $d->qty }}</td><td class="px-2 py-1">Rp {{ number_format($d->subtotal ?? 0) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('home') }}" class="bg-purple-600 px-4 py-2 rounded">Kembali ke Beranda</a>
            <a href="{{ route('transaksi.index') }}" class="bg-gray-700 px-4 py-2 rounded">Lihat Riwayat</a>
        </div>
    </div>
</div>
@endsection
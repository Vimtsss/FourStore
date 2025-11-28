@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Kelola Transaksi</h2>
  <div class="overflow-x-auto bg-black/40 rounded border border-purple-700 p-3">
    <table class="w-full text-sm table-auto">
      <thead class="text-left text-purple-300">
        <tr>
          <th class="px-3 py-2">#</th>
          <th class="px-3 py-2">User</th>
          <th class="px-3 py-2">Total</th>
          <th class="px-3 py-2">Status</th>
          <th class="px-3 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($transaksis as $t)
        <tr class="border-t border-purple-700/20 hover:bg-white/3">
          <td class="px-3 py-2">{{ $loop->iteration }}</td>
          <td class="px-3 py-2">{{ $t->user->name ?? '-' }}</td>
          <td class="px-3 py-2">Rp {{ number_format($t->total) }}</td>
          <td class="px-3 py-2">
            <span class="px-2 py-1 rounded text-xs font-medium @if($t->status=='success') bg-green-700 text-green-100 @elseif($t->status=='pending') bg-yellow-700 text-yellow-100 @else bg-red-700 text-red-100 @endif">{{ ucfirst($t->status) }}</span>
          </td>
          <td class="px-3 py-2">
            <form action="{{ route('admin.transaksis.updateStatus', $t->id) }}" method="POST" class="flex items-center gap-2">
              @csrf
              <select name="status" class="px-2 py-1 bg-[#1a0b3a] rounded text-sm">
                <option value="pending" @selected($t->status=='pending')>Pending</option>
                <option value="success" @selected($t->status=='success')>Success</option>
                <option value="failed" @selected($t->status=='failed')>Failed</option>
              </select>
              <button class="bg-purple-600 px-3 py-1 rounded text-sm">Update</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-4">{{ $transaksis->links('pagination::tailwind') }}</div>
</div>
@endsection

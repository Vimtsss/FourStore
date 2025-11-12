@extends('layouts.app')
@section('content')
<div class="max-w-6xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Kelola Transaksi</h2>
  <table class="w-full text-sm">
    <thead class="text-purple-300"><tr><th>#</th><th>User</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($transaksis as $t)
      <tr class="border-t border-purple-700/20">
        <td>{{ $loop->iteration }}</td>
        <td>{{ $t->user->name }}</td>
        <td>Rp {{ number_format($t->total) }}</td>
        <td>{{ ucfirst($t->status) }}</td>
        <td>
          <form action="{{ route('admin.transaksis.updateStatus', $t->id) }}" method="POST">
            @csrf
            <select name="status" class="p-1 bg-[#1a0b3a] rounded">
              <option value="pending" @selected($t->status=='pending')>Pending</option>
              <option value="success" @selected($t->status=='success')>Success</option>
              <option value="failed" @selected($t->status=='failed')>Failed</option>
            </select>
            <button class="bg-purple-600 p-1 rounded ml-2">Update</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div class="mt-4">{{ $transaksis->links('pagination::tailwind') }}</div>
</div>
@endsection

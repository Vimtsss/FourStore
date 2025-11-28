@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">
  <h2 class="text-2xl text-purple-300 mb-4">Pengaturan Pembayaran</h2>

  @if(session('success'))
    <div class="mb-4 p-3 bg-green-700 text-white rounded">{{ session('success') }}</div>
  @endif

  <form action="{{ route('admin.payment.update') }}" method="POST" enctype="multipart/form-data" class="bg-black/40 p-4 rounded border border-purple-700">
    @csrf
    <div class="mb-4">
      <label class="block text-sm text-gray-300">Link WhatsApp (WA)</label>
      <input type="text" name="wa_link" value="{{ old('wa_link', $wa) }}" class="w-full mt-1 px-3 py-2 bg-[#0d0820] rounded" placeholder="https://wa.me/628... or https://api.whatsapp.com/send?phone=...">
    </div>

    <div class="mb-4">
      <label class="block text-sm text-gray-300">QRIS (barcode)</label>
      @if($qris)
        <div class="mb-2">
          <img src="{{ asset('storage/' . $qris) }}" alt="QRIS" class="h-40 object-contain border rounded" />
        </div>
      @endif
      <input type="file" name="qris_image" accept="image/*" class="text-sm text-gray-300" />
    </div>

    <div>
      <button class="bg-purple-600 px-4 py-2 rounded">Simpan</button>
    </div>
  </form>
</div>
@endsection

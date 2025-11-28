@extends('layouts.app')
@section('content')
<div style="max-width:420px;margin:auto;background:rgba(20,0,40,0.8);padding:2rem;border-radius:10px;box-shadow:0 0 20px #7b42f6;">
  <h2 class="text-2xl text-purple-300 mb-4 text-center">Daftar FourStore</h2>
  <form action="{{ route('register.post') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nama Lengkap" required class="w-full mb-3 p-3 rounded bg-[#1a0030]">
    <input type="email" name="email" placeholder="Surel" required class="w-full mb-3 p-3 rounded bg-[#1a0030]">
    <input type="password" name="password" placeholder="Kata Sandi" required class="w-full mb-3 p-3 rounded bg-[#1a0030]">
    <input type="password" name="password_confirmation" placeholder="Konfirmasi Kata Sandi" required class="w-full mb-4 p-3 rounded bg-[#1a0030]">
    <button class="w-full bg-gradient-to-r from-purple-600 to-indigo-700 p-3 rounded">Daftar</button>
  </form>
</div>
@endsection

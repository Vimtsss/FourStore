<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','FourStore')</title>
  <link rel="stylesheet" href="{{ asset('assets/css/loading.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Orbitron:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-black via-indigo-950 to-purple-900 min-h-screen text-white font-sans">
  @include('components.loading')

  <nav class="bg-black/40 backdrop-blur-md border-b border-purple-700 sticky top-0 z-50">
    <div class="max-w-6xl mx-auto w-full p-4 flex justify-between items-center">
      <div class="flex items-center space-x-4">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-purple-400 flex items-center gap-3">🎮 <span class="brand">FourStore</span></a>
      </div>

      <div class="flex items-center space-x-5">
        <a href="{{ route('games.index') }}" class="nav-link">Game</a>
      @auth
        <a href="{{ route('cart.index') }}" class="hover:text-purple-300">Keranjang</a>
        <a href="{{ route('transaksi.index') }}" class="hover:text-purple-300">Riwayat</a>
        @if(Auth::user()->role === 'admin')
          <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-300">Dashboard</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="inline">
          @csrf
          <button class="hover:text-red-400">Logout</button>
        </form>
        <div class="ml-4 text-purple-300">💵 Rp {{ number_format(Auth::user()->saldo ?? 0,0,',','.') }}</div>
      @else
        <a href="{{ route('login') }}" class="hover:text-purple-300">Login</a>
      @endauth

      {{-- session notif --}}
      @if(session('notif'))
      @php $notif = session('notif'); @endphp
      <div class="relative group ml-4">
        <button class="relative">
          <span class="text-xl">🔔</span>
          <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>
        <div class="absolute hidden group-hover:block bg-gray-800 text-white p-3 rounded-xl shadow-lg right-0 w-64 z-50">
          <p class="{{ $notif['type']=='success' ? 'text-green-400' : 'text-red-400' }} font-semibold">
            {{ ucfirst($notif['type']) }}
          </p>
          <p class="text-sm">{{ $notif['message'] }}</p>
        </div>
      </div>
      <script>setTimeout(()=>document.querySelector('.group')?.remove(),4000);</script>
      @endif
      </div>
    </div>
  </nav>

  <main class="p-6 max-w-6xl mx-auto">
    @yield('content')
  </main>

  <footer class="bg-black/30 border-t border-purple-800 py-6 text-center text-sm text-gray-400 mt-8">
    <div class="max-w-6xl mx-auto px-6">
      © {{ date('Y') }} FourStore — Built with passion for gamers.
    </div>
  </footer>

<script src="{{ asset('assets/css/js/loading.js') }}" defer></script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','FourStore')</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Orbitron:wght@400;600&display=swap" rel="stylesheet">

  <!-- Tailwind CDN (fast dev) + local overrides -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    /* Extend Tailwind color palette to match project theme */
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'neon-purple': '#7f5af0',
            'neon-cyan': '#00b4d8',
            'soft-white': '#e0e0ff',
            'card-navy': '#111122',
            'deep-night': '#0d0d1a'
          }
        }
      }
    }
  </script>

  <link rel="stylesheet" href="{{ asset('assets/css/loading.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="bg-gradient-to-br from-black via-indigo-950 to-purple-900 min-h-screen text-white font-sans flex flex-col">
  @include('components.loading')

  <nav class="bg-black/40 backdrop-blur-md border-b border-purple-700 sticky top-0 z-50">
    <div class="max-w-6xl mx-auto w-full p-4 flex justify-between items-center">
      <div class="flex items-center space-x-4">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-purple-400 flex items-center gap-3">🎮 <span class="brand">FourStore</span></a>
      </div>

      <div class="flex items-center space-x-5">
        <a href="{{ route('home') }}" class="nav-link px-2 py-1 rounded hover:bg-white/5">Beranda</a>
        <a href="{{ route('games.index') }}" class="nav-link px-2 py-1 rounded hover:bg-white/5">Gim</a>
      @auth
        @php $user = Auth::user(); $isAdmin = ($user->is_admin ?? false) || ($user->role === 'admin'); @endphp
        <a href="{{ route('cart.index') }}" class="px-2 py-1 rounded hover:bg-white/5">Keranjang</a>
        <a href="{{ route('transaksi.index') }}" class="px-2 py-1 rounded hover:bg-white/5">Riwayat</a>

        @if(!$isAdmin)
          <a href="{{ route('topup') }}" class="bg-green-600 text-black px-3 py-1 rounded font-semibold hover:opacity-90">Top Up</a>
        @endif

        @if($isAdmin)
          <a href="{{ route('admin.dashboard') }}" class="px-2 py-1 rounded hover:bg-white/5">Dasbor</a>
          <a href="{{ route('admin.payment.edit') }}" class="px-2 py-1 rounded hover:bg-white/5">Pengaturan Pembayaran</a>
        @endif

        <div class="ml-4 flex items-center gap-3">
          <div class="text-purple-300">💵 Rp {{ number_format($user->saldo ?? 0,0,',','.') }}</div>
          <div class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-full bg-purple-700 flex items-center justify-center font-semibold">{{ strtoupper(substr($user->name,0,1) ?: 'U') }}</div>
            <div class="text-sm">
              <div class="font-medium">{{ $user->name }}</div>
              <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button class="text-xs text-gray-300 hover:text-red-400">Keluar</button>
              </form>
            </div>
          </div>
        </div>
      @else
        <a href="{{ route('login') }}" class="px-3 py-1 rounded bg-purple-700 hover:opacity-95">Masuk</a>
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

  <main class="p-6 max-w-6xl mx-auto flex-grow">
    @yield('content')
  </main>

  <footer class="bg-black/30 border-t border-purple-800 py-6 text-center text-sm text-gray-400 mt-auto">
    <div class="max-w-6xl mx-auto px-6">
      © {{ date('Y') }} FourStore — Built with passion for gamers.
    </div>
  </footer>

<script src="{{ asset('assets/css/js/loading.js') }}" defer></script>
</body>
</html>
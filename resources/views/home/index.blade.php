@extends('layouts.app')

@section('title', 'FourStore — Home')

@section('content')

  {{-- Hero compact for home/index --}}
  <section class="py-16 lg:py-0 lg:min-h-screen flex items-center">
    <div class="max-w-6xl mx-auto px-6 lg:flex lg:items-center lg:gap-12">
      <div class="lg:flex-1 text-center lg:text-left">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-3 text-neon-purple">Selamat Datang di FourStore</h1>
        <p class="text-lg md:text-xl text-muted mb-6">Tempat terbaik untuk membeli game digital favoritmu 🎮 — kurasi mingguan, diskon eksklusif, dan komunitas aktif.</p>
        <div class="space-x-4">
          <a href="{{ route('games.index') }}" class="btn-primary inline-block">Lihat Katalog Game</a>
          @guest
            <a href="{{ route('login') }}" class="nav-link inline-block">Masuk</a>
          @endguest
        </div>
      </div>

      <div class="mt-8 lg:mt-0 lg:w-1/2">
        <div class="main-card p-6 float-animate">
          <div class="w-full h-56 lg:h-72 bg-card-navy rounded-lg overflow-hidden flex items-center justify-center relative pulse-glow">
            {{-- game-themed hero illustration --}}
            <svg class="w-full h-full" viewBox="0 0 600 400" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <linearGradient id="heroGrad" x1="0" x2="1" y1="0" y2="1">
                  <stop offset="0%" stop-color="#7f5af0"/>
                  <stop offset="100%" stop-color="#00b4d8"/>
                </linearGradient>
                <filter id="glow">
                  <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                  <feMerge>
                    <feMergeNode in="coloredBlur"/>
                    <feMergeNode in="SourceGraphic"/>
                  </feMerge>
                </filter>
              </defs>
              {{-- background gradient circle --}}
              <circle cx="300" cy="200" r="180" fill="url(#heroGrad)" opacity="0.08" />
              {{-- controller outline --}}
              <rect x="150" y="130" width="300" height="140" rx="20" fill="none" stroke="#7f5af0" stroke-width="3" opacity="0.6"/>
              {{-- left button --}}
              <circle cx="220" cy="170" r="18" fill="none" stroke="#00b4d8" stroke-width="2.5" opacity="0.8" filter="url(#glow)"/>
              <circle cx="220" cy="170" r="12" fill="#00b4d8" opacity="0.3"/>
              {{-- right button --}}
              <circle cx="380" cy="170" r="18" fill="none" stroke="#7f5af0" stroke-width="2.5" opacity="0.8" filter="url(#glow)"/>
              <circle cx="380" cy="170" r="12" fill="#7f5af0" opacity="0.3"/>
              {{-- center buttons --}}
              <rect x="280" y="185" width="40" height="15" rx="4" fill="#7f5af0" opacity="0.5"/>
              <rect x="280" y="210" width="40" height="15" rx="4" fill="#00b4d8" opacity="0.5"/>
              {{-- center screen --}}
              <rect x="200" y="240" width="200" height="20" rx="4" fill="url(#heroGrad)" opacity="0.4"/>
              {{-- text --}}
              <text x="300" y="80" text-anchor="middle" fill="#e0e0ff" font-size="32" font-weight="bold" font-family="Orbitron, sans-serif">PLAY</text>
              <text x="300" y="330" text-anchor="middle" fill="#e0e0ff" font-size="14" font-family="Inter, sans-serif" opacity="0.7">Gaming Marketplace</text>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Game grid --}}
  <section class="py-8">
    <div class="max-w-6xl mx-auto px-6">
      <h2 class="text-2xl font-bold mb-6 text-center text-neon-purple glow-text">Game Populer</h2>

      @if($games->isEmpty())
        <div class="main-card text-center py-12">
          <p class="text-muted">Belum ada game untuk ditampilkan. Kunjungi kembali nanti.</p>
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
          @foreach($games as $game)
            <div class="main-card game-card rounded-2xl overflow-hidden relative">
              {{-- simple numeric top picks badge: show only rank #1 and #2 if present in $topInfo --}}
              @php $info = $topInfo[$game->id] ?? null; @endphp
              @if($info)
                @php $rank = $info['rank']; $qty = $info['qty']; @endphp
                @if($rank <= 2)
                  <div class="absolute top-3 right-3 z-10" title="Terjual: {{ number_format($qty) }}">
                    @if($rank == 1)
                      <div class="w-10 h-10 rounded-full flex items-center justify-center shadow-lg text-white font-semibold transform transition-transform duration-200 hover:scale-105" style="background: linear-gradient(135deg,#FFD54A,#FFB300);">
                        #1👑
                      </div>
                    @else
                      <div class="w-9 h-9 rounded-full flex items-center justify-center shadow-sm text-white font-semibold transform transition-transform duration-200 hover:scale-105" style="background: linear-gradient(135deg,#9CA3AF,#6B7280);">
                        #2🥈
                      </div>
                    @endif
                  </div>
                @endif
              @endif
              
              <div class="w-full h-48 bg-car              php artisan view:clear; php artisan cache:cleard-navy overflow-hidden relative">
                <img src="{{ asset('storage/'.$game->gambar) }}" alt="{{ $game->nama }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
              </div>
              <div class="p-4">
                <h3 class="text-lg font-semibold mb-1 text-soft-white">{{ $game->nama }}</h3>
                <p class="text-sm text-muted">{{ Str::limit($game->deskripsi ?? 'Tidak ada deskripsi', 80) }}</p>
                <div class="mt-4 flex items-center justify-between">
                  <div class="font-bold text-neon-cyan">Rp{{ number_format($game->harga,0,',','.') }}</div>
                  <a href="{{ route('games.show', $game->id) }}" class="btn-primary px-3 py-2 text-sm">Detail</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- featured section --}}
  <section class="py-16 mt-8">
    <div class="max-w-6xl mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="main-card text-center p-6 pulse-glow rounded-2xl">
          <div class="text-4xl mb-2">⚡</div>
          <h3 class="text-xl font-bold text-neon-purple mb-2">Diskon kilat</h3>
          <p class="text-sm text-muted">Diskon hingga 70% setiap hari jumat.</p>
        </div>
        <div class="main-card text-center p-6 pulse-glow rounded-2xl">
          <div class="text-4xl mb-2">👥</div>
          <h3 class="text-xl font-bold text-neon-cyan mb-2">pilihan komunitas</h3>
          <p class="text-sm text-muted">Game favorit yang dipilih oleh pemain.</p>
        </div>
        <div class="main-card text-center p-6 pulse-glow rounded-2xl">
          <div class="text-4xl mb-2">🎁</div>
          <h3 class="text-xl font-bold text-neon-purple mb-2">hadiah</h3>
          <p class="text-sm text-muted">Dapatkan poin setiap pembelian.</p>
        </div>
      </div>
    </div>
  </section>

@endsection

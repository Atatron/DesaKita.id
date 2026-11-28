@php
  $vn = \App\Models\Setting::get('village_name', 'Desa Marga Mulya');
  $nav = [['home','🏠','Beranda'],['profil','🏛️','Profil'],['infografis','📊','Infografis'],['pemerintahan','🧾','Pemerintahan'],['berita','📰','Informasi'],['galpot','🏞️','Galpot'],['pelayanan','📨','Pelayanan'],['kontak','☎️','Kontak']];
  $alert = \App\Models\Setting::get('alert_active') === '1';
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Beranda') — {{ $vn }} | DesaKita</title>
  <meta name="description" content="@yield('desc', 'Portal informasi dan pelayanan '.$vn)">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('head')
</head>
<body>
@if($alert)
  <div class="alert-bar">🚨 <b>SIAGA BENCANA</b> — {{ \App\Models\Setting::get('alert_message') }}</div>
@endif
<header class="top"><div class="wrap in">
  <a class="brand" href="{{ route('home') }}"><span class="logo">🌿</span> DesaKita<small class="muted" style="font-weight:500">.id</small></a>
  <nav class="main">
    @foreach(array_slice($nav,1) as [$r,$i,$l])
      <a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'on' : '' }}">{{ $l }}</a>
    @endforeach
    @auth @if(auth()->user()->isWarga()) <a href="{{ route('pelayanan') }}">👤 {{ \Illuminate\Support\Str::words(auth()->user()->name,1,'') }}</a> @endif @else <a href="{{ route('login') }}" class="on">Masuk</a> @endauth
  </nav>
</div></header>

<main>@yield('content')</main>

<footer><div class="wrap cols">
  <div><h4>🌿 {{ $vn }}</h4><p class="small">{{ \App\Models\Setting::get('tagline') }}</p>
    <p class="small">{{ \App\Models\Setting::get('address') }}</p></div>
  <div><h4>Menu</h4>@foreach(array_slice($nav,1) as [$r,$i,$l])<div><a href="{{ route($r) }}">{{ $l }}</a></div>@endforeach</div>
  <div><h4>Kontak</h4><div class="small">☎ {{ \App\Models\Setting::get('phone') }}<br>✉ {{ \App\Models\Setting::get('email') }}<br>🕘 {{ \App\Models\Setting::get('office_hours') }}</div>
    <p class="small"><a href="{{ route('admin.login') }}">Masuk Perangkat Desa</a></p></div>
</div>
<div class="wrap small center" style="margin-top:24px;opacity:.7">© {{ date('Y') }} Pemerintah {{ $vn }} · DesaKita.id</div></footer>

<nav class="tabbar">
  @foreach([['home','🏠','Beranda'],['infografis','📊','Infografis'],['berita','📰','Informasi'],['galpot','🏞️','Galpot'],['pelayanan','📨','Layanan']] as [$r,$i,$l])
    <a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'on' : '' }}"><span>{{ $i }}</span>{{ $l }}</a>
  @endforeach
</nav>

<button id="deka-btn" aria-label="Si Deka, asisten virtual">🤖</button>
<div id="deka" role="dialog" aria-label="Si Deka">
  <header><span>🤖 Si Deka · Asisten Desa</span><button style="background:none;border:0;color:#fff;font-size:1.2rem;cursor:pointer" id="deka-x">✕</button></header>
  <div class="log" id="deka-log">
    <div class="msg bot">Halo! Saya Si Deka. Tanyakan soal layanan, surat, pengaduan, atau kabar desa.
      <div class="chips"><button>Cara mengurus surat</button><button>Jam pelayanan</button><button>Agenda terdekat</button><button>Berita terbaru</button></div></div>
  </div>
  <form id="deka-form"><input type="text" id="deka-q" placeholder="Ketik pertanyaan…" autocomplete="off" maxlength="200"><button class="btn sm">Kirim</button></form>
</div>
<script>window.DEKA_URL="{{ route('deka') }}";window.CSRF="{{ csrf_token() }}";</script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>

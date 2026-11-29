@php
  $vn = \App\Models\Setting::get('village_name', 'Desa Marga Mulya');
  $nav = [['home','','Beranda'],['profil','','Profil'],['infografis','','Infografis'],['pemerintahan','','Pemerintahan'],['berita','','Informasi'],['galpot','','Galpot'],['pelayanan','','Pelayanan'],['kontak','','Kontak']];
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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}"><link rel="stylesheet" href="{{ asset('css/dk/tokens.css') }}"><link rel="stylesheet" href="{{ asset('css/dk/bundle.css') }}"><link rel="stylesheet" href="{{ asset('css/motion.css') }}">
  @stack('head')
</head>
<body>
@if($alert)
  <div class="alert-bar"><b>SIAGA BENCANA</b> — {{ \App\Models\Setting::get('alert_message') }}</div>
@endif
<header class="top"><div class="wrap in">
  <a class="brand" href="{{ route('home') }}"><img src="{{ asset('img/logo-white.png') }}" alt="DesaKita"></a>
  <nav class="main">
    @foreach(array_slice($nav,1) as [$r,$i,$l])
      <a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'on' : '' }}">{{ $l }}</a>
    @endforeach
    @auth @if(auth()->user()->isWarga()) <a href="{{ route('pelayanan') }}">{{ \Illuminate\Support\Str::words(auth()->user()->name,1,'') }}</a> @endif @else <a href="{{ route('login') }}" class="on">Masuk</a> @endauth
  </nav>
</div></header>

@unless(request()->routeIs('home') || View::hasSection('ownhead'))
<div class="wrap mbar"><a class="pill" href="{{ route('home') }}">‹ Beranda</a></div>
@endunless
<main>@yield('content')</main>

<footer><div class="wrap cols">
  <div><h4>{{ $vn }}</h4><p class="small">{{ \App\Models\Setting::get('tagline') }}</p>
    <p class="small">{{ \App\Models\Setting::get('address') }}</p></div>
  <div><h4>Menu</h4>@foreach(array_slice($nav,1) as [$r,$i,$l])<div><a href="{{ route($r) }}">{{ $l }}</a></div>@endforeach</div>
  <div><h4>Kontak</h4><div class="small">{{ \App\Models\Setting::get('phone') }}<br>✉ {{ \App\Models\Setting::get('email') }}<br>{{ \App\Models\Setting::get('office_hours') }}</div>
    <p class="small"><a href="{{ route('admin.login') }}">Masuk Perangkat Desa</a></p></div>
</div>
<div class="wrap small center" style="margin-top:24px;opacity:.7">© {{ date('Y') }} Pemerintah {{ $vn }} · DesaKita.id</div></footer>



<button id="deka-btn" aria-label="Si Deka, asisten virtual"><img src="{{ asset('img/si-deka.png') }}" alt="Si Deka" width="48" height="48"></button>
<div id="deka" role="dialog" aria-label="Si Deka">
  <header><span class="deka-ttl"><img src="{{ asset('img/si-deka.png') }}" alt="" width="30" height="30">Si Deka · Asisten Desa</span><button style="background:none;border:0;color:#fff;font-size:1.2rem;cursor:pointer" id="deka-x">✕</button></header>
  <div class="log" id="deka-log">
    <div class="msg bot">Halo! Saya Si Deka. Tanyakan soal layanan, surat, pengaduan, atau kabar desa.
      <div class="chips"><button>Cara mengurus surat</button><button>Jam pelayanan</button><button>Agenda terdekat</button><button>Berita terbaru</button></div></div>
  </div>
  <form id="deka-form"><input type="text" id="deka-q" placeholder="Ketik pertanyaan…" autocomplete="off" maxlength="200"><button class="btn sm">Kirim</button></form>
</div>
<script>window.DEKA_URL="{{ route('deka') }}";window.CSRF="{{ csrf_token() }}";</script>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/motion.js') }}" defer></script>
<script src="{{ asset('js/tour.js') }}" defer></script>
@stack('scripts')
</body>
</html>

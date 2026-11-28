@extends('layouts.app')
@section('title','Beranda')
@section('content')
@php $S = fn($k,$d=null) => \App\Models\Setting::get($k,$d); @endphp
<div id="welcome">
  <div class="big">🌿</div>
  <h1>DesaKita</h1>
  <p>{{ $S('village_name') }} · {{ $S('regency') }}</p>
  <button class="swipe" type="button">▲<span>Geser ke atas untuk masuk</span></button>
</div>

<section class="hero"><div class="wrap">
  <span class="badge amber">{{ $S('normal_status') }}</span>
  <h1 style="margin-top:14px">Selamat datang di<br>{{ $S('village_name') }}</h1>
  <p>{{ $S('hero_text') }}</p>
</div></section>

<div class="wrap">
  <div class="bento">
    <a class="tile t1" href="{{ route('infografis') }}"><span class="ic">📊</span><div><h3>Infografis</h3><p>Profil wilayah, pekerjaan, SDGs & peta desa</p></div></a>
    <a class="tile t2" href="{{ route('pemerintahan') }}"><span class="ic">🏛️</span><div><h3>Pemerintahan</h3><p>Aparatur, APBDes & data bansos</p></div></a>
    <a class="tile t3" href="{{ route('berita') }}"><span class="ic">📰</span><div><h3>Berita Desa</h3><p>Kabar, info bencana & agenda</p></div></a>
    <a class="tile t4" href="{{ route('galpot') }}"><span class="ic">🏞️</span><div><h3>Galpot</h3><p>Wisata, UMKM & info tani</p></div></a>
    <a class="tile t5" href="{{ route('pelayanan') }}"><span class="ic">📨</span><div><h3>Pelayanan</h3><p>E-surat & pengaduan warga</p></div></a>
  </div>

  <section class="sect">
    <div class="grid g4 keep">
      @foreach($quick as $s)
        <div class="card stat"><b>{{ number_format($s->value,0,',','.') }}</b><span>{{ $s->label }}{{ $s->unit ? ' ('.$s->unit.')' : '' }}</span></div>
      @endforeach
    </div>
  </section>

  <section class="sect" style="padding-top:0">
    <div class="head"><h2>Kabar Terbaru</h2><a href="{{ route('berita') }}">Lihat semua →</a></div>
    <div class="grid g3">
      @foreach($latestNews as $n)
        <a class="card" href="{{ route('berita',$n->slug) }}" style="color:inherit;text-decoration:none">
          <div class="thumb">@if($n->image)<img src="{{ asset('storage/'.$n->image) }}" alt="">@else 📰 @endif</div>
          <span class="badge {{ $n->category==='bencana'?'red':'' }}">{{ ucfirst($n->category) }}</span>
          <h3 style="margin-top:8px;font-size:1.05rem">{{ $n->title }}</h3>
          <p class="muted small">{{ $n->published_at?->translatedFormat('d F Y') }}</p>
        </a>
      @endforeach
    </div>
  </section>

  <section class="sect" style="padding-top:0">
    <div class="grid g2">
      <div class="card"><h3>📅 Agenda Terdekat</h3>
        @forelse($nextEvents as $e)
          <div class="row-between" style="padding:8px 0;border-bottom:1px solid var(--line)"><div><b>{{ $e->title }}</b><div class="muted small">{{ $e->location }} {{ $e->time ? '· '.$e->time : '' }}</div></div><span class="badge">{{ $e->event_date->translatedFormat('d M') }}</span></div>
        @empty <p class="muted">Belum ada agenda.</p> @endforelse
      </div>
      <div class="card" style="background:var(--g1);color:#fff"><h3>🤖 Tanya Si Deka</h3><p>Asisten virtual desa siap membantu 24 jam: panduan surat, jam pelayanan, hingga agenda desa.</p>
        <button class="btn amber" onclick="document.getElementById('deka-btn').click()">Mulai bertanya</button></div>
    </div>
  </section>
</div>
@endsection

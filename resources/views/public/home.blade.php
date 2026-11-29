@extends('layouts.app')
@section('title','Beranda')
@section('content')
@php
  $S = fn($k,$d=null) => \App\Models\Setting::get($k,$d);
  $u = auth()->user();
  $hour = now()->hour; $greet = $hour<11 ? 'Selamat Pagi' : ($hour<15 ? 'Selamat Siang' : ($hour<18 ? 'Selamat Sore' : 'Selamat Malam'));
  $first = $u ? \Illuminate\Support\Str::words($u->name,1,'') : null;
  $tiles = [['infografis','Infografis','Detail keterangan wilayah dan profil','map'],['pemerintahan','Pemerintahan','Struktur pemerintahan dan penerapan dana','person'],['berita','Berita Desa','Berita terkini','news'],['galpot','Galpot','Galeri potensi wisata dan UMKM','trend']];
@endphp
<div id="welcome">
  <img class="lg" src="{{ asset('img/logo-white.png') }}" alt="DesaKita">
  <h1>Halo, Selamat Datang {{ $first ? 'Kembali '.$first : '' }}</h1>
  <p>Mari Jelajahi {{ $S('village_name') }}!</p>
  <div class="goslide" role="button" aria-label="Geser ke atas"><i>Go</i></div>
</div>

<div class="shell">
  <div class="home-top">
    <img src="{{ asset('img/mark.png') }}" alt="" style="filter:brightness(0) invert(1)">
    <div class="hi"><b>{{ $greet }}</b><span>{{ $u && $u->isWarga() ? 'Warga '.$u->name : 'Warga '.$S('village_name') }}</span></div>
    <a class="av" href="{{ route('pelayanan') }}" title="{{ $u ? 'Akun saya' : 'Masuk' }}">{{ $u ? mb_substr($u->name,0,1) : '' }}@unless($u)@include('partials.aicon',['n'=>'person'])@endunless</a>
  </div>

  <div class="wx">
    <div class="loc"><span class="pin">@include('partials.icon',['n'=>'pin'])</span><div><b>{{ $S('village_name') }}, {{ str_replace('Kabupaten ','',$S('regency')) }}</b><small>● {{ $S('office_hours') }}</small></div></div>
    <div class="c" style="grid-row:span 1"></div>
    <div class="t">{{ $S('weather_temp','24') }}°C</div>
    <div class="c"><b>{{ $S('weather_condition') }} · {{ $S('normal_status') }}</b>{{ now()->translatedFormat('F d, Y | H.i') }}</div>
  </div>

  <div class="bento2">
    @foreach($tiles as [$r,$t,$d,$i])
      <a class="tl" href="{{ route($r) }}"><div><h3>{{ $t }}</h3><p>{{ $d }}</p></div><div class="ic">@include('partials.icon',['n'=>$i])</div><div class="go"><span>Kunjungi</span><b><svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></b></div></a>
    @endforeach
    <a class="tl wide" href="{{ route('pelayanan') }}"><div><h3>Pelayanan</h3><p>Pengaduan dan berbagai pelayanan masyarakat</p></div><div class="ic">@include('partials.icon',['n'=>'phone'])</div><div class="go"><span>Kunjungi</span><b><svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></b></div></a>
  </div>

  <div class="sec-t"><h2>Kabar Terbaru</h2><a href="{{ route('berita') }}">Lihat semua →</a></div>
  <div class="grid g3">
    @foreach($latestNews as $n)
      <a class="news-card" href="{{ route('berita',$n->slug) }}"><div class="th">@if($n->image)<img src="{{ media_url($n->image) }}" alt="">@endif</div><div><small>{{ $n->category }}</small><b>{{ $n->title }}</b></div></a>
    @endforeach
  </div>

  <div class="sec-t"><h2>Agenda Terdekat</h2><a href="{{ route('berita') }}">Kalender →</a></div>
  <div class="card">
    @forelse($nextEvents as $e)
      <div class="row-between" style="padding:10px 0;border-bottom:1px solid var(--line)"><div><b>{{ $e->title }}</b><div class="muted small">{{ $e->location }} {{ $e->time ? '· '.$e->time : '' }}</div>@if($e->contact_person)<div class="muted small">Kontak: {{ $e->contact_person }}</div>@endif</div><span class="badge">{{ $e->event_date->translatedFormat('d M') }}</span></div>
    @empty <p class="muted">Belum ada agenda.</p> @endforelse
  </div>
  <p class="center muted small" style="margin-top:26px">{{ $S('tagline') }}</p>
</div>
@endsection

@extends('layouts.app')
@section('title', $judul)
@section('content')
<div class="wrap" style="min-height:52vh;display:grid;place-items:center;text-align:center">
  <div class="dk-glass" style="padding:40px 28px;max-width:560px;border-radius:28px">
    <img src="{{ asset('img/si-deka.png') }}" alt="Si Deka" width="88" style="margin-bottom:10px">
    <div style="color:var(--lime);font-size:clamp(48px,8vw,88px);line-height:1;font-weight:500">{{ $kode }}</div>
    <h1 style="font-size:clamp(1.3rem,3vw,1.8rem);margin:10px 0 6px">{{ $judul }}</h1>
    <p class="muted">{{ $pesan }}</p>
    <p style="margin-top:20px"><a class="btn" href="{{ url('/') }}">Kembali ke Beranda</a></p>
  </div>
</div>
@endsection

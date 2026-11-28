@extends('layouts.app')
@section('title','Kontak')
@section('content')
@php $S = fn($k,$d=null) => \App\Models\Setting::get($k,$d); @endphp
<div class="page-head"><div class="wrap"><h1>Hubungi Kami</h1><p>Sampaikan pertanyaan, saran, atau informasi kepada Pemerintah {{ $S('village_name') }}.</p></div></div>
<div class="wrap"><div class="grid g2">
  <div class="card"><h3>Kirim Pesan</h3>
    @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
    <form method="post" action="{{ route('kontak.kirim') }}">@csrf
      <label>Nama</label><input type="text" name="name" value="{{ old('name') }}" required>@error('name')<div class="err">{{ $message }}</div>@enderror
      <label>Email (opsional)</label><input type="email" name="email" value="{{ old('email') }}">
      <label>Subjek</label><input type="text" name="subject" value="{{ old('subject') }}">
      <label>Pesan</label><textarea name="message" rows="5" required>{{ old('message') }}</textarea>@error('message')<div class="err">{{ $message }}</div>@enderror
      <p><button class="btn">Kirim pesan</button></p>
    </form></div>
  <div>
    <div class="card"><h3>Kantor Desa</h3><p>📍 {{ $S('address') }}</p><p>☎ {{ $S('phone') }}<br>💬 WhatsApp {{ $S('whatsapp') }}<br>✉ {{ $S('email') }}</p><p>🕘 {{ $S('office_hours') }}</p>
      <p class="small">@if($S('instagram'))Instagram: {{ $S('instagram') }} @endif @if($S('youtube'))· YouTube: {{ $S('youtube') }}@endif</p></div>
    <div class="card" style="margin-top:18px"><h3>Kontak Darurat</h3>@foreach($contacts as $c)<div class="row-between" style="padding:5px 0"><span>{{ $c->name }}</span><b>{{ $c->phone }}</b></div>@endforeach</div>
  </div>
</div></div>
@endsection

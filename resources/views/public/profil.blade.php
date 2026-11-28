@extends('layouts.app')
@section('title','Profil Desa')
@section('content')
@php $S = fn($k,$d=null) => \App\Models\Setting::get($k,$d); @endphp
<div class="page-head"><div class="wrap"><h1>Profil {{ $S('village_name') }}</h1><p>{{ $S('tagline') }}</p></div></div>
<div class="wrap">
  <div class="grid g2">
    <div class="card"><h3>📖 Sejarah Desa</h3><p>{!! nl2br(e($S('history'))) !!}</p></div>
    <div class="card">
      <h3>🎯 Visi</h3><p>{{ $S('vision') }}</p>
      <h3 style="margin-top:20px">🧭 Misi</h3>
      <ol style="padding-left:20px;margin:0">@foreach(array_filter(preg_split('/\r?\n/', (string)$S('mission'))) as $m)<li>{{ $m }}</li>@endforeach</ol>
    </div>
  </div>
  <div class="card" style="margin-top:18px"><h3>📌 Data Wilayah</h3>
    <div class="tbl"><table>
      <tr><th style="width:200px">Desa</th><td>{{ $S('village_name') }}</td></tr>
      <tr><th>Kecamatan</th><td>{{ $S('district') }}</td></tr>
      <tr><th>Kabupaten</th><td>{{ $S('regency') }}</td></tr>
      <tr><th>Provinsi</th><td>{{ $S('province') }}</td></tr>
      <tr><th>Kode Pos</th><td>{{ $S('postal_code') }}</td></tr>
      <tr><th>Alamat Kantor</th><td>{{ $S('address') }}</td></tr>
    </table></div>
  </div>
  @if($head)
  <div class="card center" style="margin-top:18px"><div class="avatar">@if($head->photo)<img src="{{ asset('storage/'.$head->photo) }}" alt="">@else {{ mb_substr($head->name,0,1) }} @endif</div>
    <h3 style="margin:0">{{ $head->name }}</h3><div class="muted">{{ $head->position }}</div>
    <p style="margin-top:12px"><a class="btn sec sm" href="{{ route('pemerintahan') }}">Lihat struktur pemerintahan →</a></p></div>
  @endif
</div>
@endsection

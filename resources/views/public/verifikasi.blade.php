@extends('layouts.app')
@section('title','Verifikasi Surat')
@section('content')
<div class="wrap" style="max-width:560px;margin:50px auto">
  <div class="card center">
  @if($letter)
    <div style="font-size:3rem">✅</div><h2>Surat Resmi Terverifikasi</h2>
    <p class="muted">Surat ini diterbitkan dan ditandatangani elektronik oleh Pemerintah Desa.</p>
    <div class="tbl"><table style="text-align:left"><tr><th>Nomor</th><td>{{ $letter->letter_number }}</td></tr><tr><th>Jenis</th><td>{{ $letter->type }}</td></tr><tr><th>Atas nama</th><td>{{ $letter->user->name }}</td></tr><tr><th>Diterbitkan</th><td>{{ $letter->issued_at?->translatedFormat('d F Y H:i') }}</td></tr></table></div>
  @else
    <div style="font-size:3rem">⚠️</div><h2>Surat Tidak Ditemukan</h2><p class="muted">Kode verifikasi tidak valid.</p>
  @endif
  </div>
</div>
@endsection

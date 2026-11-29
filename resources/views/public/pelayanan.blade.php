@extends('layouts.app')
@section('title','Pelayanan')
@section('content')
@php $needsAct = auth()->check() && auth()->user()->isWarga() && auth()->user()->must_change_password; $tab = request('tab','layanan'); $st=['diajukan'=>['amber','Diajukan'],'perlu_revisi'=>['red','Perlu revisi'],'diverifikasi'=>['blue','Menunggu TTE'],'terbit'=>['','Terbit'],'diterima'=>['gray','Diterima'],'diproses'=>['amber','Diproses'],'selesai'=>['','Selesai']]; @endphp

<div class="wrap dk">
<div class="dk-head"><div><h1 class="dk-h1">Pelayanan Warga</h1><p class="dk-lead" style="margin-top:14px">Ajukan e-surat, sampaikan pengaduan, dan ikut voting, kapan saja.</p></div>
@if(!$warga && !$needsAct)
    <div class="dk-glass dk-info dk-login" id="masuk"><div class="dk-info__top"><span class="dk-pin">@include('partials.aicon',['n'=>'person'])</span><div><b>Masuk Warga</b><small>Akun dibuat oleh Perangkat Desa. Gunakan NIK dan kata sandi awal dari kantor desa; Anda akan diminta menggantinya saat pertama masuk.</small></div></div>
      <form method="post" action="{{ route('login.submit') }}" class="dk-loginform">@csrf
        <input type="text" name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" placeholder="NIK (16 digit)" aria-label="NIK" required>@error('nik')<div class="err">{{ $message }}</div>@enderror
        <input type="password" name="password" placeholder="Kata sandi" aria-label="Kata sandi" required>
        <button class="dk-btn dk-btn--primary" type="submit">Masuk</button></form></div>
@endif
</div>
  @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
  @if($needsAct)
    <div class="card" style="max-width:460px;margin:0 auto"><h2>Aktivasi Akun</h2><p class="muted">Selamat datang, <b>{{ auth()->user()->name }}</b>. Buat kata sandi baru untuk mengaktifkan akun Anda.</p>
      <form method="post" action="{{ route('aktivasi') }}">@csrf
        <label>Kata sandi baru (min. 8 karakter)</label><input type="password" name="password" required>@error('password')<div class="err">{{ $message }}</div>@enderror
        <label>Ulangi kata sandi</label><input type="password" name="password_confirmation" required>
        <p><button class="btn">Aktifkan akun</button></p></form></div>
  @elseif($warga)
    <div class="row-between" style="margin-bottom:12px"><span>Halo, <b>{{ auth()->user()->name }}</b> </span>
      <form method="post" action="{{ route('logout') }}">@csrf<button class="btn sm ghost">Keluar</button></form></div>
    <div class="tabs">@foreach(['layanan'=>'Hub Layanan','surat'=>'E-Surat','pengaduan'=>'Pengaduan','voting'=>'Voting & Survei'] as $k=>$l)<a class="{{ $tab===$k?'on':'' }}" href="{{ route('pelayanan',['tab'=>$k]) }}">{{ $l }}</a>@endforeach</div>
  @endif

  @if($warga && $tab==='surat')
    <div class="grid g2">
      <div class="card"><h3>Ajukan Surat</h3>
        <form method="post" action="{{ route('surat.kirim') }}">@csrf
          <label>Jenis surat</label><select name="type">@foreach($letterTypes as $t)<option>{{ $t }}</option>@endforeach</select>
          <label>Keperluan</label><textarea name="purpose" rows="4" required placeholder="Contoh: untuk persyaratan pendaftaran sekolah anak">{{ old('purpose') }}</textarea>@error('purpose')<div class="err">{{ $message }}</div>@enderror
          <p><button class="btn">Kirim pengajuan</button></p></form></div>
      <div class="card"><h3>Status Pengajuan</h3>
        @forelse($letters as $l)
          <div style="padding:12px 0;border-bottom:1px solid var(--line)"><div class="row-between"><b>{{ $l->type }}</b><span class="badge {{ $st[$l->status][0] }}">{{ $st[$l->status][1] }}</span></div>
            <div class="muted small">{{ $l->ticket }} · {{ $l->created_at->translatedFormat('d M Y') }}</div>
            @php $ix=['diajukan'=>1,'perlu_revisi'=>1,'diverifikasi'=>2,'terbit'=>3][$l->status] ?? 1; @endphp
            <div class="steps pre" aria-label="Tahapan surat">
              <div class="s done"><i></i>Diajukan</div><div class="ln {{ $ix>=2?'done':'' }}"><b></b></div>
              <div class="s {{ $l->status==='perlu_revisi'?'warn':($ix>=2?'done':($ix==1?'now':'')) }}"><i></i>{{ $l->status==='perlu_revisi'?'Perlu revisi':'Diverifikasi' }}</div><div class="ln {{ $ix>=3?'done':'' }}"><b></b></div>
              <div class="s {{ $ix>=3?'done':($ix==2?'now':'') }}"><i></i>Terbit</div>
            </div>
            @if($l->status==='perlu_revisi')<div class="flash bad small" style="margin:8px 0">Catatan: {{ $l->note }}</div>
              <form method="post" action="{{ route('surat.ulang',$l) }}">@csrf<textarea name="purpose" rows="2">{{ $l->purpose }}</textarea><button class="btn sm" style="margin-top:6px">Kirim ulang</button></form>@endif
            @if($l->status==='terbit')<div class="row-between" style="margin-top:8px"><span class="small">No. {{ $l->letter_number }}</span>
              <img alt="QR" width="72" height="72" src="https://api.qrserver.com/v1/create-qr-code/?size=144x144&data={{ urlencode(route('verifikasi',$l->verify_code)) }}">
              <a class="btn sm sec" href="{{ route('verifikasi',$l->verify_code) }}" target="_blank">Verifikasi</a></div>@endif
          </div>
        @empty <p class="muted">Belum ada pengajuan.</p>@endforelse</div>
    </div>

  @elseif($warga && $tab==='pengaduan')
    <div class="grid g2">
      <div class="card"><h3>Form Pengaduan</h3>
        <form method="post" action="{{ route('pengaduan.kirim') }}">@csrf
          <label>Kategori</label><select name="category">@foreach($complaintCategories as $c)<option>{{ $c }}</option>@endforeach</select>
          <label>Judul</label><input type="text" name="title" value="{{ old('title') }}" required>
          <label>Lokasi (opsional)</label><input type="text" name="location" value="{{ old('location') }}">
          <label>Uraian aduan</label><textarea name="body" rows="4" required>{{ old('body') }}</textarea>
          <p><button class="btn">Kirim aduan</button></p></form></div>
      <div class="card"><h3>Pantau Aduan Saya</h3>
        @forelse($complaints as $c)
          <div style="padding:12px 0;border-bottom:1px solid var(--line)"><div class="row-between"><b>{{ $c->title }}</b><span class="badge {{ $st[$c->status][0] }}">{{ $st[$c->status][1] }}</span></div>
            <div class="muted small">{{ $c->ticket }} · {{ $c->category }}</div>
            @if($c->assigned_to)<div class="small">Petugas: {{ $c->assigned_to }}</div>@endif @if($c->progress_note)<div class="small">{{ $c->progress_note }}</div>@endif</div>
        @empty <p class="muted">Belum ada aduan.</p>@endforelse</div>
    </div>

  @elseif($tab==='voting' || (!$warga && $tab==='voting'))
    <div class="grid g2">
      @forelse($polls as $p)
        @php $opts=$p->optionList(); $total=$p->votes->count(); $mine=$myVotes[$p->id] ?? null; @endphp
        <div class="card"><div class="row-between"><h3 style="margin:0">{{ $p->question }}</h3><span class="badge {{ $p->is_open?'':'gray' }}">{{ $p->is_open?'Dibuka':'Ditutup' }}</span></div>
          <p class="muted small">{{ $p->description }}</p>
          @if($warga && $p->is_open && $mine===null)
            <form method="post" action="{{ route('voting.kirim',$p) }}">@csrf @foreach($opts as $i=>$o)<label style="font-weight:500"><input type="radio" name="option" value="{{ $i }}" required> {{ $o }}</label>@endforeach<p><button class="btn sm">Kirim suara</button></p></form>
          @else
            @foreach($opts as $i=>$o) @php $c=$p->votes->where('option_index',$i)->count(); @endphp
              <div style="margin:10px 0"><div class="row-between small"><span>{{ $o }} {{ $mine===$i?'':'' }}</span><b>{{ $total?round($c/$total*100):0 }}%</b></div><div class="bar"><i style="width:{{ $total?$c/$total*100:0 }}%"></i></div></div>
            @endforeach<div class="muted small">{{ $total }} suara</div>
          @endif</div>
      @empty <p class="muted">Belum ada voting.</p>@endforelse
    </div>

  @else
    <div class="dk">
    <section class="dk-grid3">
      @foreach([['E-Surat','Ajukan surat keterangan secara daring, pantau verifikasi hingga terbit dengan QR Code.','doc','surat'],['Pengaduan','Laporkan masalah di lingkungan Anda dan pantau progres penanganannya.','mega','pengaduan'],['Voting & Survei','Suara Anda menentukan arah pembangunan desa.','vote','voting']] as [$tt,$dd,$ic,$tb])
      <a class="dk-glass dk-tile" href="{{ route('pelayanan',['tab'=>$tb]) }}"><h3>{{ $tt }}</h3><p>{{ $dd }}</p><span class="art">@include('partials.aicon',['n'=>$ic])</span><span class="dk-visit"><span class="dk-btn dk-btn--pill">Kunjungi</span><span class="dk-knob">@include('partials.aicon',['n'=>'arrow'])</span></span></a>
      @endforeach
    </section>
    <a class="dk-glass dk-tile dk-tile--wide" href="#" onclick="document.getElementById('deka-btn').click();return false"><h3>Si Deka</h3><p>Bingung mengurus sesuatu? Tanyakan pada asisten virtual kami.</p><span class="art art--mascot"><img src="{{ asset('img/si-deka.png') }}" alt="Si Deka"></span><span class="dk-visit"><span class="dk-btn dk-btn--pill">Tanya sekarang</span><span class="dk-knob">@include('partials.aicon',['n'=>'arrow'])</span></span></a>
    </div>
  @endif
</div>
@endsection

@extends('layouts.app')
@section('title','Pelayanan')
@section('content')
@php $tab = request('tab','layanan'); $st=['diajukan'=>['amber','Diajukan'],'perlu_revisi'=>['red','Perlu revisi'],'diverifikasi'=>['blue','Menunggu TTE'],'terbit'=>['','Terbit'],'diterima'=>['gray','Diterima'],'diproses'=>['amber','Diproses'],'selesai'=>['','Selesai']]; @endphp
<div class="page-head"><div class="wrap"><h1>Pelayanan Warga</h1><p>Ajukan e-surat, sampaikan pengaduan, dan ikut voting — kapan saja.</p></div></div>
<div class="wrap">
  @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
  @if(!$warga)
    <div class="card center" style="max-width:560px;margin:0 auto 26px"><div style="font-size:2.6rem">🔒</div><h3>Masuk dengan Akun Warga</h3>
      <p class="muted">Akun warga dibuat oleh perangkat desa. Hubungi kantor desa bila belum memiliki akun.</p><a class="btn" href="{{ route('login') }}">Masuk / Aktivasi Akun</a></div>
  @else
    <div class="row-between" style="margin-bottom:12px"><span>Halo, <b>{{ auth()->user()->name }}</b> 👋</span>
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
            @if($c->assigned_to)<div class="small">Petugas: {{ $c->assigned_to }}</div>@endif @if($c->progress_note)<div class="small">📝 {{ $c->progress_note }}</div>@endif</div>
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
              <div style="margin:10px 0"><div class="row-between small"><span>{{ $o }} {{ $mine===$i?'✔':'' }}</span><b>{{ $total?round($c/$total*100):0 }}%</b></div><div class="bar"><i style="width:{{ $total?$c/$total*100:0 }}%"></i></div></div>
            @endforeach<div class="muted small">{{ $total }} suara</div>
          @endif</div>
      @empty <p class="muted">Belum ada voting.</p>@endforelse
    </div>

  @else
    <div class="grid g3">
      <a class="card" href="{{ route('pelayanan',['tab'=>'surat']) }}" style="color:inherit;text-decoration:none"><div style="font-size:2.2rem">📄</div><h3>E-Surat</h3><p class="muted small">Ajukan surat keterangan secara daring, pantau verifikasi hingga terbit dengan QR Code.</p></a>
      <a class="card" href="{{ route('pelayanan',['tab'=>'pengaduan']) }}" style="color:inherit;text-decoration:none"><div style="font-size:2.2rem">📢</div><h3>Pengaduan</h3><p class="muted small">Laporkan masalah di lingkungan Anda dan pantau progres penanganannya.</p></a>
      <a class="card" href="{{ route('pelayanan',['tab'=>'voting']) }}" style="color:inherit;text-decoration:none"><div style="font-size:2.2rem">🗳️</div><h3>Voting & Survei</h3><p class="muted small">Suara Anda menentukan arah pembangunan desa.</p></a>
    </div>
    <div class="card" style="margin-top:20px;background:var(--g4)"><h3>🤖 Si Deka</h3><p>Bingung mengurus sesuatu? Tanyakan pada asisten virtual kami.</p><button class="btn amber" onclick="document.getElementById('deka-btn').click()">Tanya Si Deka</button></div>
  @endif
</div>
@endsection

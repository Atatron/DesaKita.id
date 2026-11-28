@extends('admin.layout')
@section('title','Pengaduan')
@section('content')
<div class="adm-top"><h1>📢 Pengaduan Warga</h1>
  <form class="inline" method="get"><select name="status" onchange="this.form.submit()"><option value="">Semua status</option>@foreach(['diterima','diproses','selesai'] as $s)<option value="{{ $s }}" {{ $status===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></form></div>
@forelse($rows as $c)
<div class="card" style="margin-bottom:14px"><div class="row-between"><h3 style="margin:0">{{ $c->title }}</h3><span class="badge">{{ $c->status }}</span></div>
  <div class="muted small">{{ $c->ticket }} · {{ $c->category }} · {{ $c->user->name }} · {{ $c->created_at->translatedFormat('d M Y') }} {{ $c->location ? '· 📍'.$c->location : '' }}</div>
  <p>{{ $c->body }}</p>
  <form method="post" action="{{ route('admin.complaints.update',$c) }}" class="inline">@csrf
    <select name="status">@foreach(['diterima','diproses','selesai'] as $s)<option {{ $c->status===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select>
    <input type="text" name="assigned_to" value="{{ $c->assigned_to }}" placeholder="Petugas">
    <input type="text" name="progress_note" value="{{ $c->progress_note }}" placeholder="Catatan progres" style="min-width:240px"><button class="btn sm">Simpan</button></form></div>
@empty<div class="card muted">Belum ada aduan.</div>@endforelse
{{ $rows->links() }}
@endsection

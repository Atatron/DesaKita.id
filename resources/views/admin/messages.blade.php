@extends('admin.layout')
@section('title','Pesan Kontak')
@section('content')
<div class="adm-top"><h1>✉️ Pesan Kontak</h1></div>
@forelse($rows as $m)
<div class="card" style="margin-bottom:12px;{{ $m->is_read?'':'border-left:5px solid var(--amber)' }}"><div class="row-between"><b>{{ $m->subject ?: '(tanpa subjek)' }}</b><span class="muted small">{{ $m->created_at->translatedFormat('d M Y H:i') }}</span></div>
<div class="muted small">{{ $m->name }} {{ $m->email ? '· '.$m->email : '' }}</div><p>{{ $m->message }}</p>
<div class="inline">@unless($m->is_read)<form method="post" action="{{ route('admin.messages.read',$m) }}">@csrf<button class="btn sm sec">Tandai dibaca</button></form>@endunless
<form method="post" action="{{ route('admin.messages.delete',$m) }}" onsubmit="return confirm('Hapus pesan?')">@csrf @method('DELETE')<button class="btn sm danger">Hapus</button></form></div></div>
@empty<div class="card muted">Belum ada pesan.</div>@endforelse
{{ $rows->links() }}
@endsection

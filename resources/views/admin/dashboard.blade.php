@extends('admin.layout')
@section('content')
<div class="adm-top"><h1>Dashboard {{ auth()->user()->isSuperAdmin() ? 'Eksekutif' : 'Operasional' }}</h1><span class="muted small">Login terakhir: {{ auth()->user()->last_login_at?->translatedFormat('d M Y H:i') }}</span></div>
<div class="kpi">@foreach($counts as $l=>$v)<div class="card"><b>{{ $v }}</b><span>{{ $l }}</span></div>@endforeach</div>
<div class="grid g2">
  <div class="card"><div class="row-between"><h3>E-Surat Terbaru</h3><a href="{{ route('admin.letters') }}">Semua →</a></div>
    @foreach($letters as $l)<div style="padding:7px 0;border-top:1px solid var(--line)" class="small"><b>{{ $l->type }}</b> — {{ $l->user->name }} <span class="badge">{{ $l->status }}</span></div>@endforeach</div>
  <div class="card"><div class="row-between"><h3>Pengaduan Terbaru</h3><a href="{{ route('admin.complaints') }}">Semua →</a></div>
    @foreach($complaints as $c)<div style="padding:7px 0;border-top:1px solid var(--line)" class="small"><b>{{ $c->title }}</b> — {{ $c->user->name }} <span class="badge">{{ $c->status }}</span></div>@endforeach</div>
</div>
@if(auth()->user()->isSuperAdmin())
<div class="card" style="margin-top:18px"><h3>Voting & Survei</h3>@foreach($polls as $p)<div class="row-between" style="padding:6px 0"><span>{{ $p->question }} <span class="badge {{ $p->is_open?'':'gray' }}">{{ $p->is_open?'dibuka':'ditutup' }}</span></span><a href="{{ route('admin.poll.results',$p) }}">{{ $p->votes->count() }} suara →</a></div>@endforeach</div>
@endif
@endsection

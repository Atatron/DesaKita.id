@extends('layouts.app')
@section('title', $detail->title ?? 'Informasi Desa')
@section('ownhead','1')
@section('content')
<div class="shell">
<div class="phead"><a class="pill" href="{{ route('home') }}">‹ Kembali</a><div class="tt"><b>Berita Desa</b><span>Informasi seputar kehidupan desa</span></div></div>
@if($detail)
  <article class="card" style="max-width:820px;margin:auto">
    <a href="{{ route('berita') }}" class="small">← Semua berita</a>
    <h1 style="margin-top:10px">{{ $detail->title }}</h1>
    <span class="badge {{ $detail->category==='bencana'?'red':'' }}">{{ ucfirst($detail->category) }}</span> <span class="muted small">{{ $detail->published_at?->translatedFormat('d F Y') }}</span>
    @if($detail->image)<div class="thumb" style="margin-top:14px"><img src="{{ asset('storage/'.$detail->image) }}" alt=""></div>@endif
    <div style="margin-top:16px;font-size:1.03rem">{!! nl2br(e($detail->body)) !!}</div>
  </article>
@else
  @if($disaster->isNotEmpty())
    <div class="card" style="border-color:rgba(229,72,77,.5);margin-bottom:22px"><h3>🚨 Info Bencana & Himbauan</h3>
      @foreach($disaster as $d)<div style="padding:6px 0"><a href="{{ route('berita',$d->slug) }}"><b>{{ $d->title }}</b></a> <span class="muted small">· {{ $d->published_at?->translatedFormat('d M Y') }}</span></div>@endforeach</div>
  @endif
  <div class="fcar">@foreach($list->take(3) as $f)<a class="feat" href="{{ route('berita',$f->slug) }}"><span class="tg">{{ $loop->first?'BERITA UTAMA':strtoupper($f->category) }}</span><small>{{ ucfirst($f->category) }}</small><b>{{ $f->title }}</b><span class="small">Baca selengkapnya ›</span></a>@endforeach</div>
  <h2 style="margin:18px 0 4px">Berita terbaru</h2><p class="muted small" style="margin-top:0">Informasi seputar kehidupan desa</p>
  <div class="grid" style="grid-template-columns:2fr 1fr;gap:22px" id="berita-grid">
    <div>
      <div class="tabs">
        <a class="{{ !request('kategori')?'on':'' }}" href="{{ route('berita') }}">Semua</a>
        @foreach(['berita'=>'Berita','pengumuman'=>'Pengumuman','bencana'=>'Info Bencana'] as $k=>$l)<a class="{{ request('kategori')===$k?'on':'' }}" href="{{ route('berita',['kategori'=>$k]) }}">{{ $l }}</a>@endforeach
      </div>
      <form method="get" class="inline" style="margin-bottom:16px"><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita…" style="flex:1"><button class="btn sm">Cari</button></form>
      <div class="grid g2">
        @forelse($list as $n)
          <a class="gc" href="{{ route('berita',$n->slug) }}" style="color:inherit;text-decoration:none"><div class="im">@if($n->image)<img src="{{ asset('storage/'.$n->image) }}" alt="">@else 📰 @endif</div>
            <div class="bd"><small>{{ ucfirst($n->category) }}</small><b>{{ $n->title }}</b><p class="muted small" style="margin:0">{{ \Illuminate\Support\Str::limit($n->excerpt,100) }}</p><span class="muted small">{{ $n->published_at?->translatedFormat('d F Y') }}</span></div></a>
        @empty <p class="muted">Belum ada berita.</p> @endforelse
      </div>
      {{ $list->links() }}
    </div>
    <aside>
      <div class="card"><div class="row-between"><a href="{{ route('berita',['bulan'=>$month->copy()->subMonth()->format('Y-m')]) }}">‹</a><h3 style="margin:0">📅 {{ $month->translatedFormat('F Y') }}</h3><a href="{{ route('berita',['bulan'=>$month->copy()->addMonth()->format('Y-m')]) }}">›</a></div>
        @php $evDays=$events->groupBy(fn($e)=>$e->event_date->day); $start=$month->copy()->startOfMonth(); $pad=($start->dayOfWeekIso+6)%7; @endphp
        <div class="cal" style="margin-top:12px">
          @foreach(['S','S','R','K','J','S','M'] as $h)<div class="h">{{ $h }}</div>@endforeach
          @for($i=0;$i<$pad;$i++)<div></div>@endfor
          @for($d=1;$d<=$month->daysInMonth;$d++)<div class="{{ isset($evDays[$d])?'ev':'' }} {{ $month->copy()->day($d)->isToday()?'today':'' }}">{{ $d }}</div>@endfor
        </div>
        <div style="margin-top:14px">@forelse($events as $e)<div style="padding:7px 0;border-top:1px solid var(--line)"><b class="small">{{ $e->event_date->translatedFormat('d M') }}</b> · {{ $e->title }}<div class="muted small">{{ $e->location }} {{ $e->time }}</div></div>@empty<p class="muted small">Tidak ada agenda bulan ini.</p>@endforelse</div>
      </div>
      <div class="card" style="margin-top:18px"><h3>☎ Kontak Darurat</h3>
        @foreach($contacts as $c)<div class="row-between" style="padding:6px 0"><span>{{ $c->name }}<div class="muted small">{{ $c->note }}</div></span><a class="btn sm sec" href="tel:{{ preg_replace('/\D/','',$c->phone) }}">{{ $c->phone }}</a></div>@endforeach
      </div>
    </aside>
  </div>
  <style>@media(max-width:860px){#berita-grid{grid-template-columns:1fr!important}}</style>
@endif
</div>
@endsection

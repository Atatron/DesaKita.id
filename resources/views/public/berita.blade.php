@extends('layouts.app')
@section('title', $detail->title ?? 'Informasi Desa')
@section('content')
<div class="page-head"><div class="wrap"><h1>Informasi Desa</h1><p>Berita terkini, info bencana, dan kalender agenda desa.</p></div></div>
<div class="wrap">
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
    <div class="card" style="border-color:#f1b5b5;background:#fff6f6;margin-bottom:22px"><h3>🚨 Info Bencana & Himbauan</h3>
      @foreach($disaster as $d)<div style="padding:6px 0"><a href="{{ route('berita',$d->slug) }}"><b>{{ $d->title }}</b></a> <span class="muted small">· {{ $d->published_at?->translatedFormat('d M Y') }}</span></div>@endforeach</div>
  @endif
  <div class="grid" style="grid-template-columns:2fr 1fr;gap:22px" id="berita-grid">
    <div>
      <div class="tabs">
        <a class="{{ !request('kategori')?'on':'' }}" href="{{ route('berita') }}">Semua</a>
        @foreach(['berita'=>'Berita','pengumuman'=>'Pengumuman','bencana'=>'Info Bencana'] as $k=>$l)<a class="{{ request('kategori')===$k?'on':'' }}" href="{{ route('berita',['kategori'=>$k]) }}">{{ $l }}</a>@endforeach
      </div>
      <form method="get" class="inline" style="margin-bottom:16px"><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita…" style="flex:1"><button class="btn sm">Cari</button></form>
      <div class="grid g2">
        @forelse($list as $n)
          <a class="card" href="{{ route('berita',$n->slug) }}" style="color:inherit;text-decoration:none">
            <div class="thumb">@if($n->image)<img src="{{ asset('storage/'.$n->image) }}" alt="">@else 📰 @endif</div>
            <span class="badge {{ $n->category==='bencana'?'red':'' }}">{{ ucfirst($n->category) }}</span>
            <h3 style="margin-top:8px;font-size:1.05rem">{{ $n->title }}</h3>
            <p class="muted small">{{ \Illuminate\Support\Str::limit($n->excerpt,110) }}</p><p class="muted small">{{ $n->published_at?->translatedFormat('d F Y') }}</p>
          </a>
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

@extends('layouts.app')
@section('title','Pemerintahan')
@section('ownhead','1')
@section('content')
@php
  $S = fn($k,$d=null) => \App\Models\Setting::get($k,$d);
  $rp = fn($v)=>'Rp'.number_format($v,0,',','.');
  $sub = ['struktur'=>'Struktur Pemerintahan','dana'=>'Dana Desa','bansos'=>'Bantuan Sosial'][$tab];
  $belanja=$budgets->where('type','belanja'); $pend=$budgets->where('type','pendapatan');
  $tot=$belanja->sum('planned'); $real=$belanja->sum('realized');
@endphp
<div class="shell dk">
  <div class="phead"><a class="pill" href="{{ route('home') }}">‹ Kembali</a><div class="tt"><b>Pemerintahan Desa</b><span>{{ $sub }}</span></div></div>
  <div class="hero-t"><span class="chip">{{ $S('village_name') ? str_replace('Desa ','',$S('village_name')) : '' }}</span>
    @if($tab==='dana')<h1>Dana Desa untuk <em>Kemajuan Bersama</em></h1>
    @elseif($tab==='bansos')<h1>Bantuan Sosial <em>Tepat Sasaran</em></h1>
    @else<h1>Ciptakan Desa Maju <em>Bersama Kami</em></h1><p>Berikut adalah struktur pemerintahan desa yang berlaku</p>@endif</div>

  @if($tab==='struktur')
    <section class="dk dk-people">
      @foreach($officials as $k=>$o)
        <div class="dk-person {{ $k===0?'dk-person--lead':'' }}"><div class="dk-person__photo">@if($o->photo_url)<img src="{{ $o->photo_url }}" alt="{{ $o->name }}">@else<span class="dk-person__initial">{{ mb_substr($o->name,0,1) }}</span>@endif
          <span class="dk-person__seen">{!! $o->last_active_at ? 'Online <em>'.e($o->last_active_at->diffForHumans(null,true)).' lalu</em>' : 'Online' !!}</span></div>
          <div class="dk-person__name"><b>{{ $o->name }}</b><span>{{ $o->position }}</span></div></div>
      @endforeach
    </section>
    <p class="center muted small">Waktu “Online” adalah log aktif terakhir aparatur di CMS desa.</p>

  @elseif($tab==='dana')
    <div class="yrs" style="justify-content:center">@foreach($years as $y)<a class="{{ $y==$year?'on':'' }}" href="{{ route('pemerintahan',['tab'=>'dana','year'=>$y]) }}">{{ $y }}</a>@endforeach</div>
    <div class="fund"><div class="lbl"><span>Total anggaran desa</span><i>{{ $year }}</i></div><div class="tot">{{ $rp($tot) }}</div>
      <div class="row-between small"><span class="muted">Terealisasi</span><b style="color:var(--lime);font-size:1.1rem">{{ $tot?round($real/$tot*100):0 }}%</b></div>
      <div class="prog" style="margin:8px 0"><i style="width:{{ $tot?$real/$tot*100:0 }}%"></i></div>
      <div class="row-between"><b>{{ $rp($real) }}</b><span class="muted small">Data ilustrasi</span></div>
      <div class="row-between small" style="margin-top:4px"><span class="muted">Sisa anggaran</span><b>{{ $rp($tot-$real) }}</b></div></div>
    <div class="row-between" style="margin:24px 0 8px"><h3 style="margin:0">Penerapan Dana Desa</h3><span class="muted small">{{ $belanja->count() }} program</span></div>
    <div class="fund">@foreach($belanja as $k=>$b)
      <div class="prg"><span class="no">{{ sprintf('%02d',$loop->iteration) }}</span><div><b>{{ $b->description }}</b><br><small>{{ $b->note }}</small></div><div class="am"><b>{{ $rp($b->planned) }}</b><small>{{ $tot?round($b->planned/$tot*100):0 }}%</small></div></div>
      <div class="prog" style="margin:-4px 0 6px"><i style="width:{{ $b->planned?min(100,$b->realized/$b->planned*100):0 }}%"></i></div>@endforeach</div>
    @if($pend->count())<div class="fund" style="margin-top:16px"><h3 style="margin-top:0">Sumber Pendapatan</h3>@foreach($pend as $b)<div class="row-between" style="padding:6px 0"><span>{{ $b->description }}</span><b>{{ $rp($b->planned) }}</b></div>@endforeach</div>@endif
    <p class="center muted small" style="margin-top:12px">Data ilustrasi · Bukan laporan resmi desa</p>

  @else
    <div class="grid g2">
      <div class="card"><h3>Penduduk menurut Desil Kesejahteraan</h3>
        @php $ds=$stats['desil'] ?? collect(); $dm=max(1,$ds->max('value')); @endphp
        @foreach($ds as $s)<div class="hbar"><div class="n"><i style="width:{{ $s->value/$dm*100 }}%"></i><span>{{ $s->label }}</span></div><div class="p">{{ $s->value }} KK</div></div>@endforeach</div>
      <div class="card"><h3>Rekapitulasi Prioritas Bantuan</h3>
        @php $pr=$stats['prioritas'] ?? collect(); $pt=max(1,$pr->sum('value')); @endphp
        @foreach($pr as $k=>$s)<div style="margin:12px 0"><div class="row-between small"><span>{{ $s->label }}</span><b>{{ $s->value }} KK · {{ round($s->value/$pt*100) }}%</b></div><div class="bar"><i style="width:{{ $s->value/$pt*100 }}%"></i></div></div>@endforeach</div>
    </div>
    <h3 style="margin:24px 0 10px">Program Bantuan</h3>
    <div class="card tbl"><table><thead><tr><th>Program</th><th>Periode</th><th>Penerima (KPM)</th><th>Nominal / KPM</th></tr></thead><tbody>
      @foreach($aids as $a)<tr><td><b>{{ $a->name }}</b><div class="muted small">{{ $a->description }}</div></td><td>{{ $a->period }}</td><td>{{ number_format($a->recipients,0,',','.') }}</td><td>{{ $rp($a->amount_per_recipient) }}</td></tr>@endforeach</tbody></table></div>
  @endif

  <div class="seg">
    @foreach(['struktur'=>['Struktur','person'],'dana'=>['Dana Desa','trend'],'bansos'=>['Bansos','leaf']] as $k=>[$l,$ic])
      <a class="{{ $tab===$k?'on':'' }}" href="{{ route('pemerintahan',['tab'=>$k]) }}">@include('partials.icon',['n'=>$ic]) {{ $l }}</a>@endforeach
  </div>
</div>
@endsection

@extends('layouts.app')
@section('title','Pemerintahan')
@section('content')
@php $rp=fn($v)=>'Rp '.number_format($v,0,',','.'); @endphp
<div class="page-head"><div class="wrap"><h1>Pemerintahan Desa</h1><p>Struktur aparatur, transparansi APBDes, dan data bantuan sosial.</p></div></div>
<div class="wrap">
  <h2>Struktur Aparatur</h2>
  <div class="grid g4">
    @foreach($officials as $o)
      <div class="card center"><div class="avatar">@if($o->photo)<img src="{{ asset('storage/'.$o->photo) }}" alt="">@else {{ mb_substr($o->name,0,1) }} @endif</div>
        <b>{{ $o->name }}</b><div class="muted small">{{ $o->position }}</div>
        <div class="small" style="margin-top:6px"><span class="dot {{ $o->is_active?'':'off' }}"></span>{{ $o->is_active ? 'Aktif' : 'Nonaktif' }}@if($o->last_active_at) · {{ $o->last_active_at->diffForHumans() }}@endif</div></div>
    @endforeach
  </div>

  <h2 style="margin-top:36px">APBDes {{ $year }}</h2>
  <div class="grid g2">
    @foreach(['pendapatan'=>'Pendapatan','belanja'=>'Belanja'] as $t=>$lbl)
      @php $rows=$budgets->where('type',$t); $pl=$rows->sum('planned'); $re=$rows->sum('realized'); @endphp
      <div class="card"><div class="row-between"><h3 style="margin:0">{{ $lbl }}</h3><span class="badge">{{ $pl>0?round($re/$pl*100):0 }}% terealisasi</span></div>
        <div class="muted small">Anggaran {{ $rp($pl) }} · Realisasi {{ $rp($re) }}</div>
        @foreach($rows as $b)
          <div style="margin:14px 0"><div class="row-between small"><span>{{ $b->description }}</span><b>{{ $rp($b->realized) }}</b></div>
            <div class="bar"><i style="width:{{ $b->planned>0?min(100,$b->realized/$b->planned*100):0 }}%"></i></div></div>
        @endforeach
      </div>
    @endforeach
  </div>

  <h2 style="margin-top:36px">Data Bantuan Sosial</h2>
  <div class="card tbl"><table><thead><tr><th>Program</th><th>Periode</th><th>Penerima (KPM)</th><th>Nominal / KPM</th></tr></thead><tbody>
    @foreach($aids as $a)<tr><td><b>{{ $a->name }}</b><div class="muted small">{{ $a->description }}</div></td><td>{{ $a->period }}</td><td>{{ number_format($a->recipients,0,',','.') }}</td><td>{{ $rp($a->amount_per_recipient) }}</td></tr>@endforeach
  </tbody></table></div>
</div>
@endsection

@extends('layouts.app')
@section('title','Galpot')
@section('ownhead','1')
@section('content')
@php $emoji=['wisata'=>'','umkm'=>'','supplier'=>'','galeri'=>'']; $lbl=['wisata'=>'Wisata','umkm'=>'UMKM','supplier'=>'Supplier','galeri'=>'Galeri'];
 $av=['tersedia'=>['','Tersedia'],'pre-order'=>['blue','Pre-order'],'habis'=>['red','Habis']]; @endphp
<div class="gh"><div class="shell" style="padding:0">
  <div class="phead" style="padding-top:0"><a class="pill" href="{{ route('home') }}">‹ Kembali</a><div class="tt"><b>Galpot</b><span>Galeri Potensi Desa</span></div></div>
  <span class="pill">Wisata, UMKM & Supplier</span>
  <h1>Pesona lokal,<br><em>cerita baru.</em></h1>
  <p class="muted" style="max-width:420px">Temukan tempat istimewa dan karya bermakna dari tangan warga.</p>
  <form method="get" style="margin:16px 0 4px"><input type="hidden" name="tab" value="{{ $tab }}"><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk atau wisata desa…" style="border-radius:999px;padding:14px 22px"></form>
</div></div>
<div class="shell">
  <div class="chips2" style="margin-top:18px">
    @foreach(['semua'=>'Semua','wisata'=>'Wisata','umkm'=>'UMKM','supplier'=>'Supplier','galeri'=>'Galeri','tani'=>'Tanam-Panen'] as $k=>$l)<a class="{{ $tab===$k?'on':'' }}" href="{{ route('galpot',['tab'=>$k]) }}">{{ $l }}</a>@endforeach
  </div>
  @if($tab==='tani')
    <h3>Estimasi Tanam & Panen</h3>
    <div class="card tbl"><table><thead><tr><th>Komoditas</th><th>Masa Tanam</th><th>Masa Panen</th><th>Luas</th><th>Catatan</th></tr></thead><tbody>
      @foreach($crops as $c)<tr><td><b>{{ $c->commodity }}</b></td><td>{{ $c->planting_period }}</td><td>{{ $c->harvest_period }}</td><td>{{ $c->area }}</td><td class="muted">{{ $c->note }}</td></tr>@endforeach</tbody></table></div>
  @else
    <div class="grid g3">
      @forelse($items as $i)
        <div class="gc"><div class="im">@if($i->image)<img src="{{ asset('storage/'.$i->image) }}" alt="{{ $i->name }}">@else <span>{{ $lbl[$i->type] ?? '' }}</span> @endif</div>
          <div class="bd"><small>{{ $lbl[$i->type] }}@if($i->type!=='galeri') · <span style="color:{{ $i->availability==='habis'?'#ff9aa0':'var(--lime2)' }}">{{ $av[$i->availability][1] ?? '' }}</span>@endif</small>
            <b>{{ $i->name }}</b><p class="muted small" style="margin:0">{{ $i->description }}</p>
            @if($i->producer)<div class="small">Produsen: {{ $i->producer }}</div>@endif
            @if($i->price)<div><span class="badge">{{ $i->price }}</span></div>@endif
            @if($i->min_order)<div class="small muted">{{ $i->min_order }}</div>@endif
            @if($i->address)<div class="small muted">{{ $i->address }}</div>@endif
            @if($i->contact)<a class="btn sm" style="margin-top:auto;align-self:flex-start" href="https://wa.me/{{ preg_replace('/\D/','',preg_replace('/^0/','62',$i->contact)) }}" target="_blank" rel="noopener">Pesan · {{ $i->contact }}</a>@endif
          </div></div>
      @empty <p class="muted">Belum ada data.</p> @endforelse
    </div>
  @endif
</div>
@endsection

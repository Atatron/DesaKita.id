@extends('layouts.app')
@section('title','Galpot')
@section('content')
<div class="page-head"><div class="wrap"><h1>Galpot — Galeri Potensi Desa</h1><p>Wisata, UMKM, supplier, galeri kegiatan, dan informasi tanam-panen.</p></div></div>
<div class="wrap">
  <div class="tabs">
    @foreach(['wisata'=>'🏞️ Wisata','umkm'=>'🛍️ UMKM','supplier'=>'🚚 Supplier','galeri'=>'📸 Galeri','tani'=>'🌾 Tanam-Panen'] as $k=>$l)
      <a class="{{ $tab===$k?'on':'' }}" href="{{ route('galpot',['tab'=>$k]) }}">{{ $l }}</a>@endforeach
  </div>
  @if($tab==='tani')
    <div class="card tbl"><table><thead><tr><th>Komoditas</th><th>Masa Tanam</th><th>Masa Panen</th><th>Luas</th><th>Catatan</th></tr></thead><tbody>
      @foreach($crops as $c)<tr><td><b>{{ $c->commodity }}</b></td><td>{{ $c->planting_period }}</td><td>{{ $c->harvest_period }}</td><td>{{ $c->area }}</td><td class="muted">{{ $c->note }}</td></tr>@endforeach
    </tbody></table></div>
  @else
    <div class="grid g3">
      @forelse($items as $i)
        <div class="card"><div class="thumb">@if($i->image)<img src="{{ asset('storage/'.$i->image) }}" alt="{{ $i->name }}">@else {{ ['wisata'=>'🏞️','umkm'=>'🛍️','supplier'=>'🚚','galeri'=>'📸'][$i->type] }} @endif</div>
          <h3 style="font-size:1.08rem">{{ $i->name }}</h3><p class="muted small">{{ $i->description }}</p>
          @if($i->price)<div><span class="badge amber">{{ $i->price }}</span></div>@endif
          @if($i->address)<div class="small muted" style="margin-top:6px">📍 {{ $i->address }}</div>@endif
          @if($i->contact)<a class="btn sec sm" style="margin-top:10px" href="https://wa.me/{{ preg_replace('/\D/','',preg_replace('/^0/','62',$i->contact)) }}" target="_blank" rel="noopener">Hubungi {{ $i->contact }}</a>@endif
        </div>
      @empty <p class="muted">Belum ada data.</p> @endforelse
    </div>
  @endif
</div>
@endsection

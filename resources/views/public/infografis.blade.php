@extends('layouts.app')
@section('title','Infografis')
@section('ownhead','1')
@push('head')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">@endpush
@section('content')
@php
  $S = fn($k,$d=null) => \App\Models\Setting::get($k,$d);
  $g = fn($c) => $stats[$c] ?? collect();
  $nf = fn($v,$d=0) => number_format($v,$d,',','.');
  $sub = ['peta'=>'Peta Desa','profil'=>'Profil Desa','sdgs'=>'SDGs Desa'][$tab];
  $wil = $g('wilayah')->keyBy('label'); $pen = $g('penduduk')->keyBy('label');
  $jobs = $g('pekerjaan')->sortByDesc('value'); $jobTotal = max(1,$jobs->sum('value'));
@endphp
<div class="shell">
  <div class="phead"><a class="pill" href="{{ route('home') }}">‹ Kembali</a><div class="tt"><b>Infografis Desa</b><span>{{ $sub }}</span></div></div>

  @if($tab==='peta')
    <div class="map-ui"><div class="s"><input type="text" id="msearch" placeholder="Cari Puskesmas Terdekat..."></div><div id="map"></div></div>
    <div class="chips2" id="mchips">@foreach(['semua'=>'Semua','pemerintahan'=>'Pemerintahan','pendidikan'=>'Pendidikan','kesehatan'=>'Kesehatan','wisata'=>'Wisata','ekonomi'=>'UMKM & Ekonomi'] as $k=>$l)<button data-c="{{ $k }}" class="{{ $k==='semua'?'on':'' }}">{{ $l }}</button>@endforeach</div>
    <div class="card"><b>{{ $S('village_name') }}</b><div class="muted small">{{ $S('district') }}, {{ $S('regency') }}, {{ $S('province') }}</div><div id="plist" style="margin-top:10px"></div>
      <div class="muted small" style="margin-top:8px">Titik lokasi diverifikasi & dimoderasi Admin Desa. Koordinat contoh (dummy).</div></div>

  @elseif($tab==='profil')
    <details class="acc" open><summary>Luas Wilayah</summary><div class="body">
      <div class="big">{{ $nf($wil['Luas Wilayah']->value ?? 0,1) }} <small>Ha</small></div>
      <div style="margin:4px 0 14px"><b style="color:var(--lime)">{{ $nf($wil['Jumlah Dusun']->value ?? 0) }}</b> Dusun | <b style="color:var(--lime)">{{ $nf($wil['Jumlah RW']->value ?? 0) }}</b> RW | <b style="color:var(--lime)">{{ $nf($wil['Jumlah RT']->value ?? 0) }}</b> RT</div>
      @php $landTotal=max(1,$g('lahan')->sum('value')); @endphp
      @foreach($g('lahan')->sortByDesc('value') as $s)<div class="hbar"><div class="n"><i style="width:{{ $s->value/$landTotal*100 }}%"></i><span>{{ $s->label }}</span></div><div class="p">{{ $nf($s->value) }} Ha</div></div>@endforeach
    </div></details>

    <details class="acc"><summary>Total Penduduk</summary><div class="body">
      <div class="big">{{ $nf($pen['Total Penduduk']->value ?? 0) }} <small>Jiwa</small></div>
      <div class="muted" style="margin-bottom:6px">{{ $nf($pen['Laki-laki']->value ?? 0) }} laki-laki · {{ $nf($pen['Perempuan']->value ?? 0) }} perempuan · {{ $nf($pen['Kepala Keluarga']->value ?? 0) }} KK</div>
      @php $maxAge=max(1,$g('umur')->max('value')); $topAge=$g('umur')->sortByDesc('value')->first(); @endphp
      <div class="cols">@foreach($g('umur') as $s)<div class="{{ $s->id===$topAge?->id?'hi':'' }}"><i style="height:{{ $s->value/$maxAge*100 }}%"></i>{{ $s->label }}</div>@endforeach</div>
      <h4 style="margin:18px 0 4px;color:#fff">Tingkat Pendidikan</h4>
      @php $eduTotal=max(1,$g('pendidikan')->sum('value')); @endphp
      @foreach($g('pendidikan') as $s)<div class="hbar"><div class="n"><i style="width:{{ $s->value/$eduTotal*100 }}%"></i><span>{{ $s->label }}</span></div><div class="p">{{ round($s->value/$eduTotal*100,1) }}%</div></div>@endforeach
    </div></details>

    <details class="acc"><summary>Profesi</summary><div class="body">
      @foreach($jobs->take(12) as $k=>$s)<div class="hbar {{ $k===0?'top':'' }}"><div class="n"><i style="width:{{ $s->value/$jobs->first()->value*100 }}%"></i><span>{{ $s->label }}</span></div><div class="p">{{ round($s->value/$jobTotal*100,1) }}%</div></div>@endforeach
      <div class="muted small" style="margin-top:8px">Persentase dari seluruh penduduk tercatat ({{ $nf($jobTotal) }} orang).</div>
    </div></details>

    <details class="acc"><summary>Fasilitas & Layanan</summary><div class="body"><div class="grid g2" style="margin-top:12px">
      @foreach($g('fasilitas') as $s)<div class="row-between" style="padding:6px 0;border-bottom:1px solid var(--line)"><span>{{ $s->label }}</span><b style="color:var(--lime)">{{ $nf($s->value) }}</b></div>@endforeach</div></div></details>

    <div class="card" style="margin-top:14px"><div class="small" style="color:var(--lime);font-weight:500;letter-spacing:.05em">VISI & VALUE DESA</div><h3 style="margin:6px 0">Visi Desa {{ $S('village_name') }}</h3><p class="muted">“{{ $S('vision') }}”</p><a class="pill" href="{{ route('profil') }}">Profil lengkap →</a></div>

  @else
    @php $sd=$g('sdgs'); $avg=$sd->count()?round($sd->avg('value'),1):null; @endphp
    <div class="card"><div class="small" style="color:var(--lime);font-weight:500">SDGs DESA</div><h2 style="margin:6px 0">Desa berkelanjutan, warga sejahtera.</h2><p class="muted">18 tujuan untuk masa depan desa yang inklusif, tangguh, dan lestari.</p>
      @if($avg)<div class="idx"><div class="ring" style="--v:{{ $avg }}"><span>{{ str_replace('.',',',$avg) }}</span></div><div><b>Indeks SDGs Desa</b><div class="muted small">dari 100 (data contoh)</div></div></div>@else<span class="badge gray">Data capaian belum tersedia</span>@endif</div>
    <h3 style="margin:24px 0 12px">Tujuan SDGs Desa</h3>
    <div class="grid g2">@foreach($sd as $k=>$s)<div class="sdg"><small>{{ sprintf('%02d',$k+1) }}</small><b>{{ $s->label }}</b><div class="bar"><i style="width:{{ $s->value }}%"></i></div><div class="muted small" style="margin-top:4px">{{ str_replace('.',',',$s->value+0) }}</div></div>@endforeach</div>
  @endif

  <div class="seg {{ $tab==='peta'?'':'' }}">
    @foreach(['peta'=>['Peta','map'],'profil'=>['Profil','profile'],'sdgs'=>['SDGs','leaf']] as $k=>[$l,$ic])
      <a class="{{ $tab===$k?'on':'' }}" href="{{ route('infografis',['tab'=>$k]) }}">@include('partials.icon',['n'=>$ic]) {{ $l }}</a>@endforeach
  </div>
</div>
@endsection
@push('scripts')
@if($tab==='peta')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const pts=@json($points);
const icons={pemerintahan:'',pendidikan:'',kesehatan:'',wisata:'',ekonomi:'',fasilitas:''};
if(window.L){
 const m=L.map('map').setView([{{ (float)$S('map_lat',-6.02) }},{{ (float)$S('map_lng',106.57) }}],15);
 L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png',{attribution:'© OpenStreetMap © CARTO'}).addTo(m);
 const layer=L.layerGroup().addTo(m); let cat='semua', q='';
 function draw(){layer.clearLayers();const list=document.getElementById('plist');list.innerHTML='';
  pts.filter(p=>(cat==='semua'||p.category===cat)&&p.name.toLowerCase().includes(q)).forEach((p,ix)=>{
   const mk=L.marker([p.lat,p.lng],{icon:L.divIcon({className:'dk-pinmk',iconSize:[22,22],iconAnchor:[11,11]})}).addTo(layer).bindPopup('<b>'+p.name+'</b><br>'+(p.description||''));
   const d=document.createElement('div');d.className='place';d.innerHTML='<span class="pi">'+(icons[p.category]||'')+'</span><div><b>'+p.name+'</b><div class="muted small">'+(p.description||'')+'</div></div>';
   const el=mk.getElement(); if(el) el.style.setProperty('--d',(ix*90)+'ms');
   d.onmouseenter=()=>{const e=mk.getElement(); if(e) e.classList.add('hi')}; d.onmouseleave=()=>{const e=mk.getElement(); if(e) e.classList.remove('hi')};
   d.onclick=()=>{m.setView([p.lat,p.lng],17);mk.openPopup();window.scrollTo({top:0,behavior:'smooth'})};list.appendChild(d);});}
 document.querySelectorAll('#mchips button').forEach(b=>b.onclick=()=>{document.querySelectorAll('#mchips button').forEach(x=>x.classList.remove('on'));b.classList.add('on');cat=b.dataset.c;draw()});
 document.getElementById('msearch').oninput=e=>{q=e.target.value.toLowerCase();draw()};
 draw();
}
</script>
@endif
@endpush

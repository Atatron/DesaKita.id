@extends('layouts.app')
@section('title','Infografis')
@push('head')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">@endpush
@section('content')
@php $S = fn($k,$d=null) => \App\Models\Setting::get($k,$d); @endphp
<div class="page-head"><div class="wrap"><h1>Infografis Desa</h1><p>Profil wilayah, kependudukan, pekerjaan, SDGs, dan peta desa.</p></div></div>
<div class="wrap">
  <div class="grid g4 keep">
    @foreach(($stats['wilayah'] ?? collect()) as $s)<div class="card stat"><b>{{ rtrim(rtrim(number_format($s->value,2,',','.'),'0'),',') }}</b><span>{{ $s->label }} {{ $s->unit }}</span></div>@endforeach
    @foreach(($stats['penduduk'] ?? collect()) as $s)<div class="card stat"><b>{{ number_format($s->value,0,',','.') }}</b><span>{{ $s->label }} {{ $s->unit }}</span></div>@endforeach
  </div>

  <div class="grid g2" style="margin-top:22px">
    <div class="card"><h3>👷 Mata Pencaharian</h3><canvas id="chJob" height="220"></canvas></div>
    <div class="card"><h3>🎯 Indeks SDGs Desa</h3>
      @foreach(($stats['sdgs'] ?? collect()) as $s)
        <div style="margin:12px 0"><div class="row-between small"><b>{{ $s->label }}</b><span>{{ number_format($s->value,1,',','.') }}</span></div><div class="bar"><i style="width:{{ min(100,$s->value) }}%"></i></div></div>
      @endforeach
    </div>
  </div>

  <div class="card" style="margin-top:22px"><h3>🗺️ Peta Desa</h3><div id="map"></div>
    <div class="muted small" style="margin-top:8px">Titik lokasi diverifikasi & dimoderasi oleh Admin Desa.</div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const jobs=@json(($stats['pekerjaan'] ?? collect())->map(fn($s)=>['l'=>$s->label,'v'=>$s->value])->values());
if(window.Chart){new Chart(document.getElementById('chJob'),{type:'doughnut',data:{labels:jobs.map(j=>j.l),datasets:[{data:jobs.map(j=>j.v),backgroundColor:['#0b5d4b','#10806a','#3bb89c','#f5a524','#2f6fdb','#a78bfa','#d64545','#8aa39b']}]},options:{plugins:{legend:{position:'bottom'}}}});}
const pts=@json($points);
if(window.L){const m=L.map('map').setView([{{ (float)$S('map_lat',-6.3) }},{{ (float)$S('map_lng',107.2) }}],14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(m);
pts.forEach(p=>L.marker([p.lat,p.lng]).addTo(m).bindPopup('<b>'+p.name+'</b><br>'+p.category+'<br>'+(p.description||'')));}
</script>
@endpush

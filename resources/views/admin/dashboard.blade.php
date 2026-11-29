@extends('admin.layout')
@section('title','Dashboard')
@section('content')
@php
  $u=auth()->user(); $h=(int)now('Asia/Jakarta')->format('G');
  $sapa=$h<11?'pagi':($h<15?'siang':($h<18?'sore':'malam'));
  $S=fn($k)=>\App\Models\Setting::get($k);
  $tiles=[
    ['E-Surat',"$verif verifikasi, $tte tanda tangan",'doc',$letterCount,route('admin.letters')],
    ['Pengaduan',"$openComplaints aduan belum selesai",'mega',$openComplaints,route('admin.complaints')],
    ['Pesan',"$unread pesan kontak belum dibaca",'mail',$unread,route('admin.messages')],
    $super ? ['Voting',"$openPolls voting & survei sedang dibuka",'vote',$openPolls,route('admin.crud.index','polls')]
           : ['Akun Warga',"$wargaCount akun warga terdaftar",'id',$wargaCount,route('admin.crud.index','warga')],
  ];
@endphp
<section class="dk-photo dk-hero" style="--photo:url({{ asset('img/dk/aerial-marga-mulya.jpg') }})">
  <div>
    <h1 class="dk-h1-fluid">Selamat {{ $sapa }},<br>{{ $u->name }}</h1>
    <p class="dk-lead" style="margin-top:10px">{{ $waiting>0 ? "Ada $waiting hal yang menunggu keputusan Anda hari ini." : 'Tidak ada yang menunggu keputusan Anda hari ini.' }}</p>
  </div>
  <div class="dk-glass dk-info" style="width:clamp(400px,26vw,600px);max-width:100%">
    <div class="dk-info__top"><span class="dk-pin">@include('partials.aicon',['n'=>'pin'])</span>
      <div><b>{{ $S('village_name') }}, {{ \Illuminate\Support\Str::of($S('regency'))->replace('Kabupaten ','') }}</b>
      <small>@include('partials.aicon',['n'=>'clock'])Kantor desa buka {{ $S('office_hours') }}</small></div></div>
    <div class="dk-info__foot"><strong>{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</strong>Login terakhir {{ $u->last_login_at?->timezone('Asia/Jakarta')->format('H.i') ?? '-' }}</div>
  </div>
</section>

<section class="dk-tiles">
  @foreach($tiles as [$t,$sub,$ic,$num,$url])
  <a class="dk-glass dk-tile" href="{{ $url }}"><h3>{{ $t }}</h3><p>{{ $sub }}</p>
    <span class="art">@include('partials.aicon',['n'=>$ic])<span class="num">{{ $num }}</span></span>
    <span class="dk-visit"><span class="dk-btn dk-btn--pill">Buka</span><span class="dk-knob">@include('partials.aicon',['n'=>'arrow'])</span></span></a>
  @endforeach
</section>

<section class="dk-cols">
  <div class="dk-glass dk-panel" style="background:var(--surface-100)">
    <div class="dk-panel__head"><h2>Antrian</h2><a href="{{ route('admin.letters') }}">Lihat semua</a></div>
    <div class="dk-scroll"><table class="dk-table">
      <thead><tr><th>Permohonan</th><th>Warga</th><th>Layanan</th><th>Status</th><th></th></tr></thead><tbody>
      @forelse($queue as $q)
        <tr><td class="t">{{ $q['title'] }}</td><td class="m">{{ $q['who'] }}</td><td class="m">{{ $q['kind'] }}</td>
          <td><span class="dk-status dk-status--{{ $q['tone'] }}">{{ $q['status'] }}</span></td>
          <td><a class="dk-btn dk-btn--sm {{ $q['primary']?'dk-btn--primary':'dk-btn--pill' }}" href="{{ $q['url'] }}">{{ $q['btn'] }}</a></td></tr>
      @empty<tr><td colspan="5" class="m">Antrian kosong.</td></tr>@endforelse
      </tbody></table></div>
  </div>
  <div class="dk-glass dk-panel" style="background:var(--surface-100)">
    @if($super)
      <div class="dk-panel__head"><h2>Voting &amp; survei</h2><a href="{{ route('admin.crud.index','polls') }}">Kelola</a></div>
      <ul class="dk-rows">
      @forelse($polls as $p)
        <li><div><b>{{ $p->question }}</b><span>{{ $p->votes->count() ? $p->votes->count().' suara' : 'Belum ada suara' }} · {{ $p->is_open?'dibuka':'ditutup' }}</span></div>
          <a class="dk-knob" href="{{ route('admin.poll.results',$p) }}" aria-label="Lihat hasil">@include('partials.aicon',['n'=>'arrow'])</a></li>
      @empty<li><span>Belum ada voting.</span></li>@endforelse
      </ul>
    @else
      <div class="dk-panel__head"><h2>Pesan terbaru</h2><a href="{{ route('admin.messages') }}">Lihat semua</a></div>
      <ul class="dk-rows">
      @forelse($messages as $m)
        <li><div><b>{{ $m->subject ?: $m->name }}</b><span>{{ $m->name }} · {{ $m->created_at->translatedFormat('d M') }}</span></div>
          <a class="dk-knob" href="{{ route('admin.messages') }}" aria-label="Buka pesan">@include('partials.aicon',['n'=>'arrow'])</a></li>
      @empty<li><span>Belum ada pesan.</span></li>@endforelse
      </ul>
    @endif
    <div class="dk-totals"><div><div class="big">{{ $wargaCount }}</div><div class="cap">Akun warga</div></div><div><div class="big">{{ $newsCount }}</div><div class="cap">Berita terbit</div></div></div>
  </div>
</section>
@endsection

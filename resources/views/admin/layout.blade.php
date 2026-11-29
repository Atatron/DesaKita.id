@php
  $u=auth()->user(); $groups=config('cms.groups'); $res=config('cms.resources');
  $nb=[
    'letters'=>\App\Models\Letter::where('status',$u->isSuperAdmin()?'diverifikasi':'diajukan')->count(),
    'complaints'=>\App\Models\Complaint::where('status','!=','selesai')->count(),
    'messages'=>\App\Models\ContactMessage::where('is_read',false)->count(),
  ];
  $nav=function($url,$on,$icon,$label,$n=0){
    return '<a href="'.$url.'"'.($on?' aria-current="page"':'').'>'.view('partials.aicon',['n'=>$icon])->render().e($label).($n?'<span class="n">'.$n.'</span>':'').'</a>';
  };
@endphp
<!doctype html><html lang="id" data-theme="dark"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') — CMS DesaKita</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}"><link rel="stylesheet" href="{{ asset('css/site.css') }}"><link rel="stylesheet" href="{{ asset('css/dk/tokens.css') }}"><link rel="stylesheet" href="{{ asset('css/dk/bundle.css') }}"><link rel="stylesheet" href="{{ asset('css/admin.css') }}"><link rel="stylesheet" href="{{ asset('css/motion.css') }}"></head>
<body class="adm-body"><div class="dk dk-shell">
<aside class="dk-side">
  <a class="dk-brand" href="{{ route('admin.dashboard') }}"><img class="mark" src="{{ asset('img/dk/desakita-mark-white.png') }}" alt=""><img class="word" src="{{ asset('img/dk/desakita-wordmark-white.png') }}" alt="desakita"></a>
  <nav class="dk-nav" aria-label="Menu admin">
    {!! $nav(route('admin.dashboard'),request()->routeIs('admin.dashboard'),'dash','Dashboard') !!}
    <p>Operasional</p>
    {!! $nav(route('admin.letters'),request()->routeIs('admin.letters'),'doc',$u->isSuperAdmin()?'Persetujuan E-Surat':'Verifikasi E-Surat',$nb['letters']) !!}
    {!! $nav(route('admin.complaints'),request()->routeIs('admin.complaints'),'mega','Pengaduan Warga',$nb['complaints']) !!}
    {!! $nav(route('admin.messages'),request()->routeIs('admin.messages'),'mail','Pesan Kontak',$nb['messages']) !!}
    @foreach($groups as $g=>$keys)
      @php $vis=array_filter($keys, fn($k)=>in_array($u->role,$res[$k]['roles'],true)); @endphp
      @if($vis)<p>{{ $g }}</p>@foreach($vis as $k){!! $nav(route('admin.crud.index',$k),request()->route('resource')===$k,$res[$k]['icon'],$res[$k]['title']) !!}@endforeach @endif
    @endforeach
    @if($u->isSuperAdmin())<p>Sistem</p>{!! $nav(route('admin.settings'),request()->routeIs('admin.settings'),'gear','Profil & Pengaturan Desa') !!}@endif
    <p>&nbsp;</p>
    <a href="{{ route('home') }}" target="_blank">@include('partials.aicon',['n'=>'globe'])Lihat situs</a>
  </nav>
  <div class="dk-me">
    @if(str_contains($u->name,'Eurico'))<img src="{{ asset('img/dk/avatar-eurico.jpg') }}" alt="">@else<span class="ini">{{ mb_strtoupper(mb_substr($u->name,0,1)) }}</span>@endif
    <div><b>{{ $u->name }}</b><span>{{ $u->isSuperAdmin()?'Super Admin':'Admin Desa' }}</span></div>
    <form method="post" action="{{ route('logout') }}" style="margin-left:auto">@csrf<button class="dk-knob out" aria-label="Keluar" title="Keluar">@include('partials.aicon',['n'=>'out'])</button></form>
  </div>
</aside>
<main class="dk-main main-a">
  @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="flash bad">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</main></div><script src="{{ asset('js/motion.js') }}" defer></script></body></html>

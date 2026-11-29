@php $u=auth()->user(); $groups=config('cms.groups'); $res=config('cms.resources'); @endphp
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') — CMS DesaKita</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body><div class="adm">
<aside class="side">
  <a class="brand" href="{{ route('admin.dashboard') }}"><img class="logo-img" src="{{ asset('img/mark.png') }}" alt=""> CMS DesaKita</a>
  <div class="small" style="padding:0 10px 8px">{{ $u->name }}<br><span class="badge amber">{{ $u->isSuperAdmin()?'Super Admin':'Admin Desa' }}</span></div>
  <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard')?'on':'' }}">Dashboard</a>
  <h6>Operasional</h6>
  <a href="{{ route('admin.letters') }}" class="{{ request()->routeIs('admin.letters')?'on':'' }}">{{ $u->isSuperAdmin()?'Persetujuan E-Surat':'Verifikasi E-Surat' }}</a>
  <a href="{{ route('admin.complaints') }}" class="{{ request()->routeIs('admin.complaints')?'on':'' }}">Pengaduan Warga</a>
  <a href="{{ route('admin.messages') }}" class="{{ request()->routeIs('admin.messages')?'on':'' }}">✉Pesan Kontak</a>
  @foreach($groups as $g=>$keys)
    @php $vis=array_filter($keys, fn($k)=>in_array($u->role,$res[$k]['roles'],true)); @endphp
    @if($vis)<h6>{{ $g }}</h6>@foreach($vis as $k)<a href="{{ route('admin.crud.index',$k) }}" class="{{ request()->route('resource')===$k?'on':'' }}">{{ $res[$k]['icon'] }} {{ $res[$k]['title'] }}</a>@endforeach @endif
  @endforeach
  @if($u->isSuperAdmin())<h6>Sistem</h6><a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings')?'on':'' }}">Profil & Pengaturan Desa</a>@endif
  <h6>&nbsp;</h6><a href="{{ route('home') }}" target="_blank">Lihat situs</a>
  <form method="post" action="{{ route('logout') }}">@csrf<button class="btn sm sec" style="margin:10px">Keluar</button></form>
</aside>
<div class="main-a">
  @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="flash bad">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</div></div></body></html>

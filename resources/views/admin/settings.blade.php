@extends('admin.layout')
@section('title','Pengaturan Desa')
@section('content')
<div class="adm-top"><h1>⚙️ Profil & Pengaturan Desa</h1></div>
<form method="post" action="{{ route('admin.settings.save') }}">@csrf
@foreach($groups as $g=>$fields)
  <div class="card" style="margin-bottom:18px;max-width:820px"><h3>{{ $g }}</h3>
  @foreach($fields as $k=>[$type,$label])
    @php $v=\App\Models\Setting::get($k); @endphp
    @if($type==='checkbox')<label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="{{ $k }}" value="1" {{ $v==='1'?'checked':'' }}> {{ $label }}</label>
    @else<label>{{ $label }}</label>@if($type==='textarea')<textarea name="{{ $k }}" rows="4">{{ $v }}</textarea>@else<input type="text" name="{{ $k }}" value="{{ $v }}">@endif @endif
  @endforeach</div>
@endforeach
<button class="btn">Simpan pengaturan</button></form>
@endsection

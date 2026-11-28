@extends('admin.layout')
@section('title',$cfg['title'])
@section('content')
<div class="adm-top"><h1>{{ $cfg['icon'] }} {{ $row ? 'Ubah' : 'Tambah' }} — {{ $cfg['title'] }}</h1><a class="btn sm ghost" href="{{ route('admin.crud.index',$cfg['key']) }}">← Kembali</a></div>
<div class="card" style="max-width:760px">
<form method="post" enctype="multipart/form-data" action="{{ $row ? route('admin.crud.update',[$cfg['key'],$row->id]) : route('admin.crud.store',$cfg['key']) }}">@csrf @if($row)@method('PUT')@endif
@foreach($cfg['fields'] as $name=>$f)
  @php $type=$f[0]; $val=old($name, $row ? $row->$name : ($f['default'] ?? null)); if($val instanceof \Carbon\Carbon) $val=$val->format($type==='datetime'?'Y-m-d\TH:i':'Y-m-d'); @endphp
  @if($type==='checkbox')
    <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="{{ $name }}" value="1" {{ $val ? 'checked' : '' }}> {{ $f[1] }}</label>
  @else
    <label>{{ $f[1] }} @if(!empty($f['required']))<span style="color:var(--red)">*</span>@endif</label>
    @if($type==='textarea')<textarea name="{{ $name }}" rows="{{ $f['rows'] ?? 3 }}">{{ $val }}</textarea>
    @elseif($type==='select')<select name="{{ $name }}">@foreach($f['options'] as $k=>$l)<option value="{{ $k }}" {{ (string)$val===(string)$k?'selected':'' }}>{{ $l }}</option>@endforeach</select>
    @elseif($type==='image')@if($row && $row->$name)<img src="{{ asset('storage/'.$row->$name) }}" style="max-height:90px;border-radius:12px;display:block;margin-bottom:6px" alt="">@endif<input type="file" name="{{ $name }}" accept="image/*">
    @elseif($type==='password')<input type="password" name="{{ $name }}" autocomplete="new-password" placeholder="{{ $row ? 'Kosongkan bila tidak diubah' : '' }}">
    @else<input type="{{ $type==='datetime'?'datetime-local':$type }}" name="{{ $name }}" value="{{ $val }}" @if($type==='number') step="{{ $f['step'] ?? 'any' }}" @endif>
    @endif
  @endif
@endforeach
<p style="margin-top:20px"><button class="btn">Simpan</button></p></form></div>
@endsection

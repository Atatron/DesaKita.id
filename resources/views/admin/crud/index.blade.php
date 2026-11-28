@extends('admin.layout')
@section('title',$cfg['title'])
@section('content')
@php $enumLabels=[]; foreach($cfg['fields'] as $n=>$f) if($f[0]==='select') $enumLabels[$n]=$f['options']; @endphp
<div class="adm-top"><h1>{{ $cfg['icon'] }} {{ $cfg['title'] }}</h1>
  <div class="inline"><form class="inline" method="get"><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari…"><button class="btn sm sec">Cari</button></form>
  <a class="btn sm" href="{{ route('admin.crud.create',$cfg['key']) }}">+ Tambah</a></div></div>
<div class="card tbl"><table><thead><tr>@foreach($cfg['columns'] as $l)<th>{{ $l }}</th>@endforeach<th></th></tr></thead><tbody>
@forelse($rows as $r)
  <tr>@foreach($cfg['columns'] as $k=>$l)
    @php $v=$r->$k; @endphp
    <td>@if(is_bool($v)||in_array($k,['is_active','is_open','is_published']))<span class="badge {{ $v?'':'gray' }}">{{ $v?'Ya':'Tidak' }}</span>
        @elseif($v instanceof \Carbon\Carbon){{ $v->translatedFormat('d M Y') }}
        @elseif(isset($enumLabels[$k])){{ $enumLabels[$k][$v] ?? $v }}
        @elseif(is_numeric($v) && in_array($k,['planned','realized','amount_per_recipient'])){{ number_format($v,0,',','.') }}
        @else{{ \Illuminate\Support\Str::limit((string)$v,60) }}@endif</td>
  @endforeach
  <td class="inline">@if($cfg['key']==='polls')<a class="btn sm ghost" href="{{ route('admin.poll.results',$r) }}">Hasil</a>@endif
    <a class="btn sm sec" href="{{ route('admin.crud.edit',[$cfg['key'],$r->id]) }}">Ubah</a>
    <form method="post" action="{{ route('admin.crud.destroy',[$cfg['key'],$r->id]) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn sm danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="{{ count($cfg['columns'])+1 }}" class="muted">Belum ada data.</td></tr>@endforelse
</tbody></table>{{ $rows->links() }}</div>
@endsection

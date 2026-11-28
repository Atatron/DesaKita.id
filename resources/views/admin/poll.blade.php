@extends('admin.layout')
@section('title','Hasil Voting')
@section('content')
@php $opts=$poll->optionList(); $total=$poll->votes->count(); @endphp
<div class="adm-top"><h1>🗳️ Hasil: {{ $poll->question }}</h1><a class="btn sm ghost" href="{{ route('admin.crud.index','polls') }}">← Kembali</a></div>
<div class="card" style="max-width:640px"><p class="muted">{{ $poll->description }} · {{ $total }} suara · {{ $poll->is_open?'dibuka':'ditutup' }}</p>
@foreach($opts as $i=>$o)@php $c=$poll->votes->where('option_index',$i)->count();@endphp
<div style="margin:12px 0"><div class="row-between"><span>{{ $o }}</span><b>{{ $c }} ({{ $total?round($c/$total*100):0 }}%)</b></div><div class="bar"><i style="width:{{ $total?$c/$total*100:0 }}%"></i></div></div>@endforeach</div>
@endsection

@extends('admin.layout')
@section('title','E-Surat')
@section('content')
@php $super=auth()->user()->isSuperAdmin(); @endphp
<div class="adm-top"><h1>📄 {{ $super?'Persetujuan & TTE E-Surat':'Verifikasi E-Surat' }}</h1>
  <form class="inline" method="get"><select name="status" onchange="this.form.submit()"><option value="">Semua status</option>@foreach(['diajukan','perlu_revisi','diverifikasi','terbit'] as $s)<option value="{{ $s }}" {{ $status===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></form></div>
<div class="card tbl"><table><thead><tr><th>Tiket</th><th>Pemohon</th><th>Surat</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
@forelse($rows as $l)
<tr><td>{{ $l->ticket }}<div class="muted small">{{ $l->created_at->translatedFormat('d M Y') }}</div></td><td>{{ $l->user->name }}<div class="muted small">NIK {{ $l->user->nik }}</div></td>
<td><b>{{ $l->type }}</b><div class="muted small">{{ $l->purpose }}</div>@if($l->note)<div class="small" style="color:var(--red)">Catatan: {{ $l->note }}</div>@endif @if($l->letter_number)<div class="small">No. {{ $l->letter_number }}</div>@endif</td>
<td><span class="badge">{{ $l->status }}</span></td>
<td>
  @if($l->status==='diajukan')
    <form method="post" action="{{ route('admin.letters.action',$l) }}" class="inline">@csrf <input type="text" name="note" placeholder="Catatan revisi">
      <button name="action" value="verifikasi" class="btn sm">✔ Valid, teruskan ke Super Admin</button><button name="action" value="revisi" class="btn sm amber">Minta revisi</button></form>
  @elseif($l->status==='diverifikasi')
    @if($super)<form method="post" action="{{ route('admin.letters.action',$l) }}" class="inline">@csrf <input type="text" name="note" placeholder="Catatan (jika dikembalikan)">
      <button name="action" value="terbitkan" class="btn sm">✍ Setujui & TTE</button><button name="action" value="kembalikan" class="btn sm danger">Kembalikan</button></form>
    @else<span class="muted small">Menunggu TTE Super Admin</span>@endif
  @elseif($l->status==='terbit')<a href="{{ route('verifikasi',$l->verify_code) }}" target="_blank">Lihat verifikasi</a>@endif
</td></tr>
@empty<tr><td colspan="5" class="muted">Tidak ada pengajuan.</td></tr>@endforelse
</tbody></table>{{ $rows->links() }}</div>
@endsection

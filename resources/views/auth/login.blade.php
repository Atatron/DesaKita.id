@extends('layouts.app')
@section('title','Masuk Warga')
@section('content')
<div class="wrap"><div class="login-box">
  <div class="card">
    @auth
      @if(auth()->user()->must_change_password)
        <h2>🔑 Aktivasi Akun</h2><p class="muted">Selamat datang, <b>{{ auth()->user()->name }}</b>. Buat kata sandi baru untuk mengaktifkan akun Anda.</p>
        <form method="post" action="{{ route('aktivasi') }}">@csrf
          <label>Kata sandi baru (min. 8 karakter)</label><input type="password" name="password" required>@error('password')<div class="err">{{ $message }}</div>@enderror
          <label>Ulangi kata sandi</label><input type="password" name="password_confirmation" required>
          <p><button class="btn">Aktifkan akun</button></p></form>
      @else
        <p>Anda sudah masuk. <a href="{{ route('pelayanan') }}">Ke halaman Pelayanan →</a></p>
      @endif
    @else
      <h2>Masuk Warga</h2><p class="muted small">Akun dibuat oleh Perangkat Desa. Gunakan NIK dan kata sandi awal dari kantor desa; Anda akan diminta menggantinya saat pertama masuk.</p>
      <form method="post" action="{{ route('login') }}">@csrf
        <label>NIK</label><input type="text" name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" required>@error('nik')<div class="err">{{ $message }}</div>@enderror
        <label>Kata sandi</label><input type="password" name="password" required>
        <p><button class="btn" style="width:100%;justify-content:center">Masuk</button></p></form>
    @endauth
  </div>
</div></div>
@endsection

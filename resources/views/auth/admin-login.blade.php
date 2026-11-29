<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk Perangkat Desa — DesaKita</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body style="background:linear-gradient(160deg,#0b5d4b,#17967d);min-height:100vh">
<div class="login-box"><div class="card">
  <div class="center"><img class="logo-img" style="margin:auto;display:block" src="{{ asset('img/mark.png') }}" alt=""><h2 style="margin-top:10px">CMS DesaKita</h2><p class="muted small">Khusus Super Admin & Admin Desa</p></div>
  <form method="post" action="{{ route('admin.login') }}">@csrf
    <label>Email / NIP</label><input type="text" name="email" value="{{ old('email') }}" required autofocus>@error('email')<div class="err">{{ $message }}</div>@enderror
    <label>Kata sandi</label><input type="password" name="password" required>
    <p><button class="btn" style="width:100%;justify-content:center">Masuk</button></p></form>
  <p class="center small"><a href="{{ route('home') }}">← Kembali ke situs</a></p>
</div></div></body></html>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Toko Buket Bunga</title>
<style>
:root{--daun:#1f4d3a;--mawar:#b3264a;--latar:#f3f6f2;--teks:#1c2420}
*{box-sizing:border-box}
body{margin:0;font-family:"Trebuchet MS",sans-serif;background:var(--latar);color:var(--teks)}
header{background:var(--daun);color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center}
main{max-width:960px;margin:24px auto;padding:0 16px}
h1,h2{font-family:Georgia,serif}
button,.btn{background:var(--mawar);color:#fff;border:0;border-radius:6px;padding:9px 16px;cursor:pointer;text-decoration:none;font:inherit;display:inline-block}
input{width:100%;padding:10px;margin:5px 0 14px;border:1px solid #bcc8c0;border-radius:6px;font:inherit}
input[type=checkbox]{width:auto}
.box{background:#fff;border-radius:10px;padding:20px;border:1px solid #dde5df}
.sempit{max-width:400px;margin:40px auto}
.stat{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:20px}
.stat b{display:block;font-size:28px;color:var(--daun)}
.tabel{overflow-x:auto}
table{width:100%;border-collapse:collapse}
td,th{padding:10px;text-align:left;border-bottom:1px solid #e3e9e4}
td img{width:56px;height:56px;object-fit:cover;border-radius:8px}
td form{display:inline}
.ok{color:var(--daun)}.err{color:var(--mawar)}
</style>
</head>
<body>
@auth
<header>
  <strong>Toko Buket Bunga</strong>
  <form method="post" action="{{ route('logout') }}">@csrf <button>Keluar</button></form>
</header>
@endauth
<main>
  @if (session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
  @foreach ($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
  @yield('isi')
</main>
</body>
</html>

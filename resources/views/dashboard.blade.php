@extends('layout')
@section('isi')
<h1>Dashboard</h1>
<div class="stat">
  <div class="box">Jenis buket <b>{{ $total }}</b></div>
  <div class="box">Total stok <b>{{ $stok }}</b></div>
  <div class="box">Stok habis <b>{{ $habis }}</b></div>
</div>
<p><a class="btn" href="{{ route('bouquets.create') }}">Tambah buket</a></p>
<div class="box tabel">
<table>
  <tr><th>Foto</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
  @forelse ($bouquets as $b)
  <tr>
    <td>@if ($b->image)<img src="{{ asset('storage/'.$b->image) }}" alt="{{ $b->name }}">@else 💐 @endif</td>
    <td>{{ $b->name }}</td>
    <td>Rp{{ number_format($b->price, 0, ',', '.') }}</td>
    <td>{{ $b->stock }}</td>
    <td>
      <a href="{{ route('bouquets.edit', $b) }}">Ubah</a>
      <form method="post" action="{{ route('bouquets.destroy', $b) }}" onsubmit="return confirm('Hapus buket ini?')">
        @csrf @method('DELETE') <button>Hapus</button>
      </form>
    </td>
  </tr>
  @empty
  <tr><td colspan="5">Belum ada buket. Klik “Tambah buket” untuk mulai.</td></tr>
  @endforelse
</table>
</div>
@endsection

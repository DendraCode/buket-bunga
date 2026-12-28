@extends('layout')
@section('isi')
<div class="box sempit">
  <h2>{{ $bouquet->exists ? 'Ubah buket' : 'Tambah buket' }}</h2>
  <form method="post" enctype="multipart/form-data"
        action="{{ $bouquet->exists ? route('bouquets.update', $bouquet) : route('bouquets.store') }}">
    @csrf
    @if ($bouquet->exists) @method('PUT') @endif
    <label>Nama <input name="name" value="{{ old('name', $bouquet->name) }}" required></label>
    <label>Harga (Rp) <input type="number" name="price" min="0" value="{{ old('price', $bouquet->price) }}" required></label>
    <label>Stok <input type="number" name="stock" min="0" value="{{ old('stock', $bouquet->stock) }}" required></label>
    <label>Foto (maks. 2 MB) <input type="file" name="image" accept="image/*"></label>
    <button>Simpan</button>
    <a href="{{ route('dashboard') }}">Batal</a>
  </form>
</div>
@endsection

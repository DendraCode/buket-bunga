@extends('layout')
@section('isi')
<div class="box sempit">
  <h1>Masuk ke toko buket</h1>
  <form method="post" action="{{ route('login') }}">
    @csrf
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Password <input type="password" name="password" required></label>
    <p><label><input type="checkbox" name="remember"> Ingat saya</label></p>
    <button>Masuk</button>
  </form>
</div>
@endsection

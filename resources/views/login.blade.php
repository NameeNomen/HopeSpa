@extends('layout')
@section('content')
<div class="card" style="max-width:360px;margin:12vh auto">
  <h2>Masuk Hope Home Spa</h2>
  <form method="post" action="{{ route('login') }}">@csrf
    <label>Nama terapis<input name="username" value="{{ old('username') }}" autocapitalize="none" required autofocus></label>
    <label>Password<input type="password" name="password" required></label>
    <button style="width:100%">Masuk</button>
  </form>
</div>
@endsection

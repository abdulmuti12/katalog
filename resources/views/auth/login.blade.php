@extends('layout')
@section('title', 'Masuk')
@section('content')
<form method="post" action="{{ route('login') }}" class="card narrow">
  @csrf
  <h1>Katalog Peralatan Kantor</h1>
  <label for="email">Email</label>
  <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
  @error('email')<p class="err">{{ $message }}</p>@enderror
  <label for="password">Password</label>
  <input id="password" name="password" type="password" autocomplete="current-password" required>
  @error('password')<p class="err">{{ $message }}</p>@enderror
  <p class="actions" style="margin-top:20px"><button class="btn">Masuk</button></p>
</form>
@endsection

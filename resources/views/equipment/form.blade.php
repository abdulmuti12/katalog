@extends('layout')
@section('title', $equipment->exists ? 'Ubah peralatan' : 'Tambah peralatan')
@section('content')
<form method="post" class="card narrow" action="{{ $equipment->exists ? route('equipment.update', $equipment) : route('equipment.store') }}">
  @csrf
  @if ($equipment->exists) @method('PUT') @endif
  <h1>{{ $equipment->exists ? 'Ubah peralatan' : 'Tambah peralatan' }}</h1>

  <label for="code">Kode</label>
  <input id="code" name="code" maxlength="30" value="{{ old('code', $equipment->code) }}">
  @error('code')<p class="err">{{ $message }}</p>@enderror

  <label for="name">Nama</label>
  <input id="name" name="name" maxlength="150" value="{{ old('name', $equipment->name) }}">
  @error('name')<p class="err">{{ $message }}</p>@enderror

  <label for="category_id">Kategori</label>
  <select id="category_id" name="category_id">
    <option value="">Pilih kategori</option>
    @foreach ($categories as $category)
      <option value="{{ $category->id }}" @selected(old('category_id', $equipment->category_id) == $category->id)>{{ $category->name }}</option>
    @endforeach
  </select>
  @error('category_id')<p class="err">{{ $message }}</p>@enderror

  <label for="is_active">Status</label>
  <select id="is_active" name="is_active">
    <option value="1" @selected(old('is_active', $equipment->is_active))>Aktif</option>
    <option value="0" @selected(! old('is_active', $equipment->is_active))>Nonaktif</option>
  </select>
  @error('is_active')<p class="err">{{ $message }}</p>@enderror

  <p class="actions" style="margin-top:20px">
    <button class="btn">Simpan</button>
    <a class="btn ghost" href="{{ route('equipment.index') }}">Batal</a>
  </p>
</form>
@endsection

@extends('layout')

@section('title', $equipment->exists ? 'Ubah Peralatan' : 'Tambah Peralatan')

@include('equipment._styles')

@section('content')
@php
    $isEditing = $equipment->exists;
    $activeValue = (string) old('is_active', (int) $equipment->is_active);
@endphp

<div class="equipment-page equipment-form-shell">
    <a href="{{ route('equipment.index') }}" class="equipment-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h10"/></svg>
        Kembali ke daftar peralatan
    </a>

    <section class="equipment-hero equipment-form-hero" aria-labelledby="equipment-form-title">
        <div class="equipment-hero-copy">
            <div class="equipment-eyebrow"><span class="equipment-eyebrow-dot"></span>Manajemen inventaris</div>
            <h1 id="equipment-form-title">{{ $isEditing ? 'Ubah peralatan' : 'Tambah peralatan' }}</h1>
            <p>{{ $isEditing ? 'Perbarui informasi peralatan agar data inventaris tetap akurat.' : 'Lengkapi informasi berikut untuk menambahkan peralatan baru ke katalog.' }}</p>
        </div>
    </section>

    <form method="post" class="equipment-form-card" action="{{ $isEditing ? route('equipment.update', $equipment) : route('equipment.store') }}">
        @csrf
        @if ($isEditing) @method('PUT') @endif

        <div class="equipment-form-head">
            <span class="equipment-form-head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 7h16M4 12h16M4 17h10"/><path d="M7 4v6M17 9v6"/></svg>
            </span>
            <div>
                <h2>Informasi peralatan</h2>
                <p>Kolom bertanda wajib harus diisi sebelum data disimpan.</p>
            </div>
        </div>

        <div class="equipment-form-body">
            <div class="equipment-form-grid">
                <div class="equipment-field">
                    <label class="equipment-label" for="code">Kode <span class="equipment-required">Wajib</span></label>
                    <input id="code" name="code" class="equipment-control @error('code') is-invalid @enderror" maxlength="30" value="{{ old('code', $equipment->code) }}" placeholder="Contoh: ELK-001" autocomplete="off" required autofocus @error('code') aria-invalid="true" aria-describedby="code-error" @else aria-describedby="code-help" @enderror>
                    @error('code')
                        <p class="equipment-field-error" id="code-error">{{ $message }}</p>
                    @else
                        <p class="equipment-help" id="code-help">Gunakan kode unik agar mudah dicari.</p>
                    @enderror
                </div>

                <div class="equipment-field">
                    <label class="equipment-label" for="category_id">Kategori <span class="equipment-required">Wajib</span></label>
                    <select id="category_id" name="category_id" class="equipment-control @error('category_id') is-invalid @enderror" required @error('category_id') aria-invalid="true" aria-describedby="category-error" @enderror>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $equipment->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="equipment-field-error" id="category-error">{{ $message }}</p>@enderror
                </div>

                <div class="equipment-field is-full">
                    <label class="equipment-label" for="name">Nama peralatan <span class="equipment-required">Wajib</span></label>
                    <input id="name" name="name" class="equipment-control @error('name') is-invalid @enderror" maxlength="150" value="{{ old('name', $equipment->name) }}" placeholder="Contoh: Laptop Operasional" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')<p class="equipment-field-error" id="name-error">{{ $message }}</p>@enderror
                </div>

                <fieldset class="equipment-field equipment-fieldset is-full">
                    <legend class="equipment-label">Status peralatan <span class="equipment-required">Wajib</span></legend>
                    <div class="equipment-status-options">
                        <label class="equipment-status-option">
                            <input type="radio" name="is_active" value="1" @checked($activeValue === '1')>
                            <span class="equipment-status-option-content">
                                <span class="equipment-radio-dot"></span>
                                <span class="equipment-status-option-copy"><strong>Aktif</strong><small>Tampil dan siap digunakan</small></span>
                            </span>
                        </label>
                        <label class="equipment-status-option">
                            <input type="radio" name="is_active" value="0" @checked($activeValue === '0')>
                            <span class="equipment-status-option-content">
                                <span class="equipment-radio-dot"></span>
                                <span class="equipment-status-option-copy"><strong>Nonaktif</strong><small>Tidak tersedia untuk digunakan</small></span>
                            </span>
                        </label>
                    </div>
                    @error('is_active')<p class="equipment-field-error">{{ $message }}</p>@enderror
                </fieldset>
            </div>

            <div class="equipment-form-actions">
                <a class="equipment-secondary-action" href="{{ route('equipment.index') }}">Batal</a>
                <button class="equipment-primary-action equipment-save" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                    {{ $isEditing ? 'Simpan perubahan' : 'Tambah peralatan' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

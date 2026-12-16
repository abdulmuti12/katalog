@extends('layout')
@section('title', 'Daftar peralatan')
@section('content')
<div class="bar">
  <h1>Daftar peralatan</h1>
  @can('manage-equipment')
    <a class="btn" href="{{ route('equipment.create') }}">Tambah peralatan</a>
  @endcan
</div>

<div class="card">
  <p id="state" role="status">Memuat data…</p>
  <button id="retry" class="btn ghost" hidden>Coba lagi</button>
  <table id="table" hidden>
    <thead>
      <tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Status</th>@can('manage-equipment')<th>Aksi</th>@endcan</tr>
    </thead>
    <tbody id="rows"></tbody>
  </table>
</div>

@can('manage-equipment')
<dialog id="confirm">
  <form id="delete-form" method="post">
    @csrf
    @method('DELETE')
    <p>Hapus <strong id="target"></strong>? Data yang dihapus tidak bisa dikembalikan.</p>
    <p class="actions">
      <button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Batal</button>
      <button class="btn danger">Hapus</button>
    </p>
  </form>
</dialog>
@endcan
@endsection

@push('scripts')
<script>
const canManage = @json(auth()->user()->can('manage-equipment'));
const apiUrl = @json(route('api.equipment'));
const baseUrl = @json(url('equipment'));
const loginUrl = @json(route('login'));
const $ = (id) => document.getElementById(id);

// textContent dan append() mencegah XSS dari data peralatan
function el(tag, text = '', className = '') {
  const node = document.createElement(tag);
  node.textContent = text;
  node.className = className;
  return node;
}

function cell(label, content) {
  const td = document.createElement('td');
  td.dataset.label = label;
  td.append(content);
  return td;
}

function row(item) {
  const tr = document.createElement('tr');
  tr.append(
    cell('Kode', el('span', item.code, 'tag')),
    cell('Nama', item.name),
    cell('Kategori', item.category),
    cell('Status', el('span', item.is_active ? 'Aktif' : 'Nonaktif', item.is_active ? 'on' : 'off')),
  );

  if (canManage) {
    const edit = el('a', 'Ubah', 'btn ghost');
    edit.href = `${baseUrl}/${item.id}/edit`;

    const remove = el('button', 'Hapus', 'btn danger');
    remove.onclick = () => {
      $('delete-form').action = `${baseUrl}/${item.id}`;
      $('target').textContent = `${item.code} (${item.name})`;
      $('confirm').showModal();
    };

    const group = el('div', '', 'actions');
    group.append(edit, remove);
    tr.append(cell('Aksi', group));
  }

  return tr;
}

async function load() {
  $('state').hidden = false;
  $('state').textContent = 'Memuat data…';
  $('retry').hidden = true;
  $('table').hidden = true;

  try {
    const response = await fetch(apiUrl, { headers: { Accept: 'application/json' } });
    if (response.status === 401) return location.assign(loginUrl);
    if (!response.ok) throw new Error(response.status);

    const { data } = await response.json();
    $('rows').replaceChildren(...data.map(row));
    $('table').hidden = data.length === 0;
    $('state').hidden = data.length > 0;
    $('state').textContent = 'Belum ada data peralatan.';
  } catch {
    $('state').textContent = 'Data gagal dimuat. Periksa koneksi, lalu coba lagi.';
    $('retry').hidden = false;
  }
}

$('retry').onclick = load;
load();
</script>
@endpush

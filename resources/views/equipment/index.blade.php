
@extends('layout')

@section('title', 'Daftar Peralatan')

@section('content')
<div class="bar">
    <h1>Daftar Peralatan</h1>

    @can('manage-equipment')
        <a href="{{ route('equipment.create') }}" class="btn">
            Tambah Peralatan
        </a>
    @endcan
</div>

<div class="card">
    <p id="state" role="status" aria-live="polite">
        Memuat data...
    </p>

    <button id="retry" class="btn ghost" type="button" hidden>
        Coba Lagi
    </button>

    <table id="table" hidden>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Status</th>

                @can('manage-equipment')
                    <th>Aksi</th>
                @endcan
            </tr>
        </thead>

        <tbody id="rows"></tbody>
    </table>
</div>

@can('manage-equipment')
<dialog id="confirm">
    <form id="delete-form" method="POST">
        @csrf
        @method('DELETE')

        <p>
            Hapus <strong id="target"></strong>?
            Data yang dihapus tidak bisa dikembalikan.
        </p>

        <div class="actions">
            <button type="button" id="cancel-delete" class="btn ghost">
                Batal
            </button>

            <button type="submit" class="btn danger">
                Hapus
            </button>
        </div>
    </form>
</dialog>
@endcan
@endsection

@push('scripts')
<script>
(() => {
    'use strict';

    const CONFIG = {
        apiUrl: @json(route('api.equipment')),
        baseUrl: @json(url('equipment')),
        loginUrl: @json(route('login')),
        canManage: @json(auth()->user()->can('manage-equipment')),
    };

    const DOM = {
        state: document.getElementById('state'),
        retry: document.getElementById('retry'),
        table: document.getElementById('table'),
        rows: document.getElementById('rows'),
    };

    let controller = null;
    let isLoading = false;

    const createElement = (tag, text = '', className = '') => {
        const element = document.createElement(tag);

        element.textContent = text;
        element.className = className;

        return element;
    };

    const createCell = (label, content) => {
        const td = document.createElement('td');

        td.dataset.label = label;
        td.append(content);

        return td;
    };

    const createActionCell = (item) => {
        const group = createElement('div', '', 'actions');

        const edit = createElement('a', 'Ubah', 'btn ghost');
        edit.href = `${CONFIG.baseUrl}/${encodeURIComponent(item.id)}/edit`;

        const remove = createElement('button', 'Hapus', 'btn danger');
        remove.type = 'button';

        remove.addEventListener('click', () => openDeleteDialog(item));

        group.append(edit, remove);

        return createCell('Aksi', group);
    };

    const createRow = (item) => {
        const tr = document.createElement('tr');

        tr.append(
            createCell('Kode', createElement('span', item.code ?? '-', 'tag')),
            createCell('Nama', item.name ?? '-'),
            createCell('Kategori', item.category ?? '-'),
            createCell(
                'Status',
                createElement(
                    'span',
                    item.is_active ? 'Aktif' : 'Nonaktif',
                    item.is_active ? 'on' : 'off'
                )
            )
        );

        if (CONFIG.canManage) {
            tr.append(createActionCell(item));
        }

        return tr;
    };

    const renderRows = (items) => {
        const fragment = document.createDocumentFragment();

        items.forEach(item => {
            fragment.append(createRow(item));
        });

        DOM.rows.replaceChildren(fragment);

        const hasData = items.length > 0;

        DOM.table.hidden = !hasData;
        DOM.state.hidden = hasData;

        if (!hasData) {
            DOM.state.textContent = 'Belum ada data peralatan.';
        }
    };

    const setLoading = (loading) => {
        isLoading = loading;

        DOM.state.hidden = !loading;
        DOM.state.textContent = loading ? 'Memuat data...' : '';
        DOM.retry.hidden = true;
        DOM.table.hidden = true;

        DOM.retry.disabled = loading;
    };

    const showError = (message) => {
        DOM.state.hidden = false;
        DOM.state.textContent = message;

        DOM.retry.hidden = false;
        DOM.retry.disabled = false;
        DOM.table.hidden = true;
    };

    const loadEquipment = async () => {
        if (isLoading) return;

        controller?.abort();
        controller = new AbortController();

        setLoading(true);

        try {
            const response = await fetch(CONFIG.apiUrl, {
                method: 'GET',
                headers: {
                    Accept: 'application/json',
                },
                credentials: 'same-origin',
                signal: controller.signal,
            });

            if (response.status === 401) {
                window.location.assign(CONFIG.loginUrl);
                return;
            }

            if (response.status === 403) {
                throw new Error('Kamu tidak memiliki akses untuk melihat data ini.');
            }

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();

            if (!Array.isArray(result.data)) {
                throw new Error('Format data API tidak valid.');
            }

            renderRows(result.data);

        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('Equipment loading error:', error);

            showError(
                error.message.includes('akses')
                    ? error.message
                    : 'Data gagal dimuat. Periksa koneksi, lalu coba lagi.'
            );

        } finally {
            isLoading = false;
        }
    };

    @can('manage-equipment')
    const openDeleteDialog = (item) => {
        const form = document.getElementById('delete-form');

        form.action = `${CONFIG.baseUrl}/${encodeURIComponent(item.id)}`;

        document.getElementById('target').textContent =
            `${item.code} (${item.name})`;

        document.getElementById('confirm').showModal();
    };

    document.getElementById('cancel-delete')
        .addEventListener('click', () => {
            document.getElementById('confirm').close();
        });

    document.getElementById('delete-form')
        .addEventListener('submit', (event) => {
            const button = event.currentTarget.querySelector(
                'button[type="submit"]'
            );

            button.disabled = true;
            button.textContent = 'Menghapus...';
        });
    @endcan

    DOM.retry.addEventListener('click', loadEquipment);

    loadEquipment();
})();
</script>
@endpush

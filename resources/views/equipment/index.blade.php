@extends('layout')

@section('title', 'Daftar Peralatan')

@include('equipment._styles')

@section('content')
<div class="equipment-page">
    <section class="equipment-hero" aria-labelledby="equipment-page-title">
        <div class="equipment-hero-copy">
            <div class="equipment-eyebrow"><span class="equipment-eyebrow-dot"></span>Katalog inventaris</div>
            <h1 id="equipment-page-title">Peralatan kantor</h1>
            <p>Pantau ketersediaan dan kelola seluruh peralatan kantor dalam satu tempat yang rapi.</p>
        </div>

        @can('manage-equipment')
            <a href="{{ route('equipment.create') }}" class="equipment-primary-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah peralatan
            </a>
        @endcan
    </section>

    <section class="equipment-panel" aria-labelledby="equipment-list-title">
        <div class="equipment-panel-head">
            <div class="equipment-panel-title">
                <h2 id="equipment-list-title">Daftar peralatan</h2>
                <p id="result-count">Menyiapkan data peralatan...</p>
            </div>
        </div>

        <div id="state" class="equipment-state is-loading" role="status" aria-live="polite">
            <span class="equipment-state-visual" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 12a8 8 0 1 1-2.34-5.66"/><path d="M20 4v6h-6"/></svg>
            </span>
            <strong id="state-title">Memuat data peralatan</strong>
            <p id="state-message">Mohon tunggu sebentar, data sedang disiapkan.</p>
            <button id="retry" class="equipment-secondary-action" type="button" hidden>Coba lagi</button>
        </div>

        <div class="equipment-table-wrap">
            <table id="table" class="equipment-table" hidden>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama peralatan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        @can('manage-equipment')<th class="equipment-actions-heading">Aksi</th>@endcan
                    </tr>
                </thead>
                <tbody id="rows"></tbody>
            </table>
        </div>
    </section>
</div>

@can('manage-equipment')
<dialog id="confirm" class="equipment-dialog" aria-labelledby="delete-title">
    <form id="delete-form" method="POST">
        @csrf
        @method('DELETE')
        <span class="equipment-dialog-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 10v6M14 10v6"/></svg>
        </span>
        <h2 id="delete-title">Hapus peralatan?</h2>
        <p><strong id="target"></strong> akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
        <div class="equipment-dialog-actions">
            <button type="button" id="cancel-delete" class="equipment-secondary-action">Batal</button>
            <button type="submit" class="equipment-danger-action">Ya, hapus</button>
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
        stateTitle: document.getElementById('state-title'),
        stateMessage: document.getElementById('state-message'),
        retry: document.getElementById('retry'),
        table: document.getElementById('table'),
        rows: document.getElementById('rows'),
        resultCount: document.getElementById('result-count'),
    };

    let controller = null;
    let isLoading = false;
    let equipment = [];

    const createElement = (tag, text = '', className = '') => {
        const element = document.createElement(tag);
        element.textContent = text;
        element.className = className;
        return element;
    };

    const createCell = (label, content, className = '') => {
        const td = document.createElement('td');
        td.dataset.label = label;
        td.className = className;
        td.append(content);
        return td;
    };

    const createActionCell = (item) => {
        const group = createElement('div', '', 'equipment-row-actions');
        const edit = createElement('a', 'Ubah', 'equipment-table-action');
        edit.href = `${CONFIG.baseUrl}/${encodeURIComponent(item.id)}/edit`;

        const remove = createElement('button', 'Hapus', 'equipment-table-action is-danger');
        remove.type = 'button';
        remove.addEventListener('click', () => openDeleteDialog(item));
        group.append(edit, remove);

        return createCell('Aksi', group, 'equipment-action-cell');
    };

    const createRow = (item) => {
        const tr = document.createElement('tr');
        tr.append(
            createCell('Kode', createElement('span', item.code ?? '-', 'equipment-code')),
            createCell('Nama', createElement('strong', item.name ?? '-', 'equipment-item-name')),
            createCell('Kategori', createElement('span', item.category ?? '-', 'equipment-category')),
            createCell('Status', createElement(
                'span',
                item.is_active ? 'Aktif' : 'Nonaktif',
                `equipment-status ${item.is_active ? 'equipment-status-active' : 'equipment-status-inactive'}`
            ))
        );

        if (CONFIG.canManage) tr.append(createActionCell(item));
        return tr;
    };

    const setState = (type, title, message) => {
        DOM.state.className = `equipment-state is-${type}`;
        DOM.stateTitle.textContent = title;
        DOM.stateMessage.textContent = message;
        DOM.state.hidden = false;
    };

    const renderRows = (items) => {
        const fragment = document.createDocumentFragment();
        items.forEach(item => fragment.append(createRow(item)));
        DOM.rows.replaceChildren(fragment);

        const hasData = items.length > 0;
        DOM.table.hidden = !hasData;
        DOM.state.hidden = hasData;

        if (!hasData) {
            setState(
                'empty',
                'Belum ada peralatan',
                'Data peralatan yang ditambahkan akan tampil di halaman ini.'
            );
        }
    };

    const setLoading = () => {
        isLoading = true;
        DOM.retry.hidden = true;
        DOM.table.hidden = true;
        DOM.resultCount.textContent = 'Menyiapkan data peralatan...';
        setState('loading', 'Memuat data peralatan', 'Mohon tunggu sebentar, data sedang disiapkan.');
    };

    const showError = (message) => {
        setState('error', 'Data gagal dimuat', message);
        DOM.retry.hidden = false;
        DOM.retry.disabled = false;
        DOM.resultCount.textContent = 'Terjadi kendala saat memuat data.';
    };

    const loadEquipment = async () => {
        if (isLoading) return;
        controller?.abort();
        controller = new AbortController();
        setLoading();

        try {
            const response = await fetch(CONFIG.apiUrl, {
                method: 'GET',
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                signal: controller.signal,
            });

            if (response.status === 401) {
                window.location.assign(CONFIG.loginUrl);
                return;
            }
            if (response.status === 403) throw new Error('Kamu tidak memiliki akses untuk melihat data ini.');
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (!Array.isArray(result.data)) throw new Error('Format data API tidak valid.');

            equipment = result.data;
            DOM.resultCount.textContent = `Menampilkan ${equipment.length} peralatan`;
            renderRows(equipment);
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error('Equipment loading error:', error);
            showError(error.message.includes('akses')
                ? error.message
                : 'Periksa koneksi, lalu tekan tombol coba lagi.');
        } finally {
            isLoading = false;
        }
    };

    @can('manage-equipment')
    const dialog = document.getElementById('confirm');
    const openDeleteDialog = (item) => {
        document.getElementById('delete-form').action =
            `${CONFIG.baseUrl}/${encodeURIComponent(item.id)}`;
        document.getElementById('target').textContent = `${item.code} — ${item.name}`;
        dialog.showModal();
    };

    document.getElementById('cancel-delete').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
    document.getElementById('delete-form').addEventListener('submit', event => {
        const button = event.currentTarget.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = 'Menghapus...';
    });
    @endcan

    DOM.retry.addEventListener('click', loadEquipment);
    loadEquipment();
})();
</script>
@endpush

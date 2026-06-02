@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')

@section('content')

<div class="table-card">

    <div class="table-header">
        <button class="btn-add" onclick="openModal('modalAddKategori')">
            <i class="fas fa-plus"></i> Tambah Kategori
        </button>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th style="width:60px;">No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th style="width:120px; text-align:right;">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($kategoris as $index => $kat)
        <tr>
            <td>{{ $index + 1 }}</td>

            <td><strong>{{ $kat->nama_kategori }}</strong></td>

            <td>{{ $kat->deskripsi ?? '-' }}</td>

            <td>
                <div class="action-group">
                    <div class="btn-icon btn-edit"
                        onclick="openEditKategori({{ $kat->id }}, '{{ addslashes($kat->nama_kategori) }}', '{{ addslashes($kat->deskripsi) }}')">
                        <i class="fas fa-pen"></i>
                    </div>

                    <div class="btn-icon btn-delete"
                        onclick="confirmDelete('{{ route('admin.kategori.destroy', $kat->id) }}', '{{ addslashes($kat->nama_kategori) }}')">
                        <i class="fas fa-trash"></i>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="table-empty">Belum ada kategori</td>
        </tr>
        @endforelse
        </tbody>
    </table>

    {{-- MODAL TAMBAH --}}
    <div class="modal-overlay" id="modalAddKategori">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Tambah Kategori</h3>
                <button class="modal-close" onclick="closeModal('modalAddKategori')">&times;</button>
            </div>

            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" placeholder="Deskripsi (opsional)"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('modalAddKategori')">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT --}}
    <div class="modal-overlay" id="modalEditKategori">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Edit Kategori</h3>
                <button class="modal-close" onclick="closeModal('modalEditKategori')">&times;</button>
            </div>

            <form id="formEditKategori" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" id="editNamaKategori" name="nama_kategori" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="editDeskripsiKategori" name="deskripsi" class="form-control"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('modalEditKategori')">Batal</button>
                    <button type="submit" class="btn-save">Update</button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection

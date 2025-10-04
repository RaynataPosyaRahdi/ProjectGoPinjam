@extends('layout_admin')

@section('content')
<h2 class="title">Daftar Barang</h2>

<div class="mb-4">
    <a href="{{ route('admin.items.create') }}" class="button is-rounded has-shadow gradient-button">
        <span class="icon"><i class="bi bi-plus-circle-fill"></i></span>
        <span>Tambah Barang</span>
    </a>
</div>

<style>
/* Gradasi tombol tambah */
.gradient-button {
    background: linear-gradient(to right, #a8e6a3, #ffffff);
    color: #111;
    border: none;
    transition: 0.3s;
}
.gradient-button:hover {
    background: linear-gradient(to right, #8dd47f, #e6f5e6);
    color: #111;
}

/* Gradasi tombol edit */
.button.is-success.is-small {
    background: linear-gradient(to right, #e6f5e6, #8dd47f);
    border: none;
    color: #111;
    transition: 0.3s;
}
.button.is-success.is-small:hover {
    background: linear-gradient(to right, #8dd47f, #e6f5e6);
}

/* Gradasi tombol hapus */
.button.is-danger.is-small {
    background: linear-gradient(to right, #ff9999, #ff4d4d);
    border: none;
    color: #fff;
    transition: 0.3s;
}
.button.is-danger.is-small:hover {
    background: linear-gradient(to right, #ff6666, #e60000);
}
</style>

<div style="overflow-x:auto;">
<table class="table is-fullwidth is-striped is-hoverable" style="min-width:700px;">
    <thead>
        <tr>
            <th style="width:5%;">#</th>
            <th style="width:45%;">Nama Barang</th>
            <th style="width:20%;">Stock</th>
            <th style="width:30%; text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->stock }}</td>
            <td style="text-align:right;">
                <div style="display:inline-flex; gap:0.5rem; flex-wrap: nowrap;">
                    <a href="{{ route('admin.items.edit', $item->id) }}" class="button is-success is-small is-rounded has-shadow">
                        <span class="icon"><i class="bi bi-pencil-square"></i></span>
                        <span>Edit</span>
                    </a>
                    <form action="{{ route('admin.items.delete', $item->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button is-danger is-small is-rounded has-shadow" onclick="return confirm('Yakin ingin menghapus barang?')">
                            <span class="icon"><i class="bi bi-trash-fill"></i></span>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="has-text-centered">Belum ada barang.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection

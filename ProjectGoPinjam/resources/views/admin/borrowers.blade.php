@extends('layout_admin')

@section('title', 'Daftar Peminjam')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.borrowings.create') }}" class="button is-rounded has-shadow gradient-button">
        <span class="icon"><i class="bi bi-plus-circle-fill"></i></span>
        <span>Tambah Peminjaman</span>
    </a>
</div>

<style>
.gradient-button {
    background: linear-gradient(to right, #a8e6a3, #ffffff); /* hijau muda ke putih */
    color: #111; 
    border: none;
    transition: 0.3s;
}
.gradient-button:hover {
    background: linear-gradient(to right, #8dd47f, #e6f5e6);
    color: #111;
}
.button.is-info.is-small {
    background: linear-gradient(to right, #a8e6a3, #ffffff);
    border: none;
    color: #111;
    transition: 0.3s;
}
.button.is-info.is-small:hover {
    background: linear-gradient(to right, #e6f5e6, #8dd47f);
}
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
<table class="table is-fullwidth is-striped is-hoverable" style="min-width: 900px;">
    <thead>
        <tr>
            <th style="width: 5%;">#</th>
            <th style="width: 20%;">Nama User</th>
            <th style="width: 20%;">Barang</th>
            <th style="width: 10%;">Jumlah</th>
            <th style="width: 10%;">Status</th>
            <th style="width: 15%;">Tanggal Pinjam</th>
            <th style="width: 15%;">Tanggal Kembali</th>
            <th style="width: 15%;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($borrowings as $index => $borrowing)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $borrowing->user->name }}</td>
            <td>{{ $borrowing->item->name }}</td>
            <td>{{ $borrowing->quantity }}</td>
            <td>
                @if($borrowing->status === 'dipinjam')
                    <span class="tag is-success">Dipinjam</span>
                @elseif($borrowing->status === 'dikembalikan')
                    <span class="tag is-grey">Dikembalikan</span>
                @endif
            </td>
            <td>{{ optional($borrowing->borrowed_at)->format('d M Y') ?? '-' }}</td>
            <td>{{ optional($borrowing->returned_at)->format('d M Y') ?? '-' }}</td>
            <td style="text-align: right;">
                <div style="display:inline-flex; gap:0.5rem; flex-wrap: nowrap;">
                    <a href="{{ route('admin.borrowings.edit', $borrowing->id) }}" class="button is-info is-small is-rounded has-shadow">
                        <span class="icon"><i class="bi bi-pencil-square"></i></span>
                        <span>Edit</span>
                    </a>
                    <form action="{{ route('admin.borrowings.delete', $borrowing->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button is-danger is-small is-rounded has-shadow" onclick="return confirm('Yakin ingin menghapus peminjaman?')">
                            <span class="icon"><i class="bi bi-trash-fill"></i></span>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="has-text-centered">Belum ada peminjaman.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection

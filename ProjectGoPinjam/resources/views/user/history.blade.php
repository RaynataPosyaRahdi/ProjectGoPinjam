@extends('layout_user')

@section('title', 'Riwayat Peminjaman')

@section('sidebar-title', 'Menu User')

@section('content')
<div class="mb-4">
    <a href="{{ route('user.borrow.create') }}" class="button is-rounded has-shadow gradient-button">
        <span class="icon"><i class="bi bi-plus-circle-fill"></i></span>
        <span>Pinjam Barang</span>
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
.table thead {
    background: linear-gradient(to right, #a8e6a3, #ffffff);
}
.tag.is-warning {
    background: linear-gradient(to right, #fff8b3, #ffe066);
    color: #222;
}
.tag.is-success {
    background: linear-gradient(to right, #a8e6a3, #7cd67a);
    color: #111;
}
.notification.is-success {
    background: linear-gradient(to right, #b8f7b3, #ffffff);
    color: #111;
    border: none;
}
.box {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 1.5rem;
}
</style>

<div class="box fade-in">

    @if(session('success'))
        <div class="notification is-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x:auto;">
        <table class="table is-fullwidth is-striped is-hoverable" style="min-width: 900px;">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 25%;">Nama Barang</th>
                    <th style="width: 10%;">Jumlah</th>
                    <th style="width: 15%;">Status</th>
                    <th style="width: 20%;">Tanggal Pinjam</th>
                    <th style="width: 20%;">Tanggal Kembali</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $index => $borrowing)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $borrowing->item->name ?? '-' }}</td>
                    <td>{{ $borrowing->quantity }}</td>
                    <td>
                        @if($borrowing->status == 'dipinjam')
                            <span class="tag is-warning">Dipinjam</span>
                        @elseif($borrowing->status == 'dikembalikan')
                            <span class="tag is-success">Dikembalikan</span>
                        @endif
                    </td>
                    <td>{{ optional($borrowing->borrowed_at)->format('d M Y') ?? '-' }}</td>
                    <td>{{ optional($borrowing->returned_at)->format('d M Y') ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="has-text-centered">Belum ada riwayat peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

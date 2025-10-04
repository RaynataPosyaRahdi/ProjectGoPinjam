@extends('layout_user')

@section('title', 'Pengembalian Barang')

@section('sidebar-title', 'Menu User')

@section('content')
<div class="box fade-in">

    @if(session('success'))
        <div class="notification is-success">
            {{ session('success') }}
        </div>
    @endif

    <p class="mb-3">Masukkan jumlah barang yang ingin Anda kembalikan:</p>

    <div style="overflow-x:auto;">
        <table class="table is-fullwidth is-striped is-hoverable" style="min-width: 750px;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Dipinjam</th>
                    <th>Jumlah Dikembalikan</th>
                    <th class="has-text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $index => $borrowing)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $borrowing->item->name ?? '-' }}</td>
                    <td>{{ $borrowing->quantity }}</td>
                    <td>
                        <form action="{{ route('user.return.store') }}" method="POST" class="return-form">
                            @csrf
                            <input type="hidden" name="borrowing_id" value="{{ $borrowing->id }}">
                            <input 
                                type="number" 
                                name="return_quantity" 
                                class="input is-small" 
                                min="1" 
                                max="{{ $borrowing->quantity }}" 
                                placeholder="Jumlah" 
                                required
                                style="width: 100px;"
                            >
                    </td>
                    <td class="has-text-right">
                            <button type="submit" class="button is-small is-rounded has-shadow gradient-button">
                                <span class="icon"><i class="bi bi-arrow-return-left"></i></span>
                                <span>Kembalikan</span>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="has-text-centered">Tidak ada barang yang sedang dipinjam.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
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
.box {
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    border-radius: 10px;
    background: #fff;
}
</style>
@endsection

@extends('layout_user')

@section('title', 'Pinjam Barang')

@section('sidebar-title', 'Menu User')

@section('content')
<div class="box fade-in">

    @if(session('success'))
        <div class="notification is-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.borrow.store') }}" method="POST">
        @csrf
        <div class="columns is-multiline">

            <!-- Pilih Barang -->
            <div class="column is-6">
                <div class="field">
                    <label class="label">Pilih Barang</label>
                    <div class="control">
                        <div class="select is-fullwidth">
                            <select name="item_id" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->name }} (Stok: {{ $item->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jumlah -->
            <div class="column is-6">
                <div class="field">
                    <label class="label">Jumlah</label>
                    <div class="control">
                        <input type="number" name="quantity" class="input" min="1" placeholder="Masukkan jumlah barang" required>
                    </div>
                </div>
            </div>

        </div>

        <div class="field mt-4">
            <button type="submit" class="button is-rounded has-shadow gradient-button">
                <span class="icon"><i class="bi bi-check-circle-fill"></i></span>
                <span>Pinjam Sekarang</span>
            </button>
        </div>
    </form>
</div>

<style>
.gradient-button {
    background: linear-gradient(to right, #e6f5e6, #8dd47f);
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

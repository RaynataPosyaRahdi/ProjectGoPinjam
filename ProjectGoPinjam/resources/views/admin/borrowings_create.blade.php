@extends('layout_admin')

@section('content')
<h2 class="title">Tambah Peminjaman</h2>

<form action="{{ route('admin.borrowings.store') }}" method="POST">
    @csrf

    <div class="field">
        <label class="label">User</label>
        <div class="control">
            <select name="user_id" class="input" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="field">
        <label class="label">Barang</label>
        <div class="control">
            <select name="item_id" class="input" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="field">
        <label class="label">Jumlah</label>
        <div class="control">
            <input type="number" name="quantity" class="input" min="1" required>
        </div>
    </div>

    <div class="field">
        <label class="label">Status</label>
        <div class="control">
            <select name="status" class="input" required>
                <option value="dipinjam">Dipinjam</option>
                <option value="dikembalikan">Dikembalikan</option>
            </select>
        </div>
    </div>

    <div class="field mt-4">
        <div class="control">
            <button type="submit" class="button is-primary">Simpan</button>
        </div>
    </div>
</form>
@endsection

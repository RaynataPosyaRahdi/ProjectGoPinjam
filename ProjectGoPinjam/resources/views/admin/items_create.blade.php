@extends('layout_admin')

@section('content')
<h2 class="title">Tambah Barang</h2>

<form action="{{ route('admin.items.store') }}" method="POST">
    @csrf

    <div class="field">
        <label class="label">Nama Barang</label>
        <div class="control">
            <input type="text" name="name" class="input" required>
        </div>
    </div>

    <div class="field">
        <label class="label">Stock</label>
        <div class="control">
            <input type="number" name="stock" class="input" min="0" required>
        </div>
    </div>

    <div class="field mt-4">
        <div class="control">
            <button type="submit" class="button is-primary">Simpan</button>
        </div>
    </div>
</form>
@endsection

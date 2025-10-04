@extends('layout_admin')

@section('content')
<h2 class="title">Edit Barang</h2>

<form action="{{ route('admin.items.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="field">
        <label class="label">Nama Barang</label>
        <div class="control">
            <input type="text" name="name" class="input" value="{{ $item->name }}" required>
        </div>
    </div>

    <div class="field">
        <label class="label">Stock</label>
        <div class="control">
            <input type="number" name="stock" class="input" min="0" value="{{ $item->stock }}" required>
        </div>
    </div>

    <div class="field mt-4">
        <div class="control">
            <button type="submit" class="button is-info">Update</button>
        </div>
    </div>
</form>
@endsection

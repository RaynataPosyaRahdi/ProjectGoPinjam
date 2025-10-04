@extends('layout_admin')

@section('content')
<h2 class="title">Edit Peminjaman</h2>

<form action="{{ route('admin.borrowings.update', $borrowing->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="field">
        <label class="label">User</label>
        <div class="control">
            <select name="user_id" class="input" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $borrowing->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="field">
        <label class="label">Barang</label>
        <div class="control">
            <select name="item_id" class="input" required>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ $borrowing->item_id == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="field">
        <label class="label">Jumlah</label>
        <div class="control">
            <input type="number" name="quantity" class="input" min="1" value="{{ $borrowing->quantity }}" required>
        </div>
    </div>

    <div class="field">
        <label class="label">Status</label>
        <div class="control">
            <select name="status" class="input" required>
                <option value="dipinjam" {{ $borrowing->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ $borrowing->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
        </div>
    </div>

    <div class="field mt-4">
        <div class="control">
            <button type="submit" class="button is-info">Update</button>
        </div>
    </div>
</form>
@endsection
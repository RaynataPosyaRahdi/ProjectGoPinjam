<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    // Tampilkan daftar barang
    public function index()
    {
        $items = Item::all();
        return view('admin.items_index', compact('items'));
    }

    // Form tambah barang
    public function create()
    {
        return view('admin.items_create');
    }

    // Simpan barang baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        Item::create($request->only('name','stock'));

        return redirect()->route('admin.items')->with('success','Barang berhasil ditambahkan.');
    }

    // Form edit barang
    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return view('admin.items_edit', compact('item'));
    }

    // Update barang
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        $item->update($request->only('name','stock'));

        return redirect()->route('admin.items')->with('success','Barang berhasil diperbarui.');
    }

    // Hapus barang
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.items')->with('success','Barang berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Borrowing;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stokHelm = Item::where('name','Helm')->value('stock');
        $stokJaket = Item::where('name','Jaket')->value('stock');
        $stokMotor = Item::where('name','Motor Listrik')->value('stock');

        return view('dashboard.admin', compact('stokHelm','stokJaket','stokMotor'));
    }

    public function daftarPeminjam() {
        $borrowings = Borrowing::with(['user','item'])->get();
        return view('admin.borrowers', compact('borrowings'));
    }

    // =========================
    // CREATE PEMINJAMAN
    // =========================
    public function createBorrowing() {
        $users = User::all();
        $items = Item::all();
        return view('admin.borrowings_create', compact('users','items'));
    }

    public function storeBorrowing(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:dipinjam,dikembalikan'
        ]);

        Borrowing::create([
            'user_id' => $request->user_id,
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'status' => $request->status,
            'borrowed_at' => now(),
            'returned_at' => $request->status === 'dikembalikan' ? now() : null
        ]);

        return redirect()->route('admin.borrowings')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    // =========================
    // EDIT PEMINJAMAN
    // =========================
    public function editBorrowing($id) {
        $borrowing = Borrowing::findOrFail($id);
        $users = User::all();
        $items = Item::all();
        return view('admin.borrowings_edit', compact('borrowing','users','items'));
    }

    public function updateBorrowing(Request $request, $id) {
        $borrowing = Borrowing::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:dipinjam,dikembalikan'
        ]);

        $borrowing->update([
            'user_id' => $request->user_id,
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'status' => $request->status,
            'borrowed_at' => $request->status === 'dipinjam' ? now() : $borrowing->borrowed_at,
            'returned_at' => $request->status === 'dikembalikan' ? now() : null
        ]);

        return redirect()->route('admin.borrowings')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    // =========================
    // DELETE PEMINJAMAN
    // =========================
    public function deleteBorrowing($id) {
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->delete();
        return redirect()->route('admin.borrowings')->with('success', 'Peminjaman berhasil dihapus.');
    }

    // =========================
    // UPDATE STOCK ITEM
    // =========================
    public function updateStock(Request $request, $id) {
        $item = Item::findOrFail($id);
        $request->validate(['stock' => 'required|integer|min:0']);
        $item->update(['stock' => $request->stock]);
        return redirect()->back()->with('success', 'Stock berhasil diperbarui.');
    }
}

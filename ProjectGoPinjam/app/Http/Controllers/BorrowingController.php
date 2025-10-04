<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    /**
     * FORM PEMINJAMAN BARANG (USER)
     */
    public function create()
    {
        $items = Item::all();
        return view('user.borrow', compact('items'));
    }

    /**
     * SIMPAN PEMINJAMAN BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = Item::findOrFail($request->item_id);

        // Cek stok barang
        if ($request->quantity > $item->stock) {
            return back()->with('error', 'Jumlah pinjam melebihi stok yang tersedia.');
        }

        // Kurangi stok
        $item->stock -= $request->quantity;
        $item->save();

        // Simpan ke tabel borrowings
        Borrowing::create([
            'user_id'     => Auth::id(),
            'item_id'     => $request->item_id,
            'quantity'    => $request->quantity,
            'status'      => 'dipinjam',
            'borrowed_at' => now(),
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Barang berhasil dipinjam.');
    }

    /**
     * FORM PENGEMBALIAN BARANG
     */
    public function returnForm()
    {
        $borrowings = Borrowing::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->get();

        return view('user.return', compact('borrowings'));
    }

    /**
     * PROSES PENGEMBALIAN BARANG
     */
    public function returnStore(Request $request)
    {
        $request->validate([
            'borrowing_id'    => 'required|exists:borrowings,id',
            'return_quantity' => 'required|integer|min:1',
        ]);

        $borrowing = Borrowing::findOrFail($request->borrowing_id);
        $returnQty = (int) $request->return_quantity;

        // Validasi jumlah pengembalian
        if ($returnQty > $borrowing->quantity) {
            return back()->with('error', 'Jumlah pengembalian melebihi jumlah yang dipinjam.');
        }

        // Tambah stok barang
        $item = $borrowing->item;
        $item->stock += $returnQty;
        $item->save();

        // Kurangi jumlah pinjaman
        $borrowing->quantity -= $returnQty;

        // Jika sudah dikembalikan semua
        if ($borrowing->quantity <= 0) {
            $borrowing->status = 'dikembalikan';
            $borrowing->returned_at = now();
        }

        $borrowing->save();

        return back()->with('success', 'Barang berhasil dikembalikan sebanyak ' . $returnQty . ' unit.');
    }

    /**
     * RIWAYAT PEMINJAMAN
     */
    public function history()
    {
        $borrowings = Borrowing::where('user_id', Auth::id())
            ->with('item')
            ->orderByDesc('created_at')
            ->get();

        return view('user.history', compact('borrowings'));
    }
}

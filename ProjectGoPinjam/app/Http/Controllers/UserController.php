<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Borrowing;

class UserController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $pinjamActive = Borrowing::where('user_id',$userId)->where('status','dipinjam')->count();
        $toReturn = Borrowing::where('user_id',$userId)->where('status','dipinjam')->sum('quantity');
        $totalHistory = Borrowing::where('user_id',$userId)->count();

        return view('dashboard.user', compact('pinjamActive','toReturn','totalHistory'));
    }

    public function formPinjam()
    {
        $items = Item::all();
        return view('user.form_pinjam', compact('items'));
    }

    public function prosesPinjam(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity'=> 'required|integer|min:1'
        ]);

        $item = Item::find($request->item_id);
        if($item->stock < $request->quantity){
            return back()->with('error','Stok tidak cukup!');
        }

        Borrowing::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'quantity'=> $request->quantity,
            'status'  => 'dipinjam'
        ]);

        $item->decrement('stock', $request->quantity);

        return redirect()->route('user.dashboard')->with('success','Berhasil meminjam barang.');
    }

    public function formPengembalian()
    {
        $borrowings = Borrowing::where('user_id',Auth::id())->where('status','dipinjam')->with('item')->get();
        return view('user.form_pengembalian', compact('borrowings'));
    }

    public function prosesPengembalian(Request $request, $id)
    {
        $borrowing = Borrowing::findOrFail($id);
        $item = $borrowing->item;

        $borrowing->update(['status'=>'dikembalikan']);
        $item->increment('stock', $borrowing->quantity);

        return redirect()->route('user.dashboard')->with('success','Barang berhasil dikembalikan.');
    }

    public function riwayat()
    {
        $borrowings = Borrowing::where('user_id',Auth::id())->with('item')->get();
        return view('user.riwayat', compact('borrowings'));
    }
}
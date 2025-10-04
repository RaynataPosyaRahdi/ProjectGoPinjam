<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Borrowing;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika Admin → tampilkan dashboard admin
        if ($user->role === 'admin') {
            return view('dashboard');
        }

        $userId = $user->id;

        // Total jumlah barang yang masih dipinjam (jumlah unit)
        $pinjamActive = Borrowing::where('user_id', $userId)
            ->where('status', 'dipinjam')
            ->sum(DB::raw('COALESCE(quantity, 0)'));

        // Total jumlah barang yang sudah dikembalikan (jumlah unit)
        $return = Borrowing::where('user_id', $userId)
            ->where('status', 'dikembalikan')
            ->sum(DB::raw('COALESCE(quantity, 0)'));

        // Total seluruh transaksi peminjaman (riwayat)
        $totalHistory = Borrowing::where('user_id', $userId)->count();

        return view('user.dashboard', compact('pinjamActive', 'return', 'totalHistory'));
    }
}

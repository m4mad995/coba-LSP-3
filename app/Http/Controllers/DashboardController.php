<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index () {
        $totalKategori = Category::count();
        $totalItem = Item::count();
        $totalTransaksi = Transaction::count();
        $totalPendapatan = Transaction::sum('total');
        $stokMenipis = Item::where('stock' , '<=', 10)->orderBy('stock')->get();

        return view('dashboard', compact('totalKategori', 'totalItem', 'totalPendapatan', 'totalTransaksi', 'stokMenipis'));
    }
}

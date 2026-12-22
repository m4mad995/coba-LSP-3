<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $transactions = transaction::with('user')
            ->when($search, function ($q, $search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('id', $search)
                        ->orWhereHas('user',
                            fn ($u) => $u->where('name', 'like', "%{$search}%") );
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

         return view('MasterTransaction', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request -> validate([
            'pay_total' => ['required', 'integer', 'min:0'],
            'cart' => ['required', 'json']
        ]);

        // validasi input
        $cartItems = json_decode($data['cart'], true);
        if (empty($cartItems)){
            return back()->with('error', 'keranjang kosong');
        }

        //muat item dari db bukan langsung percaya dari browser
        $itemIds = array_column($cartItems, 'id');
        $items = Item::whereIn('id', $itemIds)->get()->keyBy('id');

        $total = 0 ;
        foreach ($cartItems as $row){
            $item = $items->get($row['id'] ?? null);
            $qty = (int) ($row['qty'] ?? null);

            if (!$item) {
                return back()->with('error', 'item tidak ditemukan');
            }
            if ($qty < 1) {
                return back()->with('error', 'jumlah item tidak valid');
            }
            if ($item->stock < $qty) {
                return back()->with('error', "stok {$item->name} kurang (tersisa {$item->stock})");
            }

            $total += $item->price * $qty; //harga dari db
        }
        
        $payTotal = (int) $data['pay_total'];
        if ($payTotal < $total) {
            return back()->with('error', 'uang tidak cukup untuk bayar');
        }

        // simpan dlm 1 transakasi db (kalau atomik gagal = semua batal)
        $transaction = \DB::transaction(function () use ($cartItems, $items, $total, $payTotal){
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'date' => now(),
                'total' => $total,
                'pay_total' => $payTotal,
            ]);

        
            foreach ($cartItems as $row) {
                $item = $items->get($row['id']);
                $qty = (int) ($row['qty']);

                $transaction->transactionDetails()->create([
                    'item_id' => $item->id,
                    'qty' => $qty,
                    'subtotal' => $item->price * $qty,
                ]);

                $item->decrement('stock', $qty); // kurangi stock
            }

            return $transaction;
        });
        return redirect()->route('StrukPage', $transaction->id)
                ->with('success', 'transaksi berhasil');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('transactionDetails.item', 'user');
        return view('StrukPage', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }
}

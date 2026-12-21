<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');

        $items = Item::with('category')
            ->when($search , fn($q, $search) => $q->where('name', 'like', "%{$search}%") )
            ->when($categoryId , fn($q, $id) => $q->where('category_id', "$id") )
            ->orderBy('id')
            ->get();

        $categories = Category::orderBy('name')->get();
        return view('MasterItem', compact('items', 'categories'));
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
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
        ], [], ['name' => 'Nama Item', 'price' => 'Harga Item', 
                'stock' => 'Stok Item', 'category_id' => 'Kategori Item', ]);
            Item::create($data);
            return back()->with('success', 'Item berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
        ], [], ['name' => 'Nama Item', 'price' => 'Harga Item', 
                'stock' => 'Stok Item', 'category_id' => 'Kategori Item', ]);
            $item->update($data);
            return back()->with('success', 'Item berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        if ($item->transactionDetails()->exists()) {
            return back()->with('error', 'Item tidak bisa dihapus karena memiliki riwayat transaksi terkait');
        }

        $item->delete();
        return back()->with('success', 'Item berhasil dihapus');
    }
}

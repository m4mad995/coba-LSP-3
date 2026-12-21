<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ShoppingCartController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('id')->get();
        $categories = Category::orderBy('name')->get();
        $catalog = $items->map(fn ($i) => [
            'id' => $i -> id,
            'name' => $i -> name,
            'price' => $i -> price,
            'stock' => $i -> stock,
            'category_id' => $i -> category_id,
            'checked' => false,
        ])->values()->all();
        return view('ShoppingCart', compact('categories', 'catalog'));
    }
}

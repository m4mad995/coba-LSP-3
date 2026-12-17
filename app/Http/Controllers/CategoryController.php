<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categories = Category::when($search, function ($q, $search) {
            $q->where('name', 'like', "%{$search}%");
        })->orderBy('id')->get();
        return view('MasterCategory', compact('categories'));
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
            'name' => ['required', 'string' , 'max:255', 'unique:categories'],
            ], [] , ['name' => 'Nama Kategori']);
            Category::create($data);
            return back()->with('success', 'kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $data = $request -> validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,'.$category->id ],
        ], [] , ['name' => 'Nama Kategori']);
        $category->update($data);
        return back()->with('success', 'kategori berhasil diubah');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if($category->items()->exists()) {
            return back()->with('error', 'kategori tidak bisa dihapus karena memiliki item terkait');
        }

        $category->delete();
        return back()->with('success', 'kategori berhasil dihapus');    

    }
}

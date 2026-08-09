<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('expenses')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create(['name' => $request->name]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy(Category $category)
    {
        // Skenario PDF: Cegah hapus jika ada pengeluaran terkait
        if ($category->expenses()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan pada data pengeluaran!');
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
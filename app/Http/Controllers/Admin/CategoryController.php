<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', ['categories' => Category::withCount('books')->orderBy('name')->paginate(10)]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => ['required', 'max:100', 'unique:categories']]));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate([
            'name' => ['required', 'max:100', Rule::unique('categories')->ignore($category->id)],
        ]));

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        // Buku yang sudah dihapus (soft delete) masih merujuk kategori ini.
        if (Book::withTrashed()->where('category_id', $category->id)->exists()) {
            return back()->withErrors(['category' => 'Kategori masih dipakai buku.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}

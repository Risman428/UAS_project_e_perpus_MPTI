<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\RepositoryItem;
use App\Models\User;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->string('q'));
        $category = $request->integer('category');

        $books = Book::with('category')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")))
            ->when($category, fn ($q) => $q->where('category_id', $category))
            ->orderBy('title')
            ->paginate(8)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $works = RepositoryItem::query()
            ->when($category, fn ($q) => $q->where('category_id', $category))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")))
            ->orderBy('title')
            ->paginate(5, ['*'], 'karya')
            ->withQueryString();

        return view('student.books', compact('books', 'works', 'categories', 'search', 'category'));
    }

    public function show(Request $request, Book $book)
    {
        $remaining = max(0, User::MAX_BOOKS - $request->user()->activeBooksCount());
        $others = Book::where('stock', '>', 0)->whereKeyNot($book->id)->orderBy('title')->get();

        return view('student.book', compact('book', 'remaining', 'others'));
    }
}

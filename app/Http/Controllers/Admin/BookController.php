<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->string('q'));

        $books = Book::with('category')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")->orWhere('author', 'like', "%{$search}%")))
            ->orderBy('title')->paginate(10)->withQueryString();

        return view('admin.books', compact('books', 'search'));
    }

    public function create()
    {
        return $this->form(new Book);
    }

    public function edit(Book $book)
    {
        return $this->form($book);
    }

    public function store(Request $request)
    {
        Book::create($this->data($request, new Book));

        return redirect()->route('admin.books.index')->with('success', 'Buku ditambahkan.');
    }

    public function update(Request $request, Book $book)
    {
        $old = $book->cover;
        $book->update($this->data($request, $book));

        if ($old && $old !== $book->cover) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('admin.books.index')->with('success', 'Buku diperbarui.');
    }

    public function destroy(Book $book)
    {
        $inUse = $book->loanDetails()->whereNull('returned_at')
            ->whereHas('loan', fn ($q) => $q->whereIn('status', ['menunggu', 'dipinjam']))->exists();

        if ($inUse) {
            return back()->withErrors(['book' => 'Buku masih diajukan atau dipinjam.']);
        }

        $book->delete(); // soft delete, riwayat tetap utuh

        return back()->with('success', 'Buku dihapus.');
    }

    private function form(Book $book)
    {
        return view('admin.book-form', ['book' => $book, 'categories' => Category::orderBy('name')->get()]);
    }

    private function data(Request $request, Book $book): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books')->ignore($book->id)],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'between:1900,'.date('Y')],
            'description' => ['nullable', 'string', 'max:2000'],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['cover']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        return $data;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\RepositoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RepositoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->string('q'));

        $items = RepositoryItem::with('category')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")->orWhere('author', 'like', "%{$search}%")))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.repository', compact('items', 'search'));
    }

    public function create()
    {
        return $this->form(new RepositoryItem);
    }

    public function edit(RepositoryItem $item)
    {
        return $this->form($item);
    }

    public function store(Request $request)
    {
        RepositoryItem::create($this->data($request, true) + ['external_id' => 'MAN-'.Str::uuid()]);

        return redirect()->route('admin.repository.index')->with('success', 'Karya ilmiah ditambahkan.');
    }

    public function update(Request $request, RepositoryItem $item)
    {
        $old = $item->file_path;
        $item->update($this->data($request, false));

        if ($old && $old !== $item->file_path) {
            Storage::disk('local')->delete($old);
        }

        return redirect()->route('admin.repository.index')->with('success', 'Karya ilmiah diperbarui.');
    }

    public function destroy(RepositoryItem $item)
    {
        if ($item->file_path) {
            Storage::disk('local')->delete($item->file_path);
        }

        $item->delete();

        return back()->with('success', 'Karya ilmiah dihapus.');
    }

    public function file(RepositoryItem $item)
    {
        abort_unless($item->file_path && Storage::disk('local')->exists($item->file_path), 404);

        // Ditampilkan di browser, bukan langsung diunduh.
        return Storage::disk('local')->response($item->file_path, Str::slug($item->title).'.pdf');
    }

    private function form(RepositoryItem $item)
    {
        return view('admin.repository-form', ['item' => $item, 'categories' => Category::orderBy('name')->get()]);
    }

    private function data(Request $request, bool $new): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'publication_date' => ['nullable', 'date', 'before_or_equal:today'],
            'abstract' => ['nullable', 'string', 'max:5000'],
            'pdf' => [$new ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        unset($data['pdf']);

        if ($request->hasFile('pdf')) {
            $data['file_path'] = $request->file('pdf')->store('repository', 'local');
        }

        return $data;
    }
}

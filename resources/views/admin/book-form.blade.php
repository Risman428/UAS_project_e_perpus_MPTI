<x-layouts.app title="Data buku">
    <h1 class="mb-4 text-3xl font-extrabold">Data buku</h1>
    <x-ui.alert />
    <form method="POST" enctype="multipart/form-data" class="card grid max-w-2xl gap-4 sm:grid-cols-2"
          action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
        @csrf
        @if ($book->exists) @method('PUT') @endif
        <x-ui.input label="Judul" name="title" :value="$book->title" required />
        <x-ui.input label="Penulis" name="author" :value="$book->author" required />
        <x-ui.input label="Penerbit" name="publisher" :value="$book->publisher" />
        <x-ui.input label="Tahun terbit" name="publication_year" type="number" :value="$book->publication_year" />
        <x-ui.input label="ISBN" name="isbn" :value="$book->isbn" />
        <x-ui.input label="Stok tersedia di rak" name="stock" type="number" min="0" :value="$book->stock ?? 0" required />
        <label class="block font-bold">Kategori
            <select name="category_id" class="input mt-1" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <x-ui.input label="Sampul (maks. 2 MB)" name="cover" type="file" accept="image/*" />
        <label class="block font-bold sm:col-span-2">Deskripsi
            <textarea name="description" rows="3" class="input mt-1 font-normal">{{ old('description', $book->description) }}</textarea>
        </label>
        <button class="btn btn-primary sm:col-span-2">Simpan</button>
    </form>
</x-layouts.app>

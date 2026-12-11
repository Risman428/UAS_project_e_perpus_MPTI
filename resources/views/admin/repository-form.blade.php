<x-layouts.app title="Data karya ilmiah">
    <h1 class="mb-4 text-3xl font-extrabold">Data karya ilmiah</h1>
    <x-ui.alert />
    <form method="POST" enctype="multipart/form-data" class="card grid max-w-2xl gap-4 sm:grid-cols-2"
          action="{{ $item->exists ? route('admin.repository.update', $item) : route('admin.repository.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        <x-ui.input label="Judul" name="title" :value="$item->title" required />
        <x-ui.input label="Penulis" name="author" :value="$item->author" required />
        <label class="block font-bold">Kategori
            <select name="category_id" class="input mt-1" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <x-ui.input label="Tanggal terbit" name="publication_date" type="date" :value="$item->publication_date?->toDateString()" />
        <label class="block font-bold sm:col-span-2">Abstrak
            <textarea name="abstract" rows="4" class="input mt-1 font-normal">{{ old('abstract', $item->abstract) }}</textarea>
        </label>
        <div class="sm:col-span-2">
            <x-ui.input :label="$item->file_path ? 'Ganti PDF (opsional, maks. 10 MB)' : 'File PDF (maks. 10 MB)'" name="pdf" type="file" accept="application/pdf" />
        </div>
        <button class="btn btn-primary sm:col-span-2">Simpan</button>
    </form>
</x-layouts.app>

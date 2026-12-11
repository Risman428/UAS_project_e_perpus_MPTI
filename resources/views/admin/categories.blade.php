<x-layouts.app title="Kategori">
    <h1 class="mb-4 text-3xl font-extrabold">Kategori</h1>
    <x-ui.alert />
    <form method="POST" action="{{ route('admin.categories.store') }}" class="mb-5 flex gap-3">
        @csrf
        <input name="name" placeholder="Kategori baru" aria-label="Kategori baru" class="input" required>
        <button class="btn btn-primary">Tambah</button>
    </form>
    <x-ui.table>
        <x-slot:head><th>Nama</th><th>Buku</th><th>Aksi</th></x-slot:head>
        @foreach ($categories as $category)
            <tr>
                <td>
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex min-w-60 gap-2">
                        @csrf @method('PUT')
                        <input name="name" value="{{ $category->name }}" aria-label="Nama kategori" class="input" required>
                        <button class="btn btn-plain">Simpan</button>
                    </form>
                </td>
                <td>{{ $category->books_count }}</td>
                <td><x-ui.confirm :action="route('admin.categories.destroy', $category)" method="DELETE" title="Hapus kategori?" button="Hapus">{{ $category->name }}</x-ui.confirm></td>
            </tr>
        @endforeach
    </x-ui.table>
    <div class="mt-4">{{ $categories->links() }}</div>
</x-layouts.app>

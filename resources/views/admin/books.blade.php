<x-layouts.app title="Buku">
    <h1 class="mb-4 text-3xl font-extrabold">Buku</h1>
    <x-ui.alert />
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary mb-4 inline-block">Tambah buku</a>
    <form method="GET" class="mb-5 flex gap-3">
        <input name="q" value="{{ $search }}" placeholder="Cari" aria-label="Cari" class="input">
        <button class="btn btn-plain">Cari</button>
    </form>
    <x-ui.table>
        <x-slot:head><th>Judul</th><th>Kategori</th><th>Stok</th><th>Aksi</th></x-slot:head>
        @forelse ($books as $book)
            <tr>
                <td><strong>{{ $book->title }}</strong><br><small>{{ $book->author }}</small></td>
                <td>{{ $book->category->name }}</td>
                <td>{{ $book->stock }}</td>
                <td class="space-x-2 whitespace-nowrap">
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-plain">Edit</a>
                    <x-ui.confirm :action="route('admin.books.destroy', $book)" method="DELETE" title="Hapus buku?" button="Hapus">{{ $book->title }}</x-ui.confirm>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Buku tidak ditemukan.</td></tr>
        @endforelse
    </x-ui.table>
    <div class="mt-4">{{ $books->links() }}</div>
</x-layouts.app>
